<?php
class MenuController
{
    /** SQLite driven menu, customer login required. */
    public function index()
    {
        if (empty($_SESSION['customer'])) {
            redirect('login', ['next' => 'menu', 'denied' => 1]);
        }
        $menu = new MenuModel();
        $dishes = $menu->all();
        $categories = $menu->categories();
        $pageTitle = 'Menu | ' . SITE_NAME;
        $active = 'menu';
        include __DIR__ . '/../views/menu.php';
    }

    /** Array driven menu, public. */
    public function arrayMenu()
    {
        $dishes = (new MenuModel())->getArrayMenu();
        $pageTitle = 'Menu (array source) | ' . SITE_NAME;
        $active = 'menu';
        include __DIR__ . '/../views/menu_array.php';
    }

    public function item()
    {
        $id = (int) query_param('id', 0);
        $menu = new MenuModel();
        $dish = $menu->dish($id);
        if (!$dish) {
            redirect('menu-array');
        }
        $reviews = $menu->reviews($id);
        $rating = $menu->averageRating($id) ?: $dish['rating'];
        $pageTitle = $dish['name'] . ' | ' . SITE_NAME;
        $active = 'menu';
        include __DIR__ . '/../views/item.php';
    }

    public function review()
    {
        csrf_check();
        $id = (int) post('dish_id', 0);
        $rating = (int) post('rating', 0);
        $comment = post('comment');
        if ($rating >= 1 && $rating <= 5 && mb_strlen($comment) >= 3) {
            (new MenuModel())->addReview($id, $rating, $comment);
        }
        redirect('item', ['id' => $id]);
    }
}
