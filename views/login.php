<?php include __DIR__ . '/partials/header.php'; ?>
<div class="container narrow">
    <h2>Customer login</h2>
    <?php if (!empty($denied)): ?><p class="flash">Please log in to open the live menu.</p><?php endif; ?>
    <?php if ($error !== ''): ?><p class="flash error"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="<?= e(url('login-post')) ?>" class="panel-form">
        <?= csrf_field() ?>
        <input type="hidden" name="next" value="<?= e($next) ?>">
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </div>
        <button class="btn" type="submit">Log in</button>
    </form>
    <p>No account yet? <a href="<?= e(url('register')) ?>">Create one</a>.</p>
    <p class="muted">Restaurant staff? <a href="<?= e(url('staff-login')) ?>">Staff login</a> (kitchen, inventory, dashboard).</p>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
