<?php
declare(strict_types=1);

namespace App\Core;

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\TaskController;
use App\Controllers\ProfileController;
use App\Controllers\AdminController;

final class Router
{
    /** @var array<string, array{0: string, 1: string, 2: string}> */
    private array $routes = [
        ''                    => ['HomeController',    'index',        'auth'],
        'home'                => ['HomeController',    'index',        'auth'],
        'auth.login'          => ['AuthController',    'showLogin',    'guest'],
        'auth.login.post'     => ['AuthController',    'login',        'guest'],
        'auth.register'       => ['AuthController',    'showRegister', 'guest'],
        'auth.register.post'  => ['AuthController',    'register',     'guest'],
        'auth.logout'         => ['AuthController',    'logout',       'auth'],
        'tasks'               => ['TaskController',    'index',        'auth'],
        'tasks.create'        => ['TaskController',    'create',       'auth'],
        'tasks.store'         => ['TaskController',    'store',        'auth'],
        'tasks.edit'          => ['TaskController',    'edit',         'auth'],
        'tasks.update'        => ['TaskController',    'update',       'auth'],
        'tasks.delete'        => ['TaskController',    'delete',       'auth'],
        'tasks.toggle'        => ['TaskController',    'toggle',       'auth'],
        'profile'             => ['ProfileController', 'show',         'auth'],
        'profile.update'      => ['ProfileController', 'update',       'auth'],
        'admin.users'         => ['AdminController',   'users',        'admin'],
        'admin.users.delete'  => ['AdminController',   'deleteUser',   'admin'],
        'admin.tasks'         => ['AdminController',   'tasks',        'admin'],
        'admin.tasks.edit'    => ['AdminController',   'editTask',     'admin'],
        'admin.tasks.update'  => ['AdminController',   'updateTask',   'admin'],
        'admin.tasks.delete'  => ['AdminController',   'deleteTask',   'admin'],
    ];

    public function dispatch(Database $db): void
    {
        $page = $_GET['page'] ?? '';

        if (!array_key_exists($page, $this->routes)) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/404.php';
            return;
        }

        [$controllerName, $method, $guard] = $this->routes[$page];

        // Apply guard
        match ($guard) {
            'guest' => $this->applyGuestGuard(),
            'auth'  => Auth::requireLogin(),
            'admin' => Auth::requireAdmin($db),
            default => null,
        };

        $fqcn = 'App\\Controllers\\' . $controllerName;
        $controller = new $fqcn($db);
        $controller->{$method}();
    }

    private function applyGuestGuard(): void
    {
        if (Auth::check()) {
            header('Location: ?page=home');
            exit;
        }
    }
}
