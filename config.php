<?php
/**
 * Global configuration. No secrets are stored in this file.
 * SMTP credentials are read from a file outside the web root (see README).
 */

define('SITE_NAME', 'The Meat and Wine Co');
define('SITE_SLOGAN', 'Premium Steak & Wine, Castlereagh St Sydney');
define('SUPPORT_EMAIL', getenv('SUPPORT_EMAIL') ?: '421976573@qq.com');
define('CURRENCY', '$');

// Credentials live outside the web root: C:\xampp\smtp_config.php locally,
// ~/smtp_config.php on the host. A copy next to the app is only a fallback.
$smtpCandidates = [
    dirname(__DIR__, 2) . '/smtp_config.php',
    dirname(__DIR__) . '/smtp_config.php',
];
$GLOBALS['SMTP'] = [];
foreach ($smtpCandidates as $smtpConfigFile) {
    if (is_file($smtpConfigFile)) {
        $GLOBALS['SMTP'] = (array) require $smtpConfigFile;
        break;
    }
}
