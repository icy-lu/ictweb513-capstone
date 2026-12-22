<?php $staffActive = 'orders'; include __DIR__ . '/partials/staff_nav.php'; ?>
<div class="container">
    <?php if (!$order): ?>
        <h2>Order not found</h2>
        <p><a href="<?= e(url('orders')) ?>">Back to all orders</a></p>
    <?php else: ?>
        <?php $labels = OrderModel::lifecycle(); ?>
        <h2>Order #<?= (int) $order['id'] ?></h2>
        <p>
            Customer: <strong><?= e($order['customer_name']) ?></strong> ·
            Phone: <?= e($order['customer_phone']) ?> ·
            Type: <?= e($order['order_type']) ?><br>
            <?php if (!empty($order['address'])): ?>Address: <?= e($order['address']) ?><br><?php endif; ?>
            Placed: <?= e($order['created_at']) ?> · Payment: <?= e($order['payment_method']) ?>
        </p>
        <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Dish</th><th>Quantity</th><th>Unit price</th><th>Line total</th></tr></thead>
            <tbody>
            <?php $grand = 0; ?>
            <?php foreach ($items as $item): ?>
                <?php $grand += $item['price'] * $item['quantity']; ?>
                <tr>
                    <td><?= e($item['name']) ?></td>
                    <td><?= (int) $item['quantity'] ?></td>
                    <td><?= money($item['price']) ?></td>
                    <td><?= money($item['price'] * $item['quantity']) ?></td>
                </tr>
            <?php endforeach; ?>
            <tr><td colspan="3"><strong>Grand total</strong></td><td><strong><?= money($grand) ?></strong></td></tr>
            </tbody>
        </table>
        </div>

        <h3>Lifecycle</h3>
        <ol class="timeline wide">
            <?php foreach (['new', 'confirmed', 'preparing', 'ready', 'picked_up', 'paid', 'completed'] as $step): ?>
                <li class="<?= $order['status'] === $step ? 'current' : '' ?>"><?= e($labels[$step]) ?></li>
            <?php endforeach; ?>
        </ol>
        <p>Current status: <strong><?= e($labels[$order['status']] ?? $order['status']) ?></strong></p>

        <?php if (in_array($order['status'], ['new', 'confirmed', 'preparing'], true)): ?>
            <form method="post" action="<?= e(url('cancel')) ?>" class="panel-form">
                <?= csrf_field() ?>
                <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                <button class="btn danger" type="submit">Cancel order and restore stock</button>
            </form>
        <?php else: ?>
            <p class="muted">This order can no longer be cancelled.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/partials/staff_footer.php'; ?>
