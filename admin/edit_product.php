<?php
require_once 'layout.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die('Product not found.');
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $price = (float) $_POST['price'];
    $stock = (int) $_POST['stock'];
    $desc  = trim($_POST['description']);

    $imageName = $product['image'];

    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        $target    = __DIR__ . '/../assets/images/' . $imageName;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $stmt = $pdo->prepare(
        "UPDATE products SET name = ?, price = ?, stock = ?, description = ?, image = ? WHERE id = ?"
    );
    $stmt->execute([$name, $price, $stock, $desc, $imageName, $id]);

    $msg = 'Product updated successfully';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}

admin_header('Edit Product');
?>
<h2 class="mb-3">Edit Product</h2>

<?php if ($msg): ?>
    <div class="alert alert-success py-2"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="card admin-card p-3">
    <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" name="name" class="form-control"
               value="<?= htmlspecialchars($product['name']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Price (₹)</label>
        <input type="number" step="0.01" min="0" name="price" class="form-control"
               value="<?= htmlspecialchars($product['price']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Stock</label>
        <input type="number" min="0" name="stock" class="form-control"
               value="<?= htmlspecialchars($product['stock']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" rows="4" class="form-control"><?= htmlspecialchars($product['description']) ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Image</label><br>
        <?php if ($product['image']): ?>
            <img src="../assets/images/<?= htmlspecialchars($product['image']) ?>" alt="" style="height:60px;">
        <?php endif; ?>
        <input type="file" name="image" class="form-control mt-2">
    </div>

    <button type="submit" class="btn btn-primary">Update Product</button>
    <a href="view_products.php" class="btn btn-secondary ms-2">Back</a>
</form>
<?php admin_footer(); ?>
