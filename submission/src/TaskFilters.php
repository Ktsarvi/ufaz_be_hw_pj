<?php

declare(strict_types=1);

final class TaskFilters
{
    public const SORTS = [
        'recent' => 'Newest first',
        'due' => 'Due date',
        'priority' => 'Highest priority',
        'title' => 'Title A–Z',
    ];

    public readonly array $values;
    public readonly array $errors;

    public function __construct(array $input, Catalog $catalog)
    {
        $values = ['q' => mb_substr(inputText($input, 'q'), 0, 100)];
        $errors = [];

        foreach (['category', 'status', 'priority'] as $type) {
            $raw = inputText($input, $type);
            $id = positiveId($raw);
            if ($raw === 'none') {
                $values[$type] = 'none';
            } elseif ($id !== null && $catalog->has($type, $id)) {
                $values[$type] = $id;
            } elseif ($raw !== '') {
                $errors[] = 'Choose an available ' . $type . '.';
            }
        }

        foreach (['from' => 'start', 'to' => 'end'] as $key => $label) {
            $value = inputText($input, $key);
            if ($value !== '' && !validDate($value)) {
                $errors[] = 'Enter a valid ' . $label . ' date.';
            }
            $values[$key] = $value;
        }
        if (validDate($values['from']) && validDate($values['to']) && $values['from'] > $values['to']) {
            $errors[] = 'The end date must be on or after the start date.';
        }

        $sort = inputText($input, 'sort');
        $values['sort'] = array_key_exists($sort, self::SORTS) ? $sort : 'recent';
        $this->values = $values;
        $this->errors = $errors;
    }

    public function query(): array
    {
        return array_filter($this->values, static fn ($value, $key) => $value !== '' && !($key === 'sort' && $value === 'recent'), ARRAY_FILTER_USE_BOTH);
    }

    public function orderBy(): string
    {
        return match ($this->values['sort']) {
            'due' => 't.dueDate IS NULL, t.dueDate, t.idTask DESC',
            'priority' => 't.idPriority IS NULL, t.idPriority, t.idTask DESC',
            'title' => 't.title IS NULL, t.title, t.idTask DESC',
            default => 't.createdDate DESC, t.idTask DESC',
        };
    }

    public function where(): array
    {
        if ($this->errors !== []) {
            return [' WHERE 1 = 0', []];
        }

        $conditions = [];
        $parameters = [];
        if ($this->values['q'] !== '') {
            $search = '%' . strtr($this->values['q'], ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $conditions[] = "(t.title LIKE :titleQuery ESCAPE '!' OR t.description LIKE :descriptionQuery ESCAPE '!')";
            $parameters['titleQuery'] = $search;
            $parameters['descriptionQuery'] = $search;
        }
        foreach (['category', 'status', 'priority'] as $type) {
            $value = $this->values[$type] ?? null;
            $column = 't.id' . ucfirst($type);
            if ($value === 'none') {
                $conditions[] = "$column IS NULL";
            } elseif ($value !== null) {
                $conditions[] = "$column = :$type";
                $parameters[$type] = $value;
            }
        }
        foreach (['from' => '>=', 'to' => '<='] as $key => $operator) {
            if ($this->values[$key] !== '') {
                $conditions[] = "t.createdDate $operator :$key";
                $parameters[$key] = $this->values[$key];
            }
        }
        return [$conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions), $parameters];
    }
}
