<?php
/** Session based cart: $_SESSION['cart'] = [menu_item_id => quantity]. */
class CartModel
{
    public function __construct()
    {
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function add($dishId, $qty = 1)
    {
        $dishId = (int) $dishId;
        $qty = max(1, (int) $qty);
        $dish = (new MenuModel())->dish($dishId);
        if (!$dish) {
            return 'That dish no longer exists.';
        }
        $current = $this->quantity($dishId);
        if ($current + $qty > (int) $dish['quantity_remaining'] || (int) $dish['quantity_remaining'] <= 0) {
            return e($dish['name']) . ' cannot be added: only ' . (int) $dish['quantity_remaining'] . ' left.';
        }
        $_SESSION['cart'][$dishId] = $current + $qty;
        return '';
    }

    public function quantity($dishId)
    {
        return isset($_SESSION['cart'][$dishId]) ? (int) $_SESSION['cart'][$dishId] : 0;
    }

    public function setQuantity($dishId, $qty)
    {
        $dishId = (int) $dishId;
        $qty = (int) $qty;
        if ($qty <= 0) {
            unset($_SESSION['cart'][$dishId]);
            return '';
        }
        $dish = (new MenuModel())->dish($dishId);
        if (!$dish) {
            unset($_SESSION['cart'][$dishId]);
            return '';
        }
        if ($qty > (int) $dish['quantity_remaining']) {
            $qty = (int) $dish['quantity_remaining'];
        }
        if ($qty <= 0) {
            unset($_SESSION['cart'][$dishId]);
        } else {
            $_SESSION['cart'][$dishId] = $qty;
        }
        return '';
    }

    public function remove($dishId)
    {
        unset($_SESSION['cart'][(int) $dishId]);
    }

    public function clear()
    {
        $_SESSION['cart'] = [];
    }

    public function isEmpty()
    {
        return empty($_SESSION['cart']);
    }

    /** Join the session quantities with live database rows and current prices. */
    public function items()
    {
        $menu = new MenuModel();
        $lines = [];
        $total = 0.0;
        foreach ($_SESSION['cart'] as $dishId => $qty) {
            $dish = $menu->dish($dishId);
            if (!$dish) {
                continue;
            }
            $lineTotal = (float) $dish['price'] * (int) $qty;
            $total += $lineTotal;
            $lines[] = [
                'dish' => $dish,
                'qty' => (int) $qty,
                'line_total' => $lineTotal,
            ];
        }
        return ['lines' => $lines, 'total' => $total];
    }
}
