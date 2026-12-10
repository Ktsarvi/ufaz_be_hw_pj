<?php

declare(strict_types=1);

define('PROJECT_ROOT', dirname(__DIR__));
require PROJECT_ROOT . '/src/http.php';
require PROJECT_ROOT . '/src/Database.php';
require PROJECT_ROOT . '/src/Catalog.php';
require PROJECT_ROOT . '/src/Task.php';
require PROJECT_ROOT . '/src/TaskFilters.php';
require PROJECT_ROOT . '/src/TaskForm.php';
require PROJECT_ROOT . '/src/TaskRepository.php';

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
startSession();

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$page = inputText($_GET, 'page') ?: 'dashboard';
if (!in_array($method, ['GET', 'HEAD', 'POST'], true)) {
    header('Allow: GET, HEAD, POST');
    problem(405, 'Method not allowed', 'Use a link or the task form to open this page.');
}

if ($method === 'POST' && !hash_equals(csrfToken(), inputText($_POST, 'csrf'))) {
    problem(403, 'Form expired', 'Return to the app and open the form again.');
}

$config = require PROJECT_ROOT . '/config.example.php';
if (is_readable(PROJECT_ROOT . '/config.local.php')) {
    $config = array_replace($config, require PROJECT_ROOT . '/config.local.php');
}
foreach (['host' => 'DB_HOST', 'port' => 'DB_PORT', 'database' => 'DB_NAME', 'username' => 'DB_USER', 'password' => 'DB_PASSWORD'] as $key => $variable) {
    $value = getenv($variable);
    if ($value !== false) {
        $config[$key] = $value;
    }
}
date_default_timezone_set($config['timezone']);
$today = date('Y-m-d');
$upcomingThrough = (new DateTimeImmutable($today))->modify('+6 days')->format('Y-m-d');

try {
    $db = Database::connect($config);
    $catalog = new Catalog($db);
    $repository = new TaskRepository($db);

    if ($method === 'POST') {
        switch (inputText($_POST, 'action')) {
            case 'save-task':
                if (!in_array($page, ['new', 'edit'], true)) {
                    break;
                }
                $id = $page === 'edit' ? positiveId($_GET['id'] ?? null) : null;
                $task = $id !== null ? $repository->find($id) : null;
                if ($page === 'edit' && $task === null) {
                    problem(404, 'Task not found', 'This task may have been removed.');
                }
                [$values, $errors, $fields] = TaskForm::validate($_POST, $catalog);
                if ($errors !== []) {
                    http_response_code(422);
                    render('form', $id === null ? 'New task' : 'Edit task', compact('task', 'values', 'errors', 'catalog') + ['token' => csrfToken()]);
                }
                $saved = $repository->save($id, $fields, array_values($values['tags']));
                if ($saved === null) {
                    problem(404, 'Task not found', 'This task may have been removed.');
                }
                flash($id === null ? 'Task created.' : 'Task updated.');
                redirect('view', ['id' => $saved]);

            case 'update-status':
                if ($page !== 'dashboard') {
                    break;
                }
                $id = positiveId($_POST['id'] ?? null);
                $status = positiveId($_POST['status'] ?? null);
                if ($status === null || !$catalog->has('status', $status)) {
                    problem(422, 'Invalid status', 'Choose an available status for this task.');
                }
                if ($id === null || !$repository->updateStatus($id, $status)) {
                    problem(404, 'Task not found', 'This task may have been removed.');
                }
                $returnState = $_POST['return'] ?? [];
                $filters = new TaskFilters(is_array($returnState) ? $returnState : [], $catalog);
                flash('Task status updated.');
                redirect('dashboard', $filters->query());

            case 'delete-task':
                if ($page !== 'delete') {
                    break;
                }
                $id = positiveId($_GET['id'] ?? null);
                if ($id === null || !$repository->delete($id)) {
                    problem(404, 'Task not found', 'This task may have been removed.');
                }
                flash('Task deleted.');
                redirect('dashboard');

            case 'add-label':
                if ($page !== 'labels') {
                    break;
                }
                $type = inputText($_POST, 'type');
                $name = inputText($_POST, 'name');
                $labelError = '';
                if (!in_array($type, ['category', 'tag'], true)) {
                    problem(422, 'Invalid label type', 'Choose a category or tag.');
                }
                if ($name === '' || mb_strlen($name) > 50) {
                    $labelError = 'Enter a name between 1 and 50 characters.';
                } else {
                    try {
                        $catalog->addLabel($type, $name);
                        flash(ucfirst($type) . ' added.');
                        redirect('labels');
                    } catch (PDOException $error) {
                        if (($error->errorInfo[1] ?? null) !== 1062) {
                            throw $error;
                        }
                        $labelError = 'That name already exists.';
                    }
                }
                http_response_code(422);
                render('labels', 'Categories and tags', compact('type', 'name', 'labelError', 'catalog') + ['token' => csrfToken()]);
        }
        problem(400, 'Unknown action', 'Open the relevant task page and try again.');
    }

    switch ($page) {
        case 'dashboard':
        case 'reports':
        case 'export':
            $isReport = $page === 'reports';
            $filters = new TaskFilters($_GET, $catalog);
            if ($filters->errors !== []) {
                http_response_code(422);
            }
            if ($page === 'export') {
                if ($filters->errors !== []) {
                    problem(422, 'Invalid filters', 'Correct the filters before exporting tasks.');
                }
                exportTasks($repository->list($filters));
            }
            $summary = $repository->summary($filters, $today, $upcomingThrough);
            $statuses = $repository->distribution('status', $filters, $catalog);
            if ($isReport) {
                $charts = [
                    'status' => ['title' => 'Tasks by status', 'rows' => $statuses],
                    'priority' => ['title' => 'Tasks by priority', 'rows' => $repository->distribution('priority', $filters, $catalog)],
                    'category' => ['title' => 'Tasks by category', 'rows' => $repository->distribution('category', $filters, $catalog)],
                ];
                $completionRate = $summary['total'] === 0 ? null : round(100 * $summary['completed'] / $summary['total'], 1);
                render('reports', 'Reports', compact('filters', 'charts', 'summary', 'completionRate', 'catalog', 'isReport'));
            }
            $tasks = $repository->list($filters);
            render('dashboard', 'Task dashboard', compact('filters', 'tasks', 'summary', 'statuses', 'catalog', 'today', 'isReport') + ['token' => csrfToken()]);

        case 'new':
        case 'edit':
        case 'view':
        case 'delete':
            $task = null;
            if ($page !== 'new') {
                $id = positiveId($_GET['id'] ?? null);
                $task = $id === null ? null : $repository->find($id);
                if ($task === null) {
                    problem(404, 'Task not found', 'This task may have been removed.');
                }
            }
            $token = csrfToken();
            if ($page === 'view' || $page === 'delete') {
                render($page, $page === 'view' ? $task->displayTitle() : 'Delete task', compact('task', 'today', 'token'));
            }
            $values = TaskForm::defaults($task);
            render('form', $page === 'new' ? 'New task' : 'Edit task', compact('task', 'values', 'catalog', 'token') + ['errors' => []]);

        case 'labels':
            render('labels', 'Categories and tags', ['catalog' => $catalog, 'token' => csrfToken()]);
    }
    problem(404, 'Page not found', 'Use the navigation to return to the task dashboard.');
} catch (PDOException $error) {
    error_log($error->getMessage());
    problem(503, 'Database unavailable', 'Check the MySQL connection and import the task database before trying again.');
}
