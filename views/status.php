<?php include __DIR__ . '/partials/header.php'; ?>
<div class="container">
    <h2 class="section-title">Order status</h2>

    <form method="get" action="index.php" class="inline-form">
        <input type="hidden" name="page" value="status">
        <label for="order-id">Order number</label>
        <input id="order-id" type="number" name="id" min="1" value="<?= (int) query_param('id', 0) ?>" required>
        <button class="btn" type="submit">Check status</button>
    </form>

    <?php if ((int) query_param('id', 0) > 0 && !$order): ?>
        <p class="flash error">No order with that number.</p>
    <?php endif; ?>

    <?php if ($order): ?>
        <?php $labels = OrderModel::lifecycle(); ?>
        <div class="panel">
            <h3>Order #<?= (int) $order['id'] ?></h3>
            <p>Status: <strong><?= e($labels[$order['status']] ?? $order['status']) ?></strong> ·
               Type: <strong><?= e($order['order_type']) ?></strong> ·
               Total: <strong><?= money($order['total_price']) ?></strong></p>
            <p>Placed: <?= e($order['created_at']) ?></p>
            <?php if (!empty($order['notes'])): ?><p>Message for the kitchen: <?= e($order['notes']) ?></p><?php endif; ?>
            <ol class="timeline">
                <?php foreach (['new', 'confirmed', 'preparing', 'ready', 'picked_up', 'paid', 'completed'] as $step): ?>
                    <li class="<?= $order['status'] === $step ? 'current' : '' ?>"><?= e($labels[$step]) ?></li>
                <?php endforeach; ?>
            </ol>
        </div>
        <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Dish</th><th>Quantity</th><th>Price</th></tr></thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr><td><?= e($item['name']) ?></td><td><?= (int) $item['quantity'] ?></td><td><?= money($item['price'] * $item['quantity']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
