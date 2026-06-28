<?php
declare(strict_types=1);
ob_start();
$errors = \App\Core\Session::getFlash('errors') ?? [];
/** @var \App\Models\User $user */
?>
<div class="page-header">
    <h1 class="page-header__title">My Profile</h1>
</div>

<div class="card" style="max-width:640px">
    <?php if ($user->avatarPath): ?>
        <img src="<?= e($user->avatarPath) ?>" alt="Avatar" class="avatar avatar--lg" style="margin-bottom:var(--sp-6)">
    <?php endif; ?>

    <form method="post" action="?page=profile.update" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>
        <div class="form-row">
            <div class="form-group <?= isset($errors['first_name']) ? 'form-group--error' : '' ?>">
                <label for="first_name">First name</label>
                <input type="text" id="first_name" name="first_name"
                       value="<?= old('first_name', $user->firstName) ?>"
                       autocomplete="given-name" required>
                <?php if (isset($errors['first_name'])): ?>
                    <span class="form-error"><?= e($errors['first_name']) ?></span>
                <?php endif; ?>
            </div>
            <div class="form-group <?= isset($errors['last_name']) ? 'form-group--error' : '' ?>">
                <label for="last_name">Last name</label>
                <input type="text" id="last_name" name="last_name"
                       value="<?= old('last_name', $user->lastName) ?>"
                       autocomplete="family-name" required>
                <?php if (isset($errors['last_name'])): ?>
                    <span class="form-error"><?= e($errors['last_name']) ?></span>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-group <?= isset($errors['email']) ? 'form-group--error' : '' ?>">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="<?= old('email', $user->email) ?>"
                   autocomplete="email" required>
            <?php if (isset($errors['email'])): ?>
                <span class="form-error"><?= e($errors['email']) ?></span>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="avatar">Avatar <span class="form-hint">optional, max 2 MB — JPEG, PNG, GIF, WebP</span></label>
            <input type="file" id="avatar" name="avatar" accept="image/*">
        </div>
        <button type="submit" class="btn btn--primary">Save changes</button>
    </form>
</div>
<?php $content = ob_get_clean(); require dirname(__DIR__) . '/layouts/app.php'; ?>
