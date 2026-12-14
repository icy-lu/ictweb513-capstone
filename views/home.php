<?php include __DIR__ . '/partials/header.php'; ?>
<section class="hero">
    <h1><?= e(SITE_NAME) ?></h1>
    <p><?= e(SITE_SLOGAN) ?></p>
    <a href="<?= e(url('menu-array')) ?>" class="btn">View our menu</a>
</section>

<div class="container">
    <h2 class="section-title">Signature dishes</h2>
    <div class="grid">
        <?php foreach ($dishes as $dish): ?>
            <div class="card">
                <img src="uploads/<?= e($dish['image']) ?>" alt="<?= e($dish['name']) ?>">
                <div class="card-body">
                    <p class="eyebrow"><?= e($dish['category_name']) ?></p>
                    <h3><?= e($dish['name']) ?></h3>
                    <div class="price"><?= money($dish['price']) ?></div>
                    <p><?= e($dish['description']) ?></p>
                    <?php if ((int) $dish['quantity_remaining'] <= 0): ?>
                        <span class="sold-out">SOLD OUT</span>
                    <?php else: ?>
                        <a class="btn small" href="<?= e(url('item', ['id' => $dish['id']])) ?>">View &amp; order</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="notice">
        <h3>Order in three steps</h3>
        <p>Browse the menu, add dishes to your cart, then check out as a pick-up or delivery order. You can track the order by number and see when the kitchen marks it ready.</p>
    </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
