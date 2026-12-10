<?php

declare(strict_types=1);

final class Task
{
    public readonly int $id;
    public readonly string $title;
    public readonly string $description;
    public readonly ?string $dueDate;
    public readonly ?string $createdDate;
    public readonly array $lookupIds;
    public readonly array $labels;

    /** @param array<int, string> $tags */
    public function __construct(array $row, public readonly array $tags)
    {
        $this->id = (int) $row['idTask'];
        $this->title = (string) $row['title'];
        $this->description = (string) $row['description'];
        $this->dueDate = $row['dueDate'];
        $this->createdDate = $row['createdDate'];

        $ids = [];
        $labels = [];
        foreach (['category', 'priority', 'status', 'impact', 'effort'] as $type) {
            $value = $row['id' . ucfirst($type)];
            $ids[$type] = $value === null ? null : (int) $value;
            $labels[$type] = $row[$type . 'Label'];
        }
        $this->lookupIds = $ids;
        $this->labels = $labels;
    }

    public function displayTitle(): string
    {
        return $this->title !== '' ? $this->title : 'Untitled task';
    }

    public function isOverdue(string $today): bool
    {
        return $this->dueDate !== null && $this->dueDate < $today
            && !in_array($this->lookupIds['status'], [Status::COMPLETED, Status::CANCELLED], true);
    }
}
