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
        <div class="table-wrap">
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
                            <input type="number" form="cart-update" name="qty[<?= (int) $line['dish']['id'] ?>]"
                                   value="<?= (int) $line['qty'] ?>" min="0" max="<?= (int) $line['dish']['quantity_remaining'] ?>">
                        </td>
                        <td><?= money($line['line_total']) ?></td>
                        <td>
                            <form method="post" action="<?= e(url('cart-remove')) ?>" class="inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $line['dish']['id'] ?>">
                                <button class="link-danger" type="submit">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="form-actions">
            <form id="cart-update" method="post" action="<?= e(url('cart-update')) ?>">
                <?= csrf_field() ?>
                <button class="btn ghost" type="submit">Update quantities</button>
            </form>
            <a class="btn" href="<?= e(url('checkout')) ?>">Continue to checkout</a>
        </div>
        <div class="summary">
            <p><strong>Total: <?= money($cart['total']) ?></strong></p>
        </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
