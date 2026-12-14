<?php include __DIR__ . '/partials/header.php'; ?>
<div class="container">
    <h2 class="section-title">Your cart</h2>
    <?php if ($message !== ''): ?>
        <p class="flash"><?= e($message) ?></p>
    <?php endif; ?>

    <?php if (!$cart['lines']): ?>
        <p>Your cart is empty.</p>
        <p><a class="btn" href="<?= e(url('menu-array')) ?>">Browse the menu</a></p>
    <?php else: ?>
        <form method="post" action="<?= e(url('cart-update')) ?>">
            <table class="table">
                <thead>
                <tr><th>Dish</th><th>Price</th><th>Quantity</th><th>Line total</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($cart['lines'] as $line): ?>
                    <tr>
                        <td><?= e($line['dish']['name']) ?></td>
                        <td><?= money($line['dish']['price']) ?></td>
                        <td>
                            <input type="number" name="qty[<?= (int) $line['dish']['id'] ?>]"
                                   value="<?= (int) $line['qty'] ?>" min="0" max="<?= (int) $line['dish']['quantity_remaining'] ?>">
                        </td>
                        <td><?= money($line['line_total']) ?></td>
                        <td><a class="link-danger" href="<?= e(url('cart-remove', ['id' => $line['dish']['id']])) ?>">Remove</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <div class="form-actions">
                <button class="btn ghost" type="submit">Update quantities</button>
                <a class="btn" href="<?= e(url('checkout')) ?>">Continue to checkout</a>
            </div>
        </form>
        <div class="summary">
            <p><strong>Total: <?= money($cart['total']) ?></strong></p>
        </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
