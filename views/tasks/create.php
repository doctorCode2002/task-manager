<?php
declare(strict_types=1);
ob_start();
$errors = \App\Core\Session::getFlash('errors') ?? [];
?>
<div class="page-header">
    <h1 class="page-header__title">New Task</h1>
</div>

<div class="card" style="max-width:640px">
    <form method="post" action="?page=tasks.store" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>
        <div class="form-group <?= isset($errors['title']) ? 'form-group--error' : '' ?>">
            <label for="title">Title</label>
            <input type="text" id="title" name="title"
                   value="<?= old('title') ?>" required>
            <?php if (isset($errors['title'])): ?>
                <span class="form-error"><?= e($errors['title']) ?></span>
            <?php endif; ?>
        </div>
        <div class="form-group <?= isset($errors['description']) ? 'form-group--error' : '' ?>">
            <label for="description">Description <span class="form-hint">optional</span></label>
            <textarea id="description" name="description"><?= old('description') ?></textarea>
            <?php if (isset($errors['description'])): ?>
                <span class="form-error"><?= e($errors['description']) ?></span>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="image">Image <span class="form-hint">optional, max 2 MB — JPEG, PNG, GIF, WebP</span></label>
            <input type="file" id="image" name="image" accept="image/*">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn--primary">Create task</button>
            <a href="?page=tasks" class="btn btn--secondary">Cancel</a>
        </div>
    </form>
</div>
<?php $content = ob_get_clean(); require dirname(__DIR__) . '/layouts/app.php'; ?>
