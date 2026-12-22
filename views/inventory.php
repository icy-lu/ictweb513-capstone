<?php $staffActive = 'inventory'; include __DIR__ . '/partials/staff_nav.php'; ?>
<div class="container">
    <h2>Inventory</h2>
    <p class="muted">Change a quantity to 0 and the dish shows SOLD OUT to customers immediately.</p>
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>Dish</th><th>Category</th><th>In stock</th><th>Update</th></tr></thead>
        <tbody>
        <?php foreach ($dishes as $dish): ?>
            <tr>
                <td><?= e($dish['name']) ?></td>
                <td><?= e($dish['category_name']) ?></td>
                <td>
                    <?php if ((int) $dish['quantity_remaining'] <= 0): ?>
                        <span class="sold-out">SOLD OUT</span>
                    <?php else: ?>
                        <?= (int) $dish['quantity_remaining'] ?>
                    <?php endif; ?>
                </td>
                <td>
                    <form method="post" action="<?= e(url('inventory-save')) ?>" class="inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $dish['id'] ?>">
                        <input type="number" name="quantity_remaining" min="0" value="<?= (int) $dish['quantity_remaining'] ?>" style="width:90px;">
                        <button class="btn small" type="submit">Save</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
<?php include __DIR__ . '/partials/staff_footer.php'; ?>
