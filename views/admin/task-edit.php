<?php
declare(strict_types=1);
ob_start();
$errors = \App\Core\Session::getFlash('errors') ?? [];
/** @var \App\Models\Task $task */
?>
<div class="page-header">
    <h1 class="page-header__title">Edit Task</h1>
    <a href="?page=admin.tasks" class="btn btn--secondary">Back to tasks</a>
</div>

<div class="card" style="max-width:640px">
    <form method="post" action="?page=admin.tasks.update&id=<?= $task->id ?>" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>
        <div class="form-group <?= isset($errors['title']) ? 'form-group--error' : '' ?>">
            <label for="title">Title</label>
            <input type="text" id="title" name="title"
                   value="<?= old('title', $task->title) ?>" required>
            <?php if (isset($errors['title'])): ?>
                <span class="form-error"><?= e($errors['title']) ?></span>
            <?php endif; ?>
        </div>
        <div class="form-group <?= isset($errors['description']) ? 'form-group--error' : '' ?>">
            <label for="description">Description <span class="form-hint">optional</span></label>
            <textarea id="description" name="description"><?= old('description', $task->description ?? '') ?></textarea>
            <?php if (isset($errors['description'])): ?>
                <span class="form-error"><?= e($errors['description']) ?></span>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="pending"   <?= old('status', $task->status) === 'pending'   ? 'selected' : '' ?>>Pending</option>
                <option value="completed" <?= old('status', $task->status) === 'completed' ? 'selected' : '' ?>>Completed</option>
            </select>
        </div>
        <div class="form-group">
            <label for="image">Replace image <span class="form-hint">optional, max 2 MB</span></label>
            <?php if ($task->imagePath): ?>
                <img src="<?= e($task->imagePath) ?>" alt="" class="avatar avatar--lg" style="margin-bottom:var(--sp-2)">
            <?php endif; ?>
            <input type="file" id="image" name="image" accept="image/*">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn--primary">Save changes</button>
            <a href="?page=admin.tasks" class="btn btn--secondary">Cancel</a>
        </div>
    </form>
</div>
<?php $content = ob_get_clean(); require dirname(__DIR__) . '/layouts/app.php'; ?>
