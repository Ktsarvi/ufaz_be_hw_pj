<?php

declare(strict_types=1);

final class TaskForm
{
    public static function defaults(?Task $task): array
    {
        return [
            'title' => $task?->title ?? '',
            'description' => $task?->description ?? '',
            'dueDate' => $task?->dueDate ?? '',
            'category' => $task?->lookupIds['category'] ?? '',
            'priority' => $task?->lookupIds['priority'] ?? '',
            'status' => $task === null ? Status::PENDING : ($task->lookupIds['status'] ?? ''),
            'impact' => $task?->lookupIds['impact'] ?? '',
            'effort' => $task?->lookupIds['effort'] ?? '',
            'tags' => $task === null ? [] : array_keys($task->tags),
        ];
    }

    public static function validate(array $input, Catalog $catalog): array
    {
        $values = [];
        $errors = [];
        foreach (['title', 'description', 'dueDate'] as $key) {
            $values[$key] = inputText($input, $key);
        }
        if ($values['title'] === '' || mb_strlen($values['title']) > 100) {
            $errors['title'] = 'Enter a title between 1 and 100 characters.';
        }
        if (mb_strlen($values['description']) > 5000) {
            $errors['description'] = 'Use 5,000 characters or fewer.';
        }
        if ($values['dueDate'] !== '' && !validDate($values['dueDate'])) {
            $errors['dueDate'] = 'Enter a valid due date.';
        }

        $fields = array_map(static fn (string $value) => $value === '' ? null : $value, $values);
        foreach (['category', 'priority', 'status', 'impact', 'effort'] as $type) {
            $raw = inputText($input, $type);
            $id = positiveId($raw);
            $required = in_array($type, ['category', 'priority', 'status'], true);
            if (($required || $raw !== '') && ($id === null || !$catalog->has($type, $id))) {
                $errors[$type] = 'Choose an available ' . $type . '.';
            }
            $values[$type] = $id ?? '';
            $fields[$type] = $id;
        }

        $values['tags'] = [];
        $rawTags = $input['tags'] ?? [];
        if (!is_array($rawTags)) {
            $errors['tags'] = 'Choose tags from the list.';
            $rawTags = [];
        }
        foreach ($rawTags as $rawTag) {
            $id = positiveId($rawTag);
            if ($id === null || !$catalog->has('tag', $id)) {
                $errors['tags'] = 'Choose tags from the list.';
            } else {
                $values['tags'][$id] = $id;
            }
        }
        return [$values, $errors, $fields];
    }
}
