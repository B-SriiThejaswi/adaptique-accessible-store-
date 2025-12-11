<?php
require_once 'config/db.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: products.php');
    exit;
}

include 'includes/header.php';
?>
<div class="row">
    <div class="col-md-5">
        <?php if ($product['image']): ?>
            <img src="assets/images/<?= htmlspecialchars($product['image']) ?>"
                 class="img-fluid rounded" alt="">
        <?php endif; ?>
    </div>
    <div class="col-md-7">
        <h2><?= htmlspecialchars($product['name']) ?></h2>
        <h4 class="text-success">₹<?= number_format($product['price'], 2) ?></h4>
        <p class="mt-3"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
        <form method="post" action="add_to_cart.php" class="mt-3">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <button type="submit" class="btn btn-primary btn-lg">Add to cart</button>
        </form>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
