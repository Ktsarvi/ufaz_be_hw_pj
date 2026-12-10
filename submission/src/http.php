<?php

declare(strict_types=1);

function inputText(array $source, string $key): string
{
    $value = $source[$key] ?? '';
    return is_string($value) && mb_check_encoding($value, 'UTF-8') ? trim($value) : '';
}

function positiveId(mixed $value): ?int
{
    if (!is_int($value) && !is_string($value)) {
        return null;
    }
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
    return $id === false ? null : $id;
}

function validDate(string $value): bool
{
    return preg_match('/\A[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}\z/', $value) === 1
        && checkdate((int) substr($value, 5, 2), (int) substr($value, 8, 2), (int) substr($value, 0, 4));
}

function e(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function href(string $page, array $parameters = []): string
{
    $query = $page === 'dashboard' ? $parameters : ['page' => $page] + $parameters;
    return 'index.php' . ($query === [] ? '' : '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986));
}

function redirect(string $page, array $parameters = []): never
{
    header('Location: ' . href($page, $parameters), true, 303);
    exit;
}

function startSession(): void
{
    session_start([
        'use_strict_mode' => 1,
        'use_only_cookies' => 1,
        'cookie_httponly' => 1,
        'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'cookie_samesite' => 'Lax',
    ]);
}

function csrfToken(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function displayDate(?string $date): string
{
    return $date !== null && validDate($date) ? (new DateTimeImmutable($date))->format('M j, Y') : '—';
}

function render(string $template, string $title, array $data = []): never
{
    $notice = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    session_write_close();
    extract($data, EXTR_SKIP);
    require dirname(__DIR__) . '/views/layout.php';
    exit;
}

function problem(int $status, string $title, string $message): never
{
    http_response_code($status);
    render('error', $title, ['message' => $message]);
}

function csvCell(string $value): string
{
    return preg_match('/\A(?:[\t\r\n]|\s*[=+@-])/u', $value) === 1 ? "'" . $value : $value;
}

/** @param list<Task> $tasks */
function exportTasks(array $tasks): never
{
    session_write_close();
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="tasks.csv"');
    $output = fopen('php://output', 'wb');
    fputcsv($output, ['ID', 'Title', 'Description', 'Category', 'Priority', 'Status', 'Impact', 'Effort', 'Created date', 'Due date', 'Tags'], ',', '"', '');
    foreach ($tasks as $task) {
        $row = [
            (string) $task->id, $task->title, $task->description,
            $task->labels['category'] ?? '', $task->labels['priority'] ?? '', $task->labels['status'] ?? '',
            $task->labels['impact'] ?? '', $task->labels['effort'] ?? '', $task->createdDate ?? '',
            $task->dueDate ?? '', implode(', ', $task->tags),
        ];
        fputcsv($output, array_map('csvCell', $row), ',', '"', '');
    }
    fclose($output);
    exit;
}
