<?php
declare(strict_types=1);
ob_start();
$pending = $recentPending ?? [];
?>
<div class="page-header">
    <div>
        <h1 class="page-header__title">Welcome, <?= e($currentUser['first_name']) ?></h1>
        <p class="page-header__sub">Here are your recent pending tasks.</p>
    </div>
    <a href="?page=tasks.create" class="btn btn--primary">New task</a>
</div>

<?php if (empty($pending)): ?>
    <div class="empty-state">
        <div class="empty-state__icon">&#10003;</div>
        <h2 class="empty-state__title">All caught up</h2>
        <p class="empty-state__body">You have no pending tasks. Great work!</p>
        <a href="?page=tasks.create" class="btn btn--primary">Create a task</a>
    </div>
<?php else: ?>
    <?php foreach ($pending as $task): ?>
        <div class="card">
            <div class="card__header">
                <div>
                    <h2 class="card__title"><?= e($task->title) ?></h2>
                    <span class="card__meta"><?= e($task->createdAt) ?></span>
                </div>
                <span class="badge badge--pending">pending</span>
            </div>
            <?php if ($task->description): ?>
                <p class="card__body"><?= e($task->description) ?></p>
            <?php endif; ?>
            <div class="card__actions">
                <a href="?page=tasks.edit&id=<?= $task->id ?>" class="btn btn--secondary btn--sm">Edit</a>
                <form method="post" action="?page=tasks.toggle&id=<?= $task->id ?>" style="display:inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn--secondary btn--sm">Mark complete</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
    <div class="mt-6">
        <a href="?page=tasks" class="btn btn--ghost btn--sm">View all tasks</a>
    </div>
<?php endif; ?>
<?php $content = ob_get_clean(); require __DIR__ . '/layouts/app.php'; ?>
