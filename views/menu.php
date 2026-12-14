<?php include __DIR__ . '/partials/header.php'; ?>
<div class="container">
    <h2 class="section-title">Our menu</h2>
    <p class="muted">Source: SQLite table <code>menu_items</code>, read with a PDO prepared statement. You are signed in as <?= e($_SESSION['customer']['name']) ?>.</p>
    <div class="grid">
        <?php foreach ($dishes as $dish): ?>
            <div class="card">
                <img src="uploads/<?= e($dish['image']) ?>" alt="<?= e($dish['name']) ?>">
                <div class="card-body">
                    <p class="eyebrow"><?= e($dish['category_name']) ?> · rating <?= number_format((float) $dish['rating'], 1) ?>/5</p>
                    <h3><?= e($dish['name']) ?></h3>
                    <div class="price"><?= money($dish['price']) ?></div>
                    <p><?= e($dish['description']) ?></p>
                    <p class="muted">In stock: <?= (int) $dish['quantity_remaining'] ?></p>
                    <?php if ((int) $dish['quantity_remaining'] <= 0): ?>
                        <span class="sold-out">SOLD OUT</span>
                        <button class="btn small" type="button" disabled>Add to cart</button>
                    <?php else: ?>
                        <a class="btn small" href="<?= e(url('item', ['id' => $dish['id']])) ?>">View &amp; order</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
