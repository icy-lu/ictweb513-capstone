<?php
$staff = $_SESSION['staff'] ?? null;
$staffActive = $staffActive ?? '';
$staffPageTitle = $staffPageTitle ?? 'Staff area';
if (!function_exists('staff_class')) {
    function staff_class($key, $active)
    {
        return 'staff-link' . ($key === $active ? ' is-active' : '');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($staffPageTitle) ?> | <?= e(SITE_NAME) ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body class="staff-body">
<div class="staff-top-bar">
    <h1><?= e(SITE_NAME) ?> <span class="staff-tag">Staff area</span><?= $staff ? ' (' . e($staff['username']) . ')' : '' ?></h1>
    <div class="staff-links">
        <a class="<?= staff_class('kitchen', $staffActive) ?>" href="<?= e(url('kitchen')) ?>">Kitchen queue</a>
        <a class="<?= staff_class('orders', $staffActive) ?>" href="<?= e(url('orders')) ?>">Orders</a>
        <a class="<?= staff_class('inventory', $staffActive) ?>" href="<?= e(url('inventory')) ?>">Inventory</a>
        <a class="<?= staff_class('dashboard', $staffActive) ?>" href="<?= e(url('dashboard')) ?>">Revenue dashboard</a>
        <a class="staff-link" href="<?= e(url('home')) ?>">View site</a>
        <a class="staff-link" href="<?= e(url('staff-logout')) ?>">Logout</a>
    </div>
</div>
