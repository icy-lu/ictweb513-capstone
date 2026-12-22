<?php include __DIR__ . '/partials/header.php'; ?>
<div class="container">
    <h2 class="section-title">Checkout</h2>
    <?php if ($error !== ''): ?><p class="flash error"><?= e($error) ?></p><?php endif; ?>

    <div class="split">
        <div>
            <form method="post" action="<?= e(url('order-submit')) ?>" class="panel-form">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="customer_name">Full name</label>
                    <input id="customer_name" type="text" name="customer_name" required minlength="2">
                </div>
                <div class="form-group">
                    <label for="customer_phone">Phone</label>
                    <input id="customer_phone" type="tel" name="customer_phone" required pattern="[0-9+\- ]{8,15}">
                </div>
                <div class="form-group">
                    <label for="customer_email">Email (optional)</label>
                    <input id="customer_email" type="email" name="customer_email">
                </div>
                <div class="form-group">
                    <label for="order_type">Order type</label>
                    <select id="order_type" name="order_type" required onchange="document.getElementById('address-row').style.display = this.value === 'delivery' ? 'block' : 'none';">
                        <option value="pickup">Pick-up</option>
                        <option value="delivery">Delivery</option>
                    </select>
                </div>
                <div class="form-group" id="address-row" style="display:none;">
                    <label for="address">Delivery address</label>
                    <input id="address" type="text" name="address">
                </div>
                <div class="form-group">
                    <label for="notes">Notes for the kitchen</label>
                    <textarea id="notes" name="notes" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="payment_method">Payment method</label>
                    <select id="payment_method" name="payment_method">
                        <option>Card</option>
                        <option>PayPal</option>
                        <option>Cash on pick-up</option>
                    </select>
                </div>
                <button class="btn" type="submit">Place order</button>
            </form>
        </div>
        <div>
            <h3>Order summary</h3>
            <div class="table-wrap">
            <table class="table">
                <tbody>
                <?php foreach ($cart['lines'] as $line): ?>
                    <tr>
                        <td><?= e($line['dish']['name']) ?> × <?= (int) $line['qty'] ?></td>
                        <td><?= money($line['line_total']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr><td><strong>Total</strong></td><td><strong><?= money($cart['total']) ?></strong></td></tr>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
