<?php include __DIR__ . '/partials/header.php'; ?>
<div class="container">
    <h2 class="section-title">Find my orders</h2>
    <form method="get" action="index.php" class="inline-form">
        <input type="hidden" name="page" value="lookup">
        <label for="phone">Phone number used at checkout</label>
        <input id="phone" type="tel" name="phone" value="<?= e($phone) ?>" required>
        <button class="btn" type="submit">Search</button>
    </form>

    <?php if ($phone !== ''): ?>
        <?php if (!$orders): ?>
            <p class="flash">No orders found for <?= e($phone) ?>.</p>
        <?php else: ?>
            <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Order</th><th>Placed</th><th>Type</th><th>Total</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?= (int) $order['id'] ?></td>
                        <td><?= e($order['created_at']) ?></td>
                        <td><?= e($order['order_type']) ?></td>
                        <td><?= money($order['total_price']) ?></td>
                        <td><?= e($order['status']) ?></td>
                        <td>
                            <a href="<?= e(url('status', ['id' => $order['id']])) ?>">Status</a>
                            <form method="post" action="<?= e(url('reorder')) ?>" class="inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                                <button class="btn small" type="submit">Reorder</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
            <p class="muted">Reorder copies every line item back into your cart at today's prices, then opens the checkout.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
