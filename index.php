<?php
/**
 * Single entry point. Every page is reached through index.php?page=...
 */
require __DIR__ . '/db.php';
start_session();

require __DIR__ . '/models/MenuModel.php';
require __DIR__ . '/models/CartModel.php';
require __DIR__ . '/models/OrderModel.php';
require __DIR__ . '/models/UserModel.php';
require __DIR__ . '/models/StaffModel.php';
require __DIR__ . '/models/SupportModel.php';

require __DIR__ . '/controllers/HomeController.php';
require __DIR__ . '/controllers/MenuController.php';
require __DIR__ . '/controllers/CartController.php';
require __DIR__ . '/controllers/OrderController.php';
require __DIR__ . '/controllers/AuthController.php';
require __DIR__ . '/controllers/StaffController.php';

$page = query_param('page', 'home');
$routes = [
    'home'            => ['HomeController', 'index'],
    'about'           => ['HomeController', 'about'],
    'menu'            => ['MenuController', 'index'],        // SQLite, customer login required
    'menu-array'      => ['MenuController', 'arrayMenu'],    // PHP array, public
    'item'            => ['MenuController', 'item'],
    'review'          => ['MenuController', 'review'],
    'cart'            => ['CartController', 'index'],
    'cart-add'        => ['CartController', 'add'],
    'cart-update'     => ['CartController', 'update'],
    'cart-remove'     => ['CartController', 'remove'],
    'checkout'        => ['OrderController', 'checkout'],
    'order-submit'    => ['OrderController', 'submit'],
    'payment'         => ['OrderController', 'payment'],
    'payment-confirm' => ['OrderController', 'confirmPayment'],
    'thankyou'        => ['OrderController', 'thankyou'],
    'status'          => ['OrderController', 'status'],
    'lookup'          => ['OrderController', 'lookup'],
    'reorder'         => ['OrderController', 'reorder'],
    'login'           => ['AuthController', 'login'],
    'login-post'      => ['AuthController', 'doLogin'],
    'register'        => ['AuthController', 'register'],
    'register-post'   => ['AuthController', 'doRegister'],
    'logout'          => ['AuthController', 'logout'],
    'staff-login'     => ['StaffController', 'login'],
    'staff-login-post'=> ['StaffController', 'doLogin'],
    'staff-logout'    => ['StaffController', 'logout'],
    'inventory'       => ['StaffController', 'inventory'],
    'inventory-save'  => ['StaffController', 'saveStock'],
    'kitchen'         => ['StaffController', 'kitchen'],
    'advance'         => ['StaffController', 'advance'],
    'orders'          => ['StaffController', 'orders'],
    'order-detail'    => ['StaffController', 'orderDetail'],
    'cancel'          => ['StaffController', 'cancel'],
    'dashboard'       => ['StaffController', 'dashboard'],
];

if (!isset($routes[$page])) {
    http_response_code(404);
    $page = 'not-found';
} else {
    [$class, $method] = $routes[$page];
    (new $class())->$method();
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Page not found | <?= e(SITE_NAME) ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include __DIR__ . '/views/partials/header.php'; ?>
<div class="container">
    <h2>Page not found</h2>
    <p>The page you asked for does not exist. <a href="<?= e(url('home')) ?>">Back to home</a>.</p>
</div>
<?php include __DIR__ . '/views/partials/footer.php'; ?>
</body>
</html>
