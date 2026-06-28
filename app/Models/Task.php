<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Task
{
    public int $id;
    public int $userId;
    public string $title;
    public ?string $description;
    public string $status;       // 'pending' | 'completed'
    public ?string $imagePath;
    public string $createdAt;
    public string $updatedAt;
    // Populated only by Task::all() (JOIN with users table)
    public ?string $ownerFirstName = null;
    public ?string $ownerLastName  = null;

    private function __construct(private Database $db) {}

    /** Create a blank Task bound to the DB — for new task creation. */
    public static function createNew(Database $db): self
    {
        $t              = new self($db);
        $t->description = null;
        $t->status      = 'pending';
        $t->imagePath   = null;
        return $t;
    }

    /**
     * Hydrate a Task from a DB row array.
     * @param array<string,mixed> $row
     */
    public static function fromRow(array $row, Database $db): self
    {
        $t              = new self($db);
        $t->id          = (int) $row['id'];
        $t->userId      = (int) $row['user_id'];
        $t->title       =       $row['title'];
        $t->description =       $row['description'];
        $t->status      =       $row['status'];
        $t->imagePath   =       $row['image_path'];
        $t->createdAt      =       $row['created_at'];
        $t->updatedAt      =       $row['updated_at'];
        // Optionally set by all() when joined with users
        $t->ownerFirstName = $row['first_name'] ?? null;
        $t->ownerLastName  = $row['last_name']  ?? null;
        return $t;
    }

    /** Find by primary key; returns null if not found. */
    public static function find(int $id, Database $db): ?self
    {
        $row = $db->fetch('SELECT * FROM tasks WHERE id = ?', [$id]);
        return $row ? self::fromRow($row, $db) : null;
    }

    /** All tasks belonging to a user, newest first. @return self[] */
    public static function forUser(int $userId, Database $db): array
    {
        $rows = $db->fetchAll(
            'SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC',
            [$userId]
        );
        return array_map(fn($r) => self::fromRow($r, $db), $rows);
    }

    /** Recent pending tasks for a user (home page summary). @return self[] */
    public static function recentPending(int $userId, Database $db, int $limit = 5): array
    {
        $rows = $db->fetchAll(
            'SELECT * FROM tasks WHERE user_id = ? AND status = ? ORDER BY created_at DESC LIMIT ?',
            [$userId, 'pending', $limit]
        );
        return array_map(fn($r) => self::fromRow($r, $db), $rows);
    }

    /** All tasks (admin). @return self[] */
    public static function all(Database $db): array
    {
        $rows = $db->fetchAll(
            'SELECT t.*, u.first_name, u.last_name FROM tasks t
             JOIN users u ON u.id = t.user_id
             ORDER BY t.created_at DESC'
        );
        return array_map(fn($r) => self::fromRow($r, $db), $rows);
    }

    /** Insert this task. Sets $this->id after insert. */
    public function save(): void
    {
        $this->db->execute(
            'INSERT INTO tasks (user_id, title, description, status, image_path) VALUES (?, ?, ?, ?, ?)',
            [$this->userId, $this->title, $this->description, $this->status, $this->imagePath]
        );
        $this->id = $this->db->lastInsertId();
    }

    /** Update title, description, status, image_path. */
    public function update(): void
    {
        $this->db->execute(
            'UPDATE tasks SET title = ?, description = ?, status = ?, image_path = ? WHERE id = ?',
            [$this->title, $this->description, $this->status, $this->imagePath, $this->id]
        );
    }

    /** Toggle status between pending and completed. */
    public function toggleStatus(): void
    {
        $this->status = $this->status === 'pending' ? 'completed' : 'pending';
        $this->db->execute('UPDATE tasks SET status = ? WHERE id = ?', [$this->status, $this->id]);
    }

    /** Delete this task. */
    public function delete(): void
    {
        $this->db->execute('DELETE FROM tasks WHERE id = ?', [$this->id]);
    }
}
