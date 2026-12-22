<?php
$pageTitle = $pageTitle ?? SITE_NAME;
$active = '';
$navBase = '';
require __DIR__ . '/partials/header.php';
?>
<div class="container narrow">
    <h2>Staff login</h2>
    <?php if (!empty($denied)): ?>
        <p class="flash error">Access denied — staff login required.</p>
    <?php endif; ?>
    <?php if ($error !== ''): ?><p class="flash error"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="<?= e(url('staff-login-post')) ?>" class="panel-form">
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="username">Username</label>
            <input id="username" type="text" name="username" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </div>
        <button class="btn" type="submit">Sign in</button>
    </form>
    <p class="muted"><a href="<?= e(url('home')) ?>">Back to the website</a></p>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
