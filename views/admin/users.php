<?php
declare(strict_types=1);
ob_start();
/** @var \App\Models\User[] $users */
/** @var array<string,mixed> $currentUser */
?>
<div class="page-header">
    <div>
        <h1 class="page-header__title">Users</h1>
        <p class="page-header__sub"><?= count($users) ?> total</p>
    </div>
</div>

<?php if (empty($users)): ?>
    <div class="empty-state">
        <div class="empty-state__title">No users found.</div>
    </div>
<?php else: ?>
    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td class="text-muted text-sm"><?= $user->id ?></td>
                        <td>
                            <?php if ($user->avatarPath): ?>
                                <img src="<?= e($user->avatarPath) ?>" class="avatar" alt="" style="display:inline-block;margin-right:var(--sp-2);vertical-align:middle">
                            <?php endif; ?>
                            <?= e($user->fullName()) ?>
                        </td>
                        <td><?= e($user->email) ?></td>
                        <td><span class="badge badge--<?= $user->role === 'admin' ? 'admin' : 'pending' ?>"><?= e($user->role) ?></span></td>
                        <td class="text-muted text-sm"><?= e($user->createdAt) ?></td>
                        <td>
                            <?php if ($user->id !== (int) $currentUser['id']): ?>
                                <form method="post" action="?page=admin.users.delete&id=<?= $user->id ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn--danger btn--sm"
                                            data-confirm="Delete <?= e($user->fullName()) ?> and all their tasks?">Delete</button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted text-sm">You</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php $content = ob_get_clean(); require dirname(__DIR__) . '/layouts/app.php'; ?>
