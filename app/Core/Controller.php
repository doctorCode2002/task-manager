<?php
declare(strict_types=1);

namespace App\Core;

use App\Core\Session;
use App\Core\Database;

abstract class Controller
{
    public function __construct(protected Database $db) {}

    protected function view(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewPath = dirname(__DIR__, 2) . '/views/' . str_replace('.', '/', $template) . '.php';
        require $viewPath;
    }

    protected function redirect(string $page, array $params = []): never
    {
        $url = '?page=' . $page;
        foreach ($params as $k => $v) {
            $url .= '&' . urlencode($k) . '=' . urlencode((string)$v);
        }
        header('Location: ' . $url);
        exit;
    }

    protected function redirectBack(): never
    {
        $ref = $_SERVER['HTTP_REFERER'] ?? '?page=home';
        header('Location: ' . $ref);
        exit;
    }

    protected function verifyCsrf(): void
    {
        $token = $_POST['_csrf_token'] ?? '';
        if (!Session::verifyCsrf($token)) {
            http_response_code(419);
            die('CSRF token mismatch.');
        }
    }

    protected function validate(array $rules): array
    {
        // Returns ['field' => 'error message'] for any failing rules.
        // Supported rules: 'required', 'email', 'min:N', 'max:N', 'confirmed'
        // 'confirmed' checks that field matches field_confirmation in $_POST
        $errors = [];
        foreach ($rules as $field => $ruleStr) {
            $value = trim($_POST[$field] ?? '');
            foreach (explode('|', $ruleStr) as $rule) {
                if ($rule === 'required' && $value === '') {
                    $errors[$field] = ucfirst($field) . ' is required.';
                    break;
                }
                if ($rule === 'email' && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = 'Please enter a valid email address.';
                    break;
                }
                if (str_starts_with($rule, 'min:')) {
                    $min = (int) substr($rule, 4);
                    if (strlen($value) < $min) {
                        $errors[$field] = ucfirst($field) . " must be at least {$min} characters.";
                        break;
                    }
                }
                if (str_starts_with($rule, 'max:')) {
                    $max = (int) substr($rule, 4);
                    if (strlen($value) > $max) {
                        $errors[$field] = ucfirst($field) . " must not exceed {$max} characters.";
                        break;
                    }
                }
                if ($rule === 'confirmed') {
                    $confirm = trim($_POST[$field . '_confirmation'] ?? '');
                    if ($value !== $confirm) {
                        $errors[$field] = ucfirst($field) . 's do not match.';
                        break;
                    }
                }
            }
        }
        return $errors;
    }

    protected function flashErrors(array $errors, array $old = []): never
    {
        Session::flash('errors', $errors);
        Session::flash('old', $old ?: $_POST);
        $this->redirectBack();
    }
}
