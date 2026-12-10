<?php

declare(strict_types=1);

abstract class LookupItem
{
    public function __construct(public readonly int $id, public readonly string $label)
    {
    }
}

final class Category extends LookupItem {}
final class Priority extends LookupItem {}
final class Impact extends LookupItem {}
final class Effort extends LookupItem {}
final class Tag extends LookupItem {}

final class Status extends LookupItem
{
    public const IN_PROGRESS = 1;
    public const PENDING = 2;
    public const COMPLETED = 3;
    public const CANCELLED = 4;

    public static function tone(?int $id): string
    {
        return match ($id) {
            self::PENDING => 'pending',
            self::IN_PROGRESS => 'progress',
            self::COMPLETED => 'completed',
            self::CANCELLED => 'cancelled',
            default => 'neutral',
        };
    }
}

final class Catalog
{
    private const LOOKUPS = [
        'category' => [Category::class, 'idCategory', 'categoryList', 'categoryList'],
        'priority' => [Priority::class, 'idPriority', 'priorityList', 'idPriority'],
        'status' => [Status::class, 'idStatus', 'statusList', 'CASE idStatus WHEN 2 THEN 0 WHEN 1 THEN 1 ELSE idStatus END'],
        'impact' => [Impact::class, 'idImpact', 'impactList', 'idImpact'],
        'effort' => [Effort::class, 'idEffort', 'effortList', 'idEffort'],
        'tag' => [Tag::class, 'idTag', 'tagList', 'tagList'],
    ];

    private array $items = [];

    public function __construct(private readonly PDO $db)
    {
    }

    /** @return array<int, LookupItem> */
    public function all(string $type): array
    {
        if (!isset($this->items[$type])) {
            [$class, $id, $label, $order] = self::LOOKUPS[$type];
            $rows = Database::query($this->db, "SELECT $id AS id, $label AS label FROM $type ORDER BY $order")->fetchAll();
            $this->items[$type] = [];
            foreach ($rows as $row) {
                $item = new $class((int) $row['id'], (string) $row['label']);
                $this->items[$type][$item->id] = $item;
            }
        }
        return $this->items[$type];
    }

    public function has(string $type, int $id): bool
    {
        return isset($this->all($type)[$id]);
    }

    public function addLabel(string $type, string $label): void
    {
        if (!in_array($type, ['category', 'tag'], true)) {
            throw new InvalidArgumentException('Unknown label type.');
        }
        [, , $column] = self::LOOKUPS[$type];
        Database::query($this->db, "INSERT INTO $type ($column) VALUES (:label)", ['label' => $label]);
        unset($this->items[$type]);
    }
}
