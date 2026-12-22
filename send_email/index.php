<?php
/**
 * Customer support webform. Posts to send_email/send.php.
 * The ticket id and validation errors come back through the session.
 * Layout reuses the main site header and footer so the navigation matches.
 */
require __DIR__ . '/../db.php';   // config + e() + url() helpers used by the shared header
start_session();

$errors = $_SESSION['support_errors'] ?? [];
$old = $_SESSION['support_old'] ?? ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
unset($_SESSION['support_errors'], $_SESSION['support_old']);

$navBase = '../';
$active = 'contact';
$pageTitle = 'Contact us | ' . SITE_NAME;
require __DIR__ . '/../views/partials/header.php';
?>
<div class="container">
    <h2 style="text-align:center;">Customer Support</h2>
    <p style="text-align:center;">Questions about an order, a booking or the menu? Send us a message and we will reply to your email.</p>
    <form action="send.php" method="post" novalidate class="panel-form">
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="name">Name (required)</label>
            <input type="text" id="name" name="name" required minlength="2" value="<?= e($old['name']) ?>">
            <?php if (isset($errors['name'])): ?><span class="error"><?= e($errors['name']) ?></span><?php endif; ?>
        </div>
        <div class="form-group">
            <label for="email">Email (required)</label>
            <input type="email" id="email" name="email" required value="<?= e($old['email']) ?>">
            <?php if (isset($errors['email'])): ?><span class="error"><?= e($errors['email']) ?></span><?php endif; ?>
        </div>
        <div class="form-group">
            <label for="subject">Subject (required, max 80 characters)</label>
            <input type="text" id="subject" name="subject" required maxlength="80" value="<?= e($old['subject']) ?>">
            <?php if (isset($errors['subject'])): ?><span class="error"><?= e($errors['subject']) ?></span><?php endif; ?>
        </div>
        <div class="form-group">
            <label for="message">Message (required, min 10 characters)</label>
            <textarea id="message" name="message" rows="6" required minlength="10"><?= e($old['message']) ?></textarea>
            <?php if (isset($errors['message'])): ?><span class="error"><?= e($errors['message']) ?></span><?php endif; ?>
        </div>
        <div style="text-align:center;">
            <button class="btn" type="submit">Send message</button>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../views/partials/footer.php'; ?>
