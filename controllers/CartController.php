<?php
class CartController
{
    public function index()
    {
        $cart = (new CartModel())->items();
        $message = $_SESSION['flash'] ?? '';
        unset($_SESSION['flash']);
        $pageTitle = 'Cart | ' . SITE_NAME;
        $active = 'cart';
        include __DIR__ . '/../views/cart.php';
    }

    public function add()
    {
        csrf_check();
        $id = (int) post('id', query_param('id', 0));
        $qty = (int) post('qty', query_param('qty', 1));
        $error = (new CartModel())->add($id, $qty);
        if ($error !== '') {
            $_SESSION['flash'] = $error;
        }
        redirect('cart');
    }

    public function update()
    {
        csrf_check();
        $cart = new CartModel();
        $quantities = $_POST['qty'] ?? [];
        foreach ((array) $quantities as $dishId => $qty) {
            $cart->setQuantity((int) $dishId, (int) $qty);
        }
        redirect('cart');
    }

    public function remove()
    {
        csrf_check();
        (new CartModel())->remove((int) post('id', query_param('id', 0)));
        redirect('cart');
    }
}
