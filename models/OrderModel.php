<?php
class OrderModel
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = db();
    }

    /** Status flow: one step at a time, no jumps. */
    public static function flow()
    {
        return [
            'new'        => 'confirmed',
            'confirmed'  => 'preparing',
            'preparing'  => 'ready',
            'ready'      => 'picked_up',
            'picked_up'  => 'paid',
            'paid'       => 'completed',
        ];
    }

    public static function lifecycle()
    {
        return ['new' => 'received', 'confirmed' => 'confirmed', 'preparing' => 'preparing', 'ready' => 'ready',
                'picked_up' => 'picked up', 'paid' => 'paid', 'completed' => 'completed',
                'cancelled' => 'cancelled', 'refunded' => 'refunded'];
    }

    public function create(array $customer, array $lines, $total)
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare('INSERT INTO orders
                (customer_name, customer_phone, customer_email, order_type, address, notes, total_price, payment_method, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, "new")');
            $stmt->execute([
                $customer['name'], $customer['phone'], $customer['email'], $customer['order_type'],
                $customer['address'], $customer['notes'], $total, $customer['payment_method'],
            ]);
            $orderId = (int) $this->pdo->lastInsertId();

            $menu = new MenuModel();
            $lineStmt = $this->pdo->prepare('INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)');
            foreach ($lines as $line) {
                if (!$menu->decrementStock($line['dish']['id'], $line['qty'])) {
                    $this->pdo->rollBack();
                    return ['ok' => false, 'error' => 'Sorry, ' . $line['dish']['name'] . ' sold out while you were ordering.'];
                }
                $lineStmt->execute([$orderId, $line['dish']['id'], $line['qty'], $line['dish']['price']]);
            }
            $this->pdo->commit();
            return ['ok' => true, 'order_id' => $orderId];
        } catch (Throwable $ex) {
            $this->pdo->rollBack();
            return ['ok' => false, 'error' => 'The order could not be saved. Please try again.'];
        }
    }

    public function get($id)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM orders WHERE id = ?');
        $stmt->execute([(int) $id]);
        return $stmt->fetch();
    }

    public function items($orderId)
    {
        $stmt = $this->pdo->prepare('SELECT oi.*, mi.name, mi.image
                                     FROM order_items oi
                                     JOIN menu_items mi ON mi.id = oi.menu_item_id
                                     WHERE oi.order_id = ?');
        $stmt->execute([(int) $orderId]);
        return $stmt->fetchAll();
    }

    public function all()
    {
        return $this->pdo->query('SELECT * FROM orders ORDER BY created_at DESC, id DESC')->fetchAll();
    }

    public function recent($limit = 10)
    {
        return $this->pdo->query('SELECT * FROM orders ORDER BY created_at DESC, id DESC LIMIT ' . (int) $limit)->fetchAll();
    }

    public function findByIds(array $ids)
    {
        if (!$ids) {
            return [];
        }
        $in = implode(',', array_map('intval', $ids));
        return $this->pdo->query('SELECT * FROM orders WHERE id IN (' . $in . ') ORDER BY created_at DESC')->fetchAll();
    }

    public function findByPhone($phone)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM orders WHERE customer_phone = ? ORDER BY created_at DESC, id DESC');
        $stmt->execute([$phone]);
        return $stmt->fetchAll();
    }

    /** Kitchen queue: not cancelled, not completed, oldest first. */
    public function queue()
    {
        $sql = 'SELECT o.*,
                       (SELECT GROUP_CONCAT(mi.name || " x" || oi.quantity, ", ")
                          FROM order_items oi JOIN menu_items mi ON mi.id = oi.menu_item_id
                         WHERE oi.order_id = o.id) AS dishes
                FROM orders o
                WHERE o.status IN ("new", "confirmed", "preparing", "ready")
                ORDER BY o.created_at ASC, o.id ASC';
        return $this->pdo->query($sql)->fetchAll();
    }

    /** Advance exactly one step. Returns [ok, message]. */
    public function advance($id)
    {
        $order = $this->get($id);
        if (!$order) {
            return [false, 'Order not found.'];
        }
        $flow = self::flow();
        if (!isset($flow[$order['status']])) {
            return [false, 'Order ' . (int) $id . ' is ' . $order['status'] . ' and cannot move forward.'];
        }
        $next = $flow[$order['status']];
        $stmt = $this->pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->execute([$next, (int) $id]);
        return [true, 'Order ' . (int) $id . ' moved from ' . $order['status'] . ' to ' . $next . '.'];
    }

    /** Cancel only new, confirmed or preparing, and restore stock. */
    public function cancel($id)
    {
        $order = $this->get($id);
        if (!$order) {
            return [false, 'Order not found.'];
        }
        if (!in_array($order['status'], ['new', 'confirmed', 'preparing'], true)) {
            return [false, 'Orders that are ' . $order['status'] . ' cannot be cancelled.'];
        }
        $menu = new MenuModel();
        $this->pdo->beginTransaction();
        foreach ($this->items($id) as $line) {
            $menu->restock($line['menu_item_id'], $line['quantity']);
        }
        $stmt = $this->pdo->prepare('UPDATE orders SET status = "cancelled" WHERE id = ?');
        $stmt->execute([(int) $id]);
        $this->pdo->commit();
        return [true, 'Order ' . (int) $id . ' cancelled and stock restored.'];
    }

    public function servedRevenue()
    {
        return (float) $this->pdo->query('SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE status IN ("paid", "completed")')->fetchColumn();
    }

    public function revenueLastSevenDays()
    {
        $sql = 'SELECT DATE(created_at) AS day, ROUND(SUM(total_price), 2) AS revenue, COUNT(*) AS orders
                FROM orders
                WHERE status IN ("paid", "completed") AND DATE(created_at) >= DATE("now", "-6 day")
                GROUP BY day ORDER BY day';
        return $this->pdo->query($sql)->fetchAll();
    }
}
