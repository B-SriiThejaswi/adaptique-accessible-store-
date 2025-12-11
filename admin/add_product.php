<?php
require_once 'layout.php';

$name = $price = $desc = '';
$stock = 10;
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $price = (float) $_POST['price'];
    $stock = (int) $_POST['stock'];
    $desc  = trim($_POST['description']);

    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        $target = __DIR__ . '/../assets/images/' . $imageName;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $stmt = $pdo->prepare("INSERT INTO products (name, price, image, description, stock) VALUES (?,?,?,?,?)");
    $stmt->execute([$name, $price, $imageName, $desc, $stock]);
    $msg = 'Product added successfully';
}

admin_header('Add Product');
?>
<h2 class="mb-3">Add Product</h2>

<?php if ($msg): ?>
    <div class="alert alert-success py-2"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="card admin-card p-3">
    <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($name) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Price (₹)</label>
        <input type="number" name="price" step="0.01" min="0" class="form-control" required value="<?= htmlspecialchars($price) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Stock</label>
        <input type="number" name="stock" min="0" class="form-control" required value="<?= htmlspecialchars($stock) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" rows="4" class="form-control"></textarea>
    </div>

    <!-- ADD THIS BLOCK -->
    <div class="mb-3">
        <label class="form-label">Product Image</label>
        <input type="file" name="image" class="form-control">
        <div class="form-text">Image will be saved in assets/images/.</div>
    </div>
    <!-- END NEW BLOCK -->

    <button type="submit" class="btn btn-primary">Save Product</button>
</form>
