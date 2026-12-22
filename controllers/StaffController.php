<?php
class StaffController
{
    /** Access control used by every staff page. */
    private function guard()
    {
        if (empty($_SESSION['staff'])) {
            redirect('staff-login', ['denied' => 1]);
        }
    }

    public function login()
    {
        if (!empty($_SESSION['staff'])) {
            redirect('dashboard');
        }
        $error = '';
        $denied = (int) query_param('denied', 0) === 1;
        $pageTitle = 'Staff login | ' . SITE_NAME;
        include __DIR__ . '/../views/staff_login.php';
    }

    public function doLogin()
    {
        csrf_check();
        $username = post('username');
        $password = post('password');
        $staff = (new StaffModel())->verify($username, $password);
        if (!$staff) {
            $error = 'Username or password is incorrect.';
            $denied = false;
            $pageTitle = 'Staff login | ' . SITE_NAME;
            include __DIR__ . '/../views/staff_login.php';
            return;
        }
        $_SESSION['staff'] = ['id' => $staff['id'], 'username' => $staff['username'], 'role' => $staff['role']];
        redirect('dashboard');
    }

    public function logout()
    {
        unset($_SESSION['staff']);
        redirect('staff-login');
    }

    public function inventory()
    {
        $this->guard();
        $dishes = (new MenuModel())->all();
        $pageTitle = 'Inventory | ' . SITE_NAME;
        include __DIR__ . '/../views/inventory.php';
    }

    public function saveStock()
    {
        $this->guard();
        csrf_check();
        (new MenuModel())->setStock((int) post('id', 0), (int) post('quantity_remaining', 0));
        redirect('inventory');
    }

    public function kitchen()
    {
        $this->guard();
        $queue = (new OrderModel())->queue();
        $message = $_SESSION['flash'] ?? '';
        unset($_SESSION['flash']);
        $pageTitle = 'Kitchen queue | ' . SITE_NAME;
        include __DIR__ . '/../views/kitchen.php';
    }

    public function advance()
    {
        $this->guard();
        csrf_check();
        [$ok, $message] = (new OrderModel())->advance((int) post('order_id', 0));
        $_SESSION['flash'] = $message;
        redirect('kitchen');
    }

    public function orders()
    {
        $this->guard();
        $orders = (new OrderModel())->all();
        $message = $_SESSION['flash'] ?? '';
        unset($_SESSION['flash']);
        $pageTitle = 'Orders | ' . SITE_NAME;
        include __DIR__ . '/../views/orders.php';
    }

    public function orderDetail()
    {
        $this->guard();
        $order = (new OrderModel())->get((int) query_param('id', 0));
        $items = $order ? (new OrderModel())->items($order['id']) : [];
        $pageTitle = 'Order detail | ' . SITE_NAME;
        include __DIR__ . '/../views/order_detail.php';
    }

    public function cancel()
    {
        $this->guard();
        csrf_check();
        [$ok, $message] = (new OrderModel())->cancel((int) post('order_id', 0));
        $_SESSION['flash'] = $message;
        redirect('orders');
    }

    public function dashboard()
    {
        $this->guard();
        $orders = new OrderModel();
        $revenue = $orders->servedRevenue();
        $daily = $orders->revenueLastSevenDays();
        $top = (new MenuModel())->topSelling(5);
        $recent = $orders->recent(10);
        $pageTitle = 'Revenue dashboard | ' . SITE_NAME;
        include __DIR__ . '/../views/dashboard.php';
    }
}
