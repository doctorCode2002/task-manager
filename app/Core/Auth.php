<?php
declare(strict_types=1);

namespace App\Core;

final class Auth
{
    private static ?array $currentUser = null;

    public static function attempt(string $email, string $password, Database $db): bool
    {
        $row = $db->fetch('SELECT * FROM users WHERE email = ?', [$email]);

        if ($row === null) {
            return false;
        }

        if (!password_verify($password, $row['password'])) {
            return false;
        }

        Session::regenerate();
        Session::set('user_id', $row['id']);
        static::$currentUser = $row;
        return true;
    }

    public static function login(array $user): void
    {
        Session::regenerate();
        Session::set('user_id', $user['id']);
        static::$currentUser = $user;
    }

    public static function logout(): void
    {
        static::$currentUser = null;
        Session::destroy();
    }

    public static function check(): bool
    {
        return Session::has('user_id');
    }

    public static function user(Database $db): ?array
    {
        if (static::$currentUser !== null) {
            return static::$currentUser;
        }

        if (Session::has('user_id')) {
            $user = $db->fetch('SELECT * FROM users WHERE id = ?', [Session::get('user_id')]);
            static::$currentUser = $user;
            return $user;
        }

        return null;
    }

    public static function id(): ?int
    {
        if (!static::check()) {
            return null;
        }
        return (int) Session::get('user_id');
    }

    public static function isAdmin(Database $db): bool
    {
        $user = static::user($db);
        return $user !== null && $user['role'] === 'admin';
    }

    public static function requireLogin(): void
    {
        if (!static::check()) {
            Session::flash('error', 'Please log in');
            header('Location: ?page=auth.login');
            exit;
        }
    }

    public static function requireAdmin(Database $db): void
    {
        static::requireLogin();

        if (!static::isAdmin($db)) {
            http_response_code(403);
            require dirname(__DIR__, 2) . '/views/403.php';
            exit;
        }
    }
}
