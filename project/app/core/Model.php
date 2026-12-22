<?php
/**
 * Базовый класс модели: предоставляет доступ к БД через PDO
 * и общие типовые методы CRUD.
 */
abstract class Model
{
    protected PDO $db;
    protected string $table = '';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(): array
    {
        return $this->db->query("SELECT * FROM {$this->table}")->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Универсальный INSERT (prepared statements защищают от SQL-инъекций).
     */
    public function create(array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)"
        );
        $stmt->execute(array_values($data));
        return (int)$this->db->lastInsertId();
    }

    /**
     * Универсальный UPDATE по id.
     */
    public function update(int $id, array $data): bool
    {
        $set = implode(', ', array_map(fn($c) => "$c = ?", array_keys($data)));
        $values = array_values($data);
        $values[] = $id;
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET $set WHERE id = ?"
        );
        return $stmt->execute($values);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}