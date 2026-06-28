<?php
declare(strict_types=1);

/**
 * Escape a string for safe HTML output.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Build a query-parameter URL for the given page slug.
 * e.g. url('tasks.create') => '?page=tasks.create'
 *      url('tasks.show', ['id' => 5]) => '?page=tasks.show&id=5'
 */
function url(string $page, array $params = []): string
{
    $query = array_merge(['page' => $page], $params);
    return '?' . http_build_query($query);
}

/**
 * Return the path to a public asset.
 * e.g. asset('css/app.css') => '/assets/css/app.css'
 */
function asset(string $path): string
{
    return '/assets/' . ltrim($path, '/');
}

/**
 * Retrieve a previously-flashed old input value from the session.
 */
function old(string $key, string $default = ''): string
{
    // flashErrors() stores old POST data via Session::flash('old', $_POST),
    // which lands in $_SESSION['_flash']['old'].
    $value = $_SESSION['_flash']['old'][$key] ?? null;
    return $value !== null ? e((string) $value) : e($default);
}

/**
 * Output a hidden CSRF token input field.
 * The token is stored in (and read from) $_SESSION['_csrf_token'].
 */
function csrf_field(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    $token = e($_SESSION['_csrf_token']);
    return '<input type="hidden" name="_csrf_token" value="' . $token . '">';
}

/**
 * Read a value from the globally-loaded config array using dot notation.
 * e.g. config('db.host'), config('app.name'), config('upload.max_bytes')
 *
 * The config array is stored in a static variable populated by bootstrap.php.
 */
function config(string $key): mixed
{
    static $cfg = null;
    if ($cfg === null) {
        $cfg = require __DIR__ . '/../config/config.php';
    }

    $parts = explode('.', $key);
    $value = $cfg;
    foreach ($parts as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return null;
        }
        $value = $value[$part];
    }
    return $value;
}
