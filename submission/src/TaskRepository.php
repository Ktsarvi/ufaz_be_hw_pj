<?php

declare(strict_types=1);

final class TaskRepository
{
    private const TASK_SELECT = 'SELECT t.*,
        c.categoryList AS categoryLabel, p.priorityList AS priorityLabel, s.statusList AS statusLabel,
        i.impactList AS impactLabel, e.effortList AS effortLabel
        FROM task t
        LEFT JOIN category c ON c.idCategory = t.idCategory
        LEFT JOIN priority p ON p.idPriority = t.idPriority
        LEFT JOIN status s ON s.idStatus = t.idStatus
        LEFT JOIN impact i ON i.idImpact = t.idImpact
        LEFT JOIN effort e ON e.idEffort = t.idEffort';

    public function __construct(private readonly PDO $db)
    {
    }

    /** @return list<Task> */
    public function list(TaskFilters $filters): array
    {
        [$where, $parameters] = $filters->where();
        $rows = Database::query($this->db, self::TASK_SELECT . $where . ' ORDER BY ' . $filters->orderBy(), $parameters)->fetchAll();
        return $this->hydrate($rows);
    }

    public function find(int $id): ?Task
    {
        $rows = Database::query($this->db, self::TASK_SELECT . ' WHERE t.idTask = :id', ['id' => $id])->fetchAll();
        return $this->hydrate($rows)[0] ?? null;
    }

    /** @return list<Task> */
    private function hydrate(array $rows): array
    {
        $tags = [];
        foreach (array_chunk(array_column($rows, 'idTask'), 500) as $ids) {
            $placeholders = implode(', ', array_fill(0, count($ids), '?'));
            $statement = Database::query($this->db, "SELECT tt.idTask, g.idTag, g.tagList
                FROM task_tag tt JOIN tag g ON g.idTag = tt.idTag
                WHERE tt.idTask IN ($placeholders) ORDER BY g.tagList, g.idTag", array_map('intval', $ids));
            foreach ($statement as $row) {
                $tags[(int) $row['idTask']][(int) $row['idTag']] = $row['tagList'];
            }
        }
        return array_map(static fn (array $row) => new Task($row, $tags[(int) $row['idTask']] ?? []), $rows);
    }

    public function save(?int $id, array $fields, array $tagIds): ?int
    {
        $this->db->beginTransaction();
        try {
            if ($id === null) {
                $fields['createdDate'] = date('Y-m-d');
                Database::query($this->db, 'INSERT INTO task
                    (title, description, dueDate, createdDate, idCategory, idPriority, idStatus, idImpact, idEffort)
                    VALUES (:title, :description, :dueDate, :createdDate, :category, :priority, :status, :impact, :effort)', $fields);
                $id = (int) $this->db->lastInsertId();
            } else {
                $locked = Database::query($this->db, 'SELECT idTask FROM task WHERE idTask = :id FOR UPDATE', ['id' => $id])->fetchColumn();
                if ($locked === false) {
                    $this->db->rollBack();
                    return null;
                }
                Database::query($this->db, 'UPDATE task SET title = :title, description = :description,
                    dueDate = :dueDate, idCategory = :category, idPriority = :priority, idStatus = :status,
                    idImpact = :impact, idEffort = :effort WHERE idTask = :id', $fields + ['id' => $id]);
                Database::query($this->db, 'DELETE FROM task_tag WHERE idTask = :id', ['id' => $id]);
            }
            foreach ($tagIds as $tagId) {
                Database::query($this->db, 'INSERT INTO task_tag (idTask, idTag) VALUES (:task, :tag)', ['task' => $id, 'tag' => $tagId]);
            }
            $this->db->commit();
            return $id;
        } catch (Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    public function updateStatus(int $id, int $status): bool
    {
        $statement = Database::query($this->db, 'UPDATE task SET idStatus = :status WHERE idTask = :id',
            ['id' => $id, 'status' => $status]);
        return $statement->rowCount() > 0
            || Database::query($this->db, 'SELECT 1 FROM task WHERE idTask = :id', ['id' => $id])->fetchColumn() !== false;
    }

    public function delete(int $id): bool
    {
        return Database::query($this->db, 'DELETE FROM task WHERE idTask = :id', ['id' => $id])->rowCount() > 0;
    }

    public function summary(TaskFilters $filters, string $today, string $upcomingThrough): array
    {
        [$where, $parameters] = $filters->where();
        $row = Database::query($this->db, 'SELECT COUNT(*) AS total,
            COUNT(CASE WHEN t.idStatus = :completed THEN 1 END) AS completed,
            COUNT(CASE WHEN (t.idStatus IS NULL OR t.idStatus NOT IN (:closedDone, :closedCancelled))
                AND t.dueDate < :today THEN 1 END) AS overdue,
            COUNT(CASE WHEN (t.idStatus IS NULL OR t.idStatus NOT IN (:futureDone, :futureCancelled))
                AND t.dueDate BETWEEN :starts AND :ends THEN 1 END) AS upcoming
            FROM task t' . $where, $parameters + [
                'completed' => Status::COMPLETED, 'closedDone' => Status::COMPLETED, 'closedCancelled' => Status::CANCELLED,
                'futureDone' => Status::COMPLETED, 'futureCancelled' => Status::CANCELLED,
                'today' => $today, 'starts' => $today, 'ends' => $upcomingThrough,
            ])->fetch();
        return array_map('intval', $row);
    }

    public function distribution(string $type, TaskFilters $filters, Catalog $catalog): array
    {
        $column = match ($type) {
            'category' => 'idCategory',
            'priority' => 'idPriority',
            'status' => 'idStatus',
        };
        [$where, $parameters] = $filters->where();
        $rows = Database::query($this->db, "SELECT t.$column AS id, COUNT(*) AS amount
            FROM task t$where GROUP BY t.$column", $parameters)->fetchAll();
        $counts = array_column($rows, 'amount', 'id');
        $distribution = [];
        foreach ($catalog->all($type) as $item) {
            $distribution[] = ['id' => $item->id, 'label' => $item->label, 'count' => (int) ($counts[$item->id] ?? 0)];
        }
        if (isset($counts[''])) {
            $distribution[] = ['id' => null, 'label' => 'Unassigned', 'count' => (int) $counts['']];
        }
        return $distribution;
    }
}
