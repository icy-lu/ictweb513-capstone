<?php $staffActive = 'orders'; include __DIR__ . '/partials/staff_nav.php'; ?>
<div class="container">
    <h2>All orders</h2>
    <?php if ($message !== ''): ?><p class="flash"><?= e($message) ?></p><?php endif; ?>
    <table class="table">
        <thead><tr><th>Order</th><th>Customer</th><th>Placed</th><th>Type</th><th>Total</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td>#<?= (int) $order['id'] ?></td>
                <td><?= e($order['customer_name']) ?><br><span class="muted"><?= e($order['customer_phone']) ?></span></td>
                <td><?= e($order['created_at']) ?></td>
                <td><?= e($order['order_type']) ?></td>
                <td><?= money($order['total_price']) ?></td>
                <td><?= e($order['status']) ?></td>
                <td>
                    <a href="<?= e(url('order-detail', ['id' => $order['id']])) ?>">Details</a>
                    <?php if (in_array($order['status'], ['new', 'confirmed', 'preparing'], true)): ?>
                        <form method="post" action="<?= e(url('cancel')) ?>" class="inline"
                              onsubmit="return confirm('Cancel this order and restore its stock?');">
                            <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                            <button class="btn small danger" type="submit">Cancel</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/partials/staff_footer.php'; ?>
