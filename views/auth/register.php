<?php
declare(strict_types=1);
ob_start();
$errors = \App\Core\Session::getFlash('errors') ?? [];
?>
<div class="auth-card">
    <h1 class="auth-title">Create account</h1>
    <form method="post" action="?page=auth.register.post" novalidate>
        <?= csrf_field() ?>
        <div class="form-row">
            <div class="form-group <?= isset($errors['first_name']) ? 'form-group--error' : '' ?>">
                <label for="first_name">First name</label>
                <input type="text" id="first_name" name="first_name"
                       value="<?= old('first_name') ?>" autocomplete="given-name" required>
                <?php if (isset($errors['first_name'])): ?>
                    <span class="form-error"><?= e($errors['first_name']) ?></span>
                <?php endif; ?>
            </div>
            <div class="form-group <?= isset($errors['last_name']) ? 'form-group--error' : '' ?>">
                <label for="last_name">Last name</label>
                <input type="text" id="last_name" name="last_name"
                       value="<?= old('last_name') ?>" autocomplete="family-name" required>
                <?php if (isset($errors['last_name'])): ?>
                    <span class="form-error"><?= e($errors['last_name']) ?></span>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-group <?= isset($errors['email']) ? 'form-group--error' : '' ?>">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="<?= old('email') ?>" autocomplete="email" required>
            <?php if (isset($errors['email'])): ?>
                <span class="form-error"><?= e($errors['email']) ?></span>
            <?php endif; ?>
        </div>
        <div class="form-group <?= isset($errors['password']) ? 'form-group--error' : '' ?>">
            <label for="password">Password <span class="form-hint">min. 8 characters</span></label>
            <input type="password" id="password" name="password"
                   autocomplete="new-password" required>
            <?php if (isset($errors['password'])): ?>
                <span class="form-error"><?= e($errors['password']) ?></span>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="password_confirmation">Confirm password</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   autocomplete="new-password" required>
        </div>
        <button type="submit" class="btn btn--primary btn--full">Create account</button>
    </form>
    <p class="auth-footer">Already have an account? <a href="?page=auth.login">Sign in</a></p>
</div>
<?php $content = ob_get_clean(); require dirname(__DIR__) . '/layouts/auth.php'; ?>
