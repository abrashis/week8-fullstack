<?php
namespace App\Models;

use PDO;

class Student
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT id, name, email, course FROM students ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name, email, course FROM students WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    public function create(string $name, string $email, string $course): int
    {
        $stmt = $this->db->prepare('INSERT INTO students (name, email, course) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $course]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, string $name, string $email, string $course): bool
    {
        $stmt = $this->db->prepare('UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?');
        return $stmt->execute([$name, $email, $course, $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM students WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
