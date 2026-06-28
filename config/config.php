<?php
declare(strict_types=1);

return [
    'db' => [
        'host'    => 'localhost',
        'port'    => 3306,
        'name'    => 'task_manager',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name'     => 'TaskManager',
        'base_url' => 'http://task-manager.test',
        'debug'    => true,
    ],
    'upload' => [
        'max_bytes'        => 2 * 1024 * 1024,  // 2 MB
        'allowed_mimes'    => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
        'allowed_exts'     => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
        'avatar_dir'       => __DIR__ . '/../public/uploads/avatars/',
        'task_dir'         => __DIR__ . '/../public/uploads/tasks/',
        'avatar_url_base'  => '/uploads/avatars/',
        'task_url_base'    => '/uploads/tasks/',
    ],
];
