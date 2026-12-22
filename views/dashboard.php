<?php $staffActive = 'dashboard'; include __DIR__ . '/partials/staff_nav.php'; ?>
<div class="container">
    <h2>Revenue dashboard</h2>
    <p class="muted">All figures are read directly from the database. Revenue counts orders with status paid or completed.</p>

    <div class="stats">
        <div class="stat"><span>Grand total revenue</span><strong><?= money($revenue) ?></strong></div>
    </div>

    <h3>Revenue, last 7 days</h3>
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>Date</th><th>Orders</th><th>Revenue</th></tr></thead>
        <tbody>
        <?php if (!$daily): ?><tr><td colspan="3">No paid orders in the last 7 days.</td></tr><?php endif; ?>
        <?php foreach ($daily as $day): ?>
            <tr><td><?= e($day['day']) ?></td><td><?= (int) $day['orders'] ?></td><td><?= money($day['revenue']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>

    <h3>Top 5 best selling dishes</h3>
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>Dish</th><th>Quantity sold</th></tr></thead>
        <tbody>
        <?php if (!$top): ?><tr><td colspan="2">No sales yet.</td></tr><?php endif; ?>
        <?php foreach ($top as $dish): ?>
            <tr><td><?= e($dish['name']) ?></td><td><?= (int) $dish['sold'] ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>

    <h3>Most recent 10 orders</h3>
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($recent as $order): ?>
            <tr>
                <td>#<?= (int) $order['id'] ?></td>
                <td><?= e($order['customer_name']) ?></td>
                <td><?= money($order['total_price']) ?></td>
                <td><?= e($order['status']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
<?php include __DIR__ . '/partials/staff_footer.php'; ?>
