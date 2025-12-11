<?php
require_once 'config/db.php';
include 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h2 class="mb-3">Products</h2>

<div class="row g-3">
    <?php foreach ($products as $p): ?>
        <div class="col-md-4">
            <div class="card h-100">
                <?php if ($p['image']): ?>
                    <img src="assets/images/<?= htmlspecialchars($p['image']) ?>"
                         class="card-img-top" style="height:200px;object-fit:cover;">
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
                    <p class="card-text small flex-grow-1">
                        <?= nl2br(htmlspecialchars($p['description'])) ?>
                    </p>
                    <p class="fw-bold">₹<?= number_format($p['price'], 2) ?></p>
                    <div class="d-flex gap-2">
                        <form method="post" action="add_to_cart.php" class="flex-grow-1">
                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                            <button type="submit" class="btn btn-success w-100">Add to cart</button>
                        </form>
                        <a href="product_details.php?id=<?= $p['id'] ?>"
                           class="btn btn-outline-primary">View</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>
