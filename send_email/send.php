<?php
/**
 * Support form handler.
 * 1. Server-side validation.
 * 2. Always save the ticket to support_tickets.
 * 3. Try SMTP delivery with PHPMailer if the library and credentials exist.
 * Credentials are never stored in this file: they come from ../smtp_config.php
 * (one level above the app) via config.php.
 */
require __DIR__ . '/../db.php';
start_session();
require __DIR__ . '/../models/SupportModel.php';
csrf_check();

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

$errors = [];
if (mb_strlen($name) < 2) {
    $errors['name'] = 'Please enter your name (at least 2 characters).';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}
if ($subject === '' || strlen($subject) > 80) {
    $errors['subject'] = 'A subject is required and must be 80 characters or fewer.';
}
if (mb_strlen($message) < 10) {
    $errors['message'] = 'Please write at least 10 characters.';
}

if ($errors) {
    $_SESSION['support_errors'] = $errors;
    $_SESSION['support_old'] = compact('name', 'email', 'subject', 'message');
    header('Location: index.php');
    exit;
}

$ticketId = (new SupportModel())->create($name, $email, $subject, $message);

$mailState = 'not-configured';
$mailDetail = '';
$smtp = $GLOBALS['SMTP'];
$library = __DIR__ . '/PHPMailer/src/PHPMailer.php';

if (!empty($smtp['host']) && is_file($library)) {
    require $library;
    require __DIR__ . '/PHPMailer/src/Exception.php';
    require __DIR__ . '/PHPMailer/src/SMTP.php';

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = $smtp['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $smtp['username'];
        $mail->Password = $smtp['password'];
        $mail->SMTPSecure = $smtp['secure'] ?? 'ssl';
        $mail->Port = (int) ($smtp['port'] ?? 465);
        $mail->CharSet = 'UTF-8';
        $mail->setFrom($smtp['username'], SITE_NAME);
        $mail->addReplyTo($email, $name);          // reply goes straight to the customer
        $mail->addAddress(SUPPORT_EMAIL);          // hard-coded support inbox
        $mail->addAddress($email);                 // copy to the customer
        $mail->Subject = $subject;
        $mail->Body = "Ticket #$ticketId\nName: $name\nEmail: $email\n\n$message";
        $mail->send();
        $mailState = 'sent';
    } catch (Throwable $ex) {
        $mailState = 'failed';
        $mailDetail = 'SMTP is unavailable from this host.';
    }
} else {
    $mailDetail = 'SMTP credentials are not set on this server, so the ticket was stored but no email was sent.';
}

$safe = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$navBase = '../';
$active = 'contact';
$pageTitle = 'Message received | ' . SITE_NAME;
require __DIR__ . '/../views/partials/header.php';
?>
<div class="container">
    <h2>Thank you, <?= $safe($name) ?></h2>
    <p>Your enquiry has been saved as <strong>ticket #<?= (int) $ticketId ?></strong>.</p>
    <p>Email delivery status: <strong><?= $safe($mailState) ?></strong>
        <?php if ($mailDetail !== ''): ?><br><span class="muted"><?= $safe($mailDetail) ?></span><?php endif; ?>
    </p>
    <p>A reply will be sent to <?= $safe($email) ?>.</p>
    <p><a class="btn" href="<?= e($navBase . url('home')) ?>">Back to the restaurant</a></p>
</div>
<?php require __DIR__ . '/../views/partials/footer.php'; ?>
