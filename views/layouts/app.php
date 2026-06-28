<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'TaskManager') ?> — TaskManager</title>
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>
<nav class="nav">
    <div class="container nav__inner">
        <a href="?page=home" class="nav__brand">TaskManager</a>
        <ul class="nav__links">
            <li><a href="?page=tasks">My Tasks</a></li>
            <li><a href="?page=profile">Profile</a></li>
            <?php if (isset($currentUser) && $currentUser['role'] === 'admin'): ?>
                <li><a href="?page=admin.users">Admin</a></li>
            <?php endif; ?>
            <li>
                <form method="post" action="?page=auth.logout" style="display:inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn--ghost btn--sm">Sign out</button>
                </form>
            </li>
        </ul>
    </div>
</nav>
<div class="container page-content">
    <?php if ($flash = \App\Core\Session::getFlash('success')): ?>
        <div class="alert alert--success"><?= e($flash) ?></div>
    <?php endif; ?>
    <?php if ($flash = \App\Core\Session::getFlash('error')): ?>
        <div class="alert alert--error"><?= e($flash) ?></div>
    <?php endif; ?>
    <?= $content ?? '' ?>
</div>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
