<?php
$pageTitle = $pageTitle ?? SITE_NAME;
$active = $active ?? '';
$navBase = $navBase ?? '';           // '../' when the page lives in a sub folder
$customer = $_SESSION['customer'] ?? null;
$cartCount = array_sum($_SESSION['cart'] ?? []);
function nav_class($key, $active)
{
    return $key === $active ? ' class="active"' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link rel="stylesheet" href="<?= e($navBase) ?>style.css">
</head>
<body>
<nav>
    <a href="<?= e($navBase . url('home')) ?>" class="logo"><?= e(SITE_NAME) ?></a>
    <div class="nav-links">
        <a href="<?= e($navBase . url('home')) ?>"<?= nav_class('home', $active) ?>>Home</a>
        <a href="<?= e($navBase . url('menu-array')) ?>"<?= nav_class('menu', $active) ?>>Menu</a>
        <a href="<?= e($navBase . url('lookup')) ?>"<?= nav_class('lookup', $active) ?>>Order status</a>
        <a href="<?= e($navBase . url('about')) ?>"<?= nav_class('about', $active) ?>>About</a>
        <a href="<?= e($navBase) ?>send_email/index.php"<?= nav_class('contact', $active) ?>>Contact</a>
        <a href="<?= e($navBase . url('cart')) ?>"<?= nav_class('cart', $active) ?>>Cart (<?= (int) $cartCount ?>)</a>
        <?php if ($customer): ?>
            <a href="<?= e($navBase . url('logout')) ?>">Logout</a>
        <?php else: ?>
            <a href="<?= e($navBase . url('login')) ?>"<?= nav_class('login', $active) ?>>Login</a>
        <?php endif; ?>
    </div>
</nav>
