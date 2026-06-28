<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class User
{
    public int $id;
    public string $firstName;
    public string $lastName;
    public string $email;
    public string $password;
    public string $role;
    public ?string $avatarPath;
    public string $createdAt;
    public string $updatedAt;

    private function __construct(private Database $db) {}

    /** Create a blank User bound to the DB — for new registrations. */
    public static function createNew(Database $db): self
    {
        $u            = new self($db);
        $u->role      = 'user';
        $u->avatarPath = null;
        return $u;
    }

    /**
     * Hydrate a User from a DB row array.
     * @param array<string,mixed> $row
     */
    public static function fromRow(array $row, Database $db): self
    {
        $u             = new self($db);
        $u->id         = (int) $row['id'];
        $u->firstName  =       $row['first_name'];
        $u->lastName   =       $row['last_name'];
        $u->email      =       $row['email'];
        $u->password   =       $row['password'];
        $u->role       =       $row['role'];
        $u->avatarPath =       $row['avatar_path'];
        $u->createdAt  =       $row['created_at'];
        $u->updatedAt  =       $row['updated_at'];
        return $u;
    }

    /** Find by primary key; returns null if not found. */
    public static function find(int $id, Database $db): ?self
    {
        $row = $db->fetch('SELECT * FROM users WHERE id = ?', [$id]);
        return $row ? self::fromRow($row, $db) : null;
    }

    /** Find by email; returns null if not found. */
    public static function findByEmail(string $email, Database $db): ?self
    {
        $row = $db->fetch('SELECT * FROM users WHERE email = ?', [$email]);
        return $row ? self::fromRow($row, $db) : null;
    }

    /** Return all users ordered by id. @return self[] */
    public static function all(Database $db): array
    {
        $rows = $db->fetchAll('SELECT * FROM users ORDER BY id ASC');
        return array_map(fn($r) => self::fromRow($r, $db), $rows);
    }

    /**
     * Insert this user. Hashes $this->password (plaintext) before storing.
     * Sets $this->id after insert.
     */
    public function save(): void
    {
        $hash = password_hash($this->password, PASSWORD_DEFAULT);
        $this->db->execute(
            'INSERT INTO users (first_name, last_name, email, password, role) VALUES (?, ?, ?, ?, ?)',
            [$this->firstName, $this->lastName, $this->email, $hash, $this->role]
        );
        $this->id       = $this->db->lastInsertId();
        $this->password = $hash;
    }

    /**
     * Update profile fields: first_name, last_name, email, avatar_path.
     * Does NOT touch the password column.
     */
    public function update(): void
    {
        $this->db->execute(
            'UPDATE users SET first_name = ?, last_name = ?, email = ?, avatar_path = ? WHERE id = ?',
            [$this->firstName, $this->lastName, $this->email, $this->avatarPath, $this->id]
        );
    }

    /** Hash and store a new password. */
    public function changePassword(string $plaintext): void
    {
        $hash = password_hash($plaintext, PASSWORD_DEFAULT);
        $this->db->execute('UPDATE users SET password = ? WHERE id = ?', [$hash, $this->id]);
        $this->password = $hash;
    }

    /** Verify a plaintext password against the stored bcrypt hash. */
    public function verifyPassword(string $plaintext): bool
    {
        return password_verify($plaintext, $this->password);
    }

    /** Delete this user. Tasks are removed via ON DELETE CASCADE. */
    public function delete(): void
    {
        $this->db->execute('DELETE FROM users WHERE id = ?', [$this->id]);
    }

    public function fullName(): string
    {
        return $this->firstName . ' ' . $this->lastName;
    }
}
