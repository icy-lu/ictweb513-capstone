<?php include __DIR__ . '/partials/header.php'; ?>
<div class="container">
    <div class="split">
        <div>
            <img class="detail-image" src="uploads/<?= e($dish['image']) ?>" alt="<?= e($dish['name']) ?>">
        </div>
        <div>
            <p class="eyebrow"><?= e($dish['category_name']) ?></p>
            <h2><?= e($dish['name']) ?></h2>
            <div class="price"><?= money($dish['price']) ?></div>
            <p><?= e($dish['description']) ?></p>
            <p>Average rating: <strong><?= number_format((float) $rating, 1) ?> / 5</strong> from <?= count($reviews) ?> review(s)</p>
            <p class="muted">In stock: <?= (int) $dish['quantity_remaining'] ?></p>
            <?php if ((int) $dish['quantity_remaining'] <= 0): ?>
                <span class="sold-out">SOLD OUT</span>
            <?php else: ?>
                <form method="post" action="index.php" class="inline-form">
                    <input type="hidden" name="page" value="cart-add">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $dish['id'] ?>">
                    <label for="qty">Quantity</label>
                    <input id="qty" type="number" name="qty" value="1" min="1" max="<?= (int) $dish['quantity_remaining'] ?>">
                    <button class="btn" type="submit">Add to cart</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <hr>
    <h3>Customer reviews</h3>
    <?php if (!$reviews): ?>
        <p class="muted">No reviews yet. Be the first to review this dish.</p>
    <?php else: ?>
        <?php foreach ($reviews as $review): ?>
            <div class="review">
                <p><strong><?= (int) $review['rating'] ?> / 5</strong> <span class="muted"><?= e($review['created_at']) ?></span></p>
                <p><?= e($review['comment']) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <h3>Leave a review</h3>
    <form method="post" action="<?= e(url('review')) ?>" class="panel-form">
        <?= csrf_field() ?>
        <input type="hidden" name="dish_id" value="<?= (int) $dish['id'] ?>">
        <div class="form-group">
            <label for="rating">Rating</label>
            <select id="rating" name="rating" required>
                <option value="5">5 - Excellent</option>
                <option value="4">4 - Good</option>
                <option value="3">3 - Average</option>
                <option value="2">2 - Poor</option>
                <option value="1">1 - Very poor</option>
            </select>
        </div>
        <div class="form-group">
            <label for="comment">Comment</label>
            <textarea id="comment" name="comment" rows="4" required minlength="3"></textarea>
        </div>
        <button class="btn" type="submit">Submit review</button>
    </form>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
