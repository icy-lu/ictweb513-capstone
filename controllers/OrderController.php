<?php
class OrderController
{
    public function checkout()
    {
        $cart = (new CartModel())->items();
        if (empty($cart['lines'])) {
            redirect('cart');
        }
        $error = '';
        $pageTitle = 'Checkout | ' . SITE_NAME;
        $active = 'cart';
        include __DIR__ . '/../views/checkout.php';
    }

    public function submit()
    {
        csrf_check();
        $cart = (new CartModel())->items();
        if (empty($cart['lines'])) {
            redirect('cart');
        }

        $customer = [
            'name' => post('customer_name'),
            'phone' => preg_replace('/\s+/', '', post('customer_phone')),
            'email' => post('customer_email'),
            'order_type' => post('order_type', 'pickup'),
            'address' => post('address'),
            'notes' => post('notes'),
            'payment_method' => post('payment_method', 'Card'),
        ];
        $errors = [];
        if (mb_strlen($customer['name']) < 2) {
            $errors[] = 'Please enter your full name.';
        }
        if (!preg_match('/^[0-9+\-]{8,15}$/', $customer['phone'])) {
            $errors[] = 'Please enter a valid phone number.';
        }
        if ($customer['email'] !== '' && !filter_var($customer['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (!in_array($customer['order_type'], ['pickup', 'delivery'], true)) {
            $errors[] = 'Please choose pick-up or delivery.';
        }
        if ($customer['order_type'] === 'delivery' && mb_strlen($customer['address']) < 8) {
            $errors[] = 'A delivery address is required for delivery orders.';
        }

        if ($errors) {
            $error = implode(' ', $errors);
            $pageTitle = 'Checkout | ' . SITE_NAME;
            $active = 'cart';
            include __DIR__ . '/../views/checkout.php';
            return;
        }

        $result = (new OrderModel())->create($customer, $cart['lines'], $cart['total']);
        if (!$result['ok']) {
            $error = $result['error'];
            $pageTitle = 'Checkout | ' . SITE_NAME;
            $active = 'cart';
            include __DIR__ . '/../views/checkout.php';
            return;
        }

        (new CartModel())->clear();
        grant_order($result['order_id']);
        redirect('payment', ['id' => $result['order_id']]);
    }

    public function payment()
    {
        $order = (new OrderModel())->get((int) query_param('id', 0));
        if (!$order || !order_accessible($order)) {
            redirect('lookup');
        }
        $total = (float) $order['total_price'];
        $pageTitle = 'Payment | ' . SITE_NAME;
        $active = 'cart';
        include __DIR__ . '/../views/payment.php';
    }

    /** Simulated payment: the card number is never stored. */
    public function confirmPayment()
    {
        csrf_check();
        $id = (int) post('order_id', 0);
        $card = preg_replace('/\D/', '', post('card_number'));
        $order = (new OrderModel())->get($id);
        if (!$order || !order_accessible($order)) {
            redirect('lookup');
        }
        if (strlen($card) < 12) {
            $total = (float) $order['total_price'];
            $error = 'Please enter a valid card number.';
            $pageTitle = 'Payment | ' . SITE_NAME;
            $active = 'cart';
            include __DIR__ . '/../views/payment.php';
            return;
        }
        $stmt = db()->prepare('UPDATE orders SET payment_method = ? WHERE id = ?');
        $stmt->execute(['Card ending ' . substr($card, -4) . ' (simulated)', $id]);
        redirect('thankyou', ['id' => $id]);
    }

    public function thankyou()
    {
        $order = (new OrderModel())->get((int) query_param('id', 0));
        if (!$order || !order_accessible($order)) {
            redirect('lookup');
        }
        $items = (new OrderModel())->items($order['id']);
        $pageTitle = 'Thank you | ' . SITE_NAME;
        $active = 'cart';
        include __DIR__ . '/../views/thankyou.php';
    }

    public function status()
    {
        $order = null;
        $items = [];
        $id = (int) query_param('id', 0);
        if ($id > 0) {
            $order = (new OrderModel())->get($id);
            if ($order && order_accessible($order)) {
                $items = (new OrderModel())->items($id);
            } else {
                $order = null;
            }
        }
        $pageTitle = 'Order status | ' . SITE_NAME;
        $active = 'status';
        include __DIR__ . '/../views/status.php';
    }

    public function lookup()
    {
        $phone = query_param('phone', '');
        $orders = [];
        if ($phone !== '') {
            $orders = (new OrderModel())->findByPhone($phone);
            foreach ($orders as $found) {
                grant_order($found['id']);
            }
        }
        $pageTitle = 'Order lookup | ' . SITE_NAME;
        $active = 'lookup';
        include __DIR__ . '/../views/lookup.php';
    }

    public function reorder()
    {
        csrf_check();
        $id = (int) post('order_id', 0);
        $order = (new OrderModel())->get($id);
        if (!$order || !order_accessible($order)) {
            redirect('lookup');
        }
        $cart = new CartModel();
        $cart->clear();
        foreach ((new OrderModel())->items($id) as $line) {
            $cart->setQuantity($line['menu_item_id'], $line['quantity']);
        }
        redirect('checkout');
    }
}
