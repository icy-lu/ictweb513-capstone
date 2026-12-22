<?php
class AuthController
{
    public function login()
    {
        $error = '';
        $denied = (int) query_param('denied', 0) === 1;
        $next = query_param('next', 'menu');
        $pageTitle = 'Customer login | ' . SITE_NAME;
        $active = 'login';
        include __DIR__ . '/../views/login.php';
    }

    public function doLogin()
    {
        csrf_check();
        $email = post('email');
        $password = post('password');
        $user = (new UserModel())->verify($email, $password);
        if (!$user) {
            $error = 'Email or password is incorrect.';
            $denied = false;
            $next = post('next', 'menu');
            $pageTitle = 'Customer login | ' . SITE_NAME;
            $active = 'login';
            include __DIR__ . '/../views/login.php';
            return;
        }
        $_SESSION['customer'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']];
        redirect(post('next', 'menu'));
    }

    public function register()
    {
        $error = '';
        $pageTitle = 'Create account | ' . SITE_NAME;
        $active = 'login';
        include __DIR__ . '/../views/register.php';
    }

    public function doRegister()
    {
        csrf_check();
        $name = post('name');
        $email = post('email');
        $phone = preg_replace('/\s+/', '', post('phone'));
        $password = post('password');
        $users = new UserModel();
        $error = '';
        if (mb_strlen($name) < 2) {
            $error = 'Please enter your name.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (!preg_match('/^[0-9+\-]{8,15}$/', $phone)) {
            $error = 'Please enter a valid phone number.';
        } elseif (strlen($password) < 8) {
            $error = 'Password must be at least 8 characters.';
        } elseif ($users->findByEmail($email)) {
            $error = 'That email is already registered.';
        }

        if ($error !== '') {
            $pageTitle = 'Create account | ' . SITE_NAME;
            $active = 'login';
            include __DIR__ . '/../views/register.php';
            return;
        }

        $users->create($name, $email, $phone, $password);
        $user = $users->findByEmail($email);
        $_SESSION['customer'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']];
        redirect('menu');
    }

    public function logout()
    {
        unset($_SESSION['customer']);
        redirect('home');
    }
}
