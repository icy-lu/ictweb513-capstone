<?php include __DIR__ . '/partials/header.php'; ?>
<div class="container">
    <h2 class="section-title">Payment</h2>
    <p class="muted">This is a simulated payment step for the assignment. No card details are stored or transmitted; only the last four digits are kept for the order record.</p>
    <?php if (!empty($error)): ?><p class="flash error"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="<?= e(url('payment-confirm')) ?>" class="panel-form">
        <?= csrf_field() ?>
        <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
        <div class="form-group">
            <label for="card_number">Card number</label>
            <input id="card_number" type="text" name="card_number" inputmode="numeric" value="4242 4242 4242 4242" required>
        </div>
        <div class="form-group">
            <label for="card_name">Name on card</label>
            <input id="card_name" type="text" name="card_name" value="<?= e($order['customer_name']) ?>" required>
        </div>
        <div class="form-group">
            <label for="expiry">Expiry (MM/YY)</label>
            <input id="expiry" type="text" name="expiry" value="12/28" required>
        </div>
        <p><strong>Amount to pay: <?= money($total) ?></strong></p>
        <button class="btn" type="submit">Pay <?= money($total) ?></button>
    </form>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
