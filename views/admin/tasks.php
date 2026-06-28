<?php
declare(strict_types=1);
ob_start();
/** @var \App\Models\Task[] $tasks */
?>
<div class="page-header">
    <div>
        <h1 class="page-header__title">All Tasks</h1>
        <p class="page-header__sub"><?= count($tasks) ?> total</p>
    </div>
</div>

<?php if (empty($tasks)): ?>
    <div class="empty-state">
        <div class="empty-state__title">No tasks yet.</div>
    </div>
<?php else: ?>
    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Owner</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td class="text-muted text-sm"><?= $task->id ?></td>
                        <td><?= e($task->title) ?></td>
                        <td class="text-sm"><?= e(($task->ownerFirstName ?? '') . ' ' . ($task->ownerLastName ?? '')) ?></td>
                        <td><span class="badge badge--<?= e($task->status) ?>"><?= e($task->status) ?></span></td>
                        <td class="text-muted text-sm"><?= e($task->createdAt) ?></td>
                        <td>
                            <div class="flex gap-2">
                                <a href="?page=admin.tasks.edit&id=<?= $task->id ?>" class="btn btn--secondary btn--sm">Edit</a>
                                <form method="post" action="?page=admin.tasks.delete&id=<?= $task->id ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn--danger btn--sm"
                                            data-confirm="Delete this task?">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php $content = ob_get_clean(); require dirname(__DIR__) . '/layouts/app.php'; ?>
