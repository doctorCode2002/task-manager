<?php ob_start(); ?>
<div class="auth-card">
    <h1 class="auth-title">Sign in</h1>
    <?php if ($flash = \App\Core\Session::getFlash('error')): ?>
        <div class="alert alert--error"><?= e($flash) ?></div>
    <?php endif; ?>
    <?php if ($flash = \App\Core\Session::getFlash('success')): ?>
        <div class="alert alert--success"><?= e($flash) ?></div>
    <?php endif; ?>
    <form method="post" action="?page=auth.login.post" novalidate>
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="<?= old('email') ?>"
                   autocomplete="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn btn--primary btn--full">Sign in</button>
    </form>
    <p class="auth-footer">No account? <a href="?page=auth.register">Create one</a></p>
</div>
<?php $content = ob_get_clean(); require dirname(__DIR__) . '/layouts/auth.php'; ?>
