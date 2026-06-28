<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'TaskManager') ?> — TaskManager</title>
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="auth-body">
<main class="auth-container">
    <?php if ($flash = \App\Core\Session::getFlash('error')): ?>
        <div class="alert alert--error"><?= e($flash) ?></div>
    <?php endif; ?>
    <?php if ($flash = \App\Core\Session::getFlash('success')): ?>
        <div class="alert alert--success"><?= e($flash) ?></div>
    <?php endif; ?>
    <?= $content ?? '' ?>
</main>
</body>
</html>
