<?php
declare(strict_types=1);
ob_start();
$tasks = $tasks ?? [];
$pendingCount   = count(array_filter($tasks, fn($t) => $t->status === 'pending'));
$completedCount = count(array_filter($tasks, fn($t) => $t->status === 'completed'));
?>
<div class="page-header">
    <div>
        <h1 class="page-header__title">My Tasks</h1>
        <p class="page-header__sub"><?= $pendingCount ?> pending &middot; <?= $completedCount ?> completed</p>
    </div>
    <a href="?page=tasks.create" class="btn btn--primary">New task</a>
</div>

<?php if (empty($tasks)): ?>
    <div class="empty-state">
        <div class="empty-state__icon">&#128203;</div>
        <h2 class="empty-state__title">No tasks yet</h2>
        <p class="empty-state__body">Create your first task to get started.</p>
        <a href="?page=tasks.create" class="btn btn--primary">Create a task</a>
    </div>
<?php else: ?>
    <?php foreach ($tasks as $task): ?>
        <div class="card">
            <?php if ($task->imagePath): ?>
                <img src="<?= e($task->imagePath) ?>" alt="" class="card__image">
            <?php endif; ?>
            <div class="card__header">
                <div>
                    <h2 class="card__title"><?= e($task->title) ?></h2>
                    <span class="card__meta"><?= e($task->createdAt) ?></span>
                </div>
                <span class="badge badge--<?= e($task->status) ?>"><?= e($task->status) ?></span>
            </div>
            <?php if ($task->description): ?>
                <p class="card__body"><?= e($task->description) ?></p>
            <?php endif; ?>
            <div class="card__actions">
                <a href="?page=tasks.edit&id=<?= $task->id ?>" class="btn btn--secondary btn--sm">Edit</a>
                <form method="post" action="?page=tasks.toggle&id=<?= $task->id ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn--secondary btn--sm">
                        <?= $task->status === 'pending' ? 'Mark complete' : 'Mark pending' ?>
                    </button>
                </form>
                <form method="post" action="?page=tasks.delete&id=<?= $task->id ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn--danger btn--sm"
                            data-confirm="Delete this task?">Delete</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
<?php $content = ob_get_clean(); require dirname(__DIR__) . '/layouts/app.php'; ?>
