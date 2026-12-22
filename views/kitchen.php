<?php $staffActive = 'kitchen'; include __DIR__ . '/partials/staff_nav.php'; ?>
<div class="container">
    <h2>Kitchen queue</h2>
    <?php if ($message !== ''): ?><p class="flash"><?= e($message) ?></p><?php endif; ?>
    <p class="muted">Oldest order first. Any order still new after 10 minutes is flagged LATE. Each button moves the order exactly one step.</p>
    <?php if (!$queue): ?>
        <p>No orders waiting.</p>
    <?php else: ?>
        <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Order</th><th>Customer</th><th>Dishes</th><th>Total</th><th>Waiting</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($queue as $order): ?>
                <?php
                $placed = strtotime($order['created_at']);
                $minutes = max(0, (int) round((time() - $placed) / 60));
                $isLate = $order['status'] === 'new' && $minutes >= 10;
                $flow = OrderModel::flow();
                $next = $flow[$order['status']] ?? null;
                ?>
                <tr>
                    <td>#<?= (int) $order['id'] ?></td>
                    <td><?= e($order['customer_name'] !== '' ? $order['customer_name'] : 'Guest') ?></td>
                    <td><?= e($order['dishes']) ?></td>
                    <td><?= money($order['total_price']) ?></td>
                    <td><?= $minutes ?> min ago</td>
                    <td>
                        <?= e($order['status']) ?>
                        <?php if ($isLate): ?><span class="late">LATE</span><?php endif; ?>
                    </td>
                    <td>
                        <?php if ($next): ?>
                            <form method="post" action="<?= e(url('advance')) ?>" class="inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                                <button class="btn small" type="submit">Mark <?= e($next) ?></button>
                            </form>
                        <?php else: ?>
                            <span class="muted">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/partials/staff_footer.php'; ?>
