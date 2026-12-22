<?php include __DIR__ . '/partials/header.php'; ?>
<div class="container narrow">
    <h2>Create a customer account</h2>
    <?php if ($error !== ''): ?><p class="flash error"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="<?= e(url('register-post')) ?>" class="panel-form">
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" required minlength="2">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone</label>
            <input id="phone" type="tel" name="phone" required pattern="[0-9+\- ]{8,15}">
        </div>
        <div class="form-group">
            <label for="password">Password (min 8 characters)</label>
            <input id="password" type="password" name="password" required minlength="8">
        </div>
        <button class="btn" type="submit">Create account</button>
    </form>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
