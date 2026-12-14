<?php
class MenuModel
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = db();
    }

    /** Categories for the menu filter. */
    public function categories()
    {
        return $this->pdo->query('SELECT * FROM categories ORDER BY id')->fetchAll();
    }

    /** SQLite-driven menu used by index.php?page=menu */
    public function all()
    {
        $sql = 'SELECT mi.*, c.name AS category_name
                FROM menu_items mi
                LEFT JOIN categories c ON c.id = mi.category_id
                ORDER BY mi.category_id, mi.id';
        return $this->pdo->query($sql)->fetchAll();
    }

    /** PHP array-driven menu used by index.php?page=menu-array (no database call). */
    public function getArrayMenu()
    {
        return [
            ['id' => 1, 'name' => 'Dry Aged Ribeye Steak', 'category' => 'Steaks', 'price' => 46.00, 'image' => 'ribeye.jpg', 'quantity_remaining' => 15, 'rating' => 4.8, 'description' => 'Dry aged 300 g ribeye, charred over open flame, served with red wine jus.'],
            ['id' => 2, 'name' => 'Grilled Lamb Cutlets', 'category' => 'Steaks', 'price' => 38.50, 'image' => 'grilled_lamb_cutlets.jpg', 'quantity_remaining' => 20, 'rating' => 4.6, 'description' => 'Four herb crusted cutlets with rosemary potatoes and minted pea puree.'],
            ['id' => 3, 'name' => 'Seared Barramundi', 'category' => 'Seafood', 'price' => 34.00, 'image' => 'barramundi.jpg', 'quantity_remaining' => 20, 'rating' => 4.4, 'description' => 'Crisp skin barramundi fillet with fennel salad and lemon butter.'],
            ['id' => 4, 'name' => 'Wine Braised Short Rib', 'category' => 'Steaks', 'price' => 42.00, 'image' => 'shortrib.jpg', 'quantity_remaining' => 20, 'rating' => 4.7, 'description' => 'Twelve hour braised short rib, parsnip mash and gremolata.'],
            ['id' => 5, 'name' => 'King Prawn Linguine', 'category' => 'Pasta', 'price' => 29.90, 'image' => 'prawn_linguine.jpg', 'quantity_remaining' => 20, 'rating' => 4.3, 'description' => 'Linguine tossed with king prawns, chilli, garlic and bisque butter.'],
            ['id' => 6, 'name' => 'Truffle Mac and Cheese', 'category' => 'Sides', 'price' => 18.00, 'image' => 'truffle_mac.jpg', 'quantity_remaining' => 20, 'rating' => 4.2, 'description' => 'Three cheese macaroni finished with black truffle oil and crumbs.'],
            ['id' => 7, 'name' => 'Chocolate Fondant', 'category' => 'Desserts', 'price' => 14.50, 'image' => 'fondant.jpg', 'quantity_remaining' => 0, 'rating' => 4.9, 'description' => 'Warm chocolate fondant with vanilla bean ice cream and berries.'],
            ['id' => 8, 'name' => 'Creme Brulee', 'category' => 'Desserts', 'price' => 12.90, 'image' => 'creme_brulee.jpg', 'quantity_remaining' => 20, 'rating' => 4.5, 'description' => 'Vanilla custard under a crisp caramel lid.'],
            ['id' => 9, 'name' => 'Seafood Risotto', 'category' => 'Seafood', 'price' => 32.50, 'image' => 'seafood_risotto.jpg', 'quantity_remaining' => 20, 'rating' => 4.4, 'description' => 'Carnaroli rice with prawns, mussels and saffron broth.'],
            ['id' => 10, 'name' => 'Beef Short Ribs', 'category' => 'Steaks', 'price' => 42.00, 'image' => 'beef_short_ribs.jpg', 'quantity_remaining' => 20, 'rating' => 4.6, 'description' => 'Slow cooked beef short ribs glazed with smoky barbecue sauce.'],
            ['id' => 11, 'name' => 'Garlic Prawns', 'category' => 'Seafood', 'price' => 26.90, 'image' => 'garlic_prawns.jpg', 'quantity_remaining' => 20, 'rating' => 4.3, 'description' => 'Tiger prawns pan seared in garlic and parsley butter.'],
            ['id' => 12, 'name' => 'Caesar Salad', 'category' => 'Sides', 'price' => 18.50, 'image' => 'caesar_salad.jpg', 'quantity_remaining' => 20, 'rating' => 4.0, 'description' => 'Cos lettuce, bacon, parmesan and house Caesar dressing.'],
            ['id' => 13, 'name' => 'Mushroom Ravioli', 'category' => 'Pasta', 'price' => 24.90, 'image' => 'mushroom_ravioli.jpg', 'quantity_remaining' => 20, 'rating' => 4.2, 'description' => 'Hand made ravioli filled with forest mushrooms and sage butter.'],
            ['id' => 14, 'name' => 'BBQ Pork Belly', 'category' => 'Steaks', 'price' => 30.90, 'image' => 'bbq_pork_belly.jpg', 'quantity_remaining' => 20, 'rating' => 4.4, 'description' => 'Twice cooked pork belly with apple slaw and sticky glaze.'],
            ['id' => 15, 'name' => 'Grilled Salmon', 'category' => 'Seafood', 'price' => 34.90, 'image' => 'grilled_salmon.jpg', 'quantity_remaining' => 20, 'rating' => 4.5, 'description' => 'Atlantic salmon fillet with asparagus and hollandaise.'],
        ];
    }

    public function dish($id)
    {
        $stmt = $this->pdo->prepare('SELECT mi.*, c.name AS category_name
                                     FROM menu_items mi
                                     LEFT JOIN categories c ON c.id = mi.category_id
                                     WHERE mi.id = ?');
        $stmt->execute([(int) $id]);
        return $stmt->fetch();
    }

    public function search($keyword)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM menu_items WHERE name LIKE ? OR description LIKE ? ORDER BY name');
        $stmt->execute(['%' . $keyword . '%', '%' . $keyword . '%']);
        return $stmt->fetchAll();
    }

    public function reviews($dishId)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM reviews WHERE menu_item_id = ? ORDER BY created_at DESC');
        $stmt->execute([(int) $dishId]);
        return $stmt->fetchAll();
    }

    public function averageRating($dishId)
    {
        $stmt = $this->pdo->prepare('SELECT ROUND(AVG(rating), 1) FROM reviews WHERE menu_item_id = ?');
        $stmt->execute([(int) $dishId]);
        return $stmt->fetchColumn();
    }

    public function addReview($dishId, $rating, $comment)
    {
        $stmt = $this->pdo->prepare('INSERT INTO reviews (menu_item_id, rating, comment) VALUES (?, ?, ?)');
        $stmt->execute([(int) $dishId, (int) $rating, $comment]);
    }

    /** Server-side stock guard used by the cart and the checkout. */
    public function decrementStock($dishId, $qty)
    {
        $stmt = $this->pdo->prepare('UPDATE menu_items
                                     SET quantity_remaining = quantity_remaining - ?
                                     WHERE id = ? AND quantity_remaining >= ?');
        $stmt->execute([(int) $qty, (int) $dishId, (int) $qty]);
        return $stmt->rowCount() === 1;
    }

    public function restock($dishId, $qty)
    {
        $stmt = $this->pdo->prepare('UPDATE menu_items SET quantity_remaining = quantity_remaining + ? WHERE id = ?');
        $stmt->execute([(int) $qty, (int) $dishId]);
    }

    public function setStock($dishId, $qty)
    {
        $stmt = $this->pdo->prepare('UPDATE menu_items SET quantity_remaining = ? WHERE id = ?');
        $stmt->execute([max(0, (int) $qty), (int) $dishId]);
    }

    public function topSelling($limit = 5)
    {
        $sql = 'SELECT mi.name, SUM(oi.quantity) AS sold
                FROM order_items oi
                JOIN menu_items mi ON mi.id = oi.menu_item_id
                JOIN orders o ON o.id = oi.order_id
                WHERE o.status IN ("paid", "completed")
                GROUP BY mi.name
                ORDER BY sold DESC
                LIMIT ' . (int) $limit;
        return db()->query($sql)->fetchAll();
    }
}
