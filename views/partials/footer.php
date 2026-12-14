<?php $navBase = $navBase ?? ''; ?>
<footer>
    <p><?= e(SITE_NAME) ?>, Castlereagh St Sydney | All Rights Reserved</p>
    <p class="footer-links">
        <a href="<?= e($navBase . url('staff-login')) ?>">Staff login</a>
        <span class="sep">|</span>
        <a href="<?= e($navBase) ?>send_email/index.php">Contact</a>
    </p>
</footer>
</body>
</html>
