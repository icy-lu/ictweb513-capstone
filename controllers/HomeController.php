<?php
class HomeController
{
    public function index()
    {
        $menu = new MenuModel();
        $dishes = array_slice($menu->all(), 0, 4);
        $pageTitle = 'Home | ' . SITE_NAME;
        $active = 'home';
        include __DIR__ . '/../views/home.php';
    }

    public function about()
    {
        $pageTitle = 'About us | ' . SITE_NAME;
        $active = 'about';
        include __DIR__ . '/../views/about.php';
    }
}
