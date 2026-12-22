<?php include __DIR__ . '/partials/header.php'; ?>
<div class="container">
    <h2 class="section-title">Thank you, <?= e($order['customer_name']) ?></h2>
    <p>Your order <strong>#<?= (int) $order['id'] ?></strong> has been received by the kitchen.</p>
    <p>Order type: <strong><?= e($order['order_type']) ?></strong> · Total: <strong><?= money($order['total_price']) ?></strong></p>
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>Dish</th><th>Quantity</th><th>Price</th></tr></thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= e($item['name']) ?></td>
                <td><?= (int) $item['quantity'] ?></td>
                <td><?= money($item['price'] * $item['quantity']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <p>
        <a class="btn" href="<?= e(url('status', ['id' => $order['id']])) ?>">Track this order</a>
        <a class="btn ghost" href="<?= e(url('menu-array')) ?>">Order something else</a>
    </p>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
