<?php
require_once 'config/db.php';
include 'includes/header.php';

$cart  = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>
<h2 class="mb-3">Shopping Cart</h2>

<?php if (!$cart): ?>
    <div class="alert alert-info">Your cart is empty.</div>
<?php else: ?>
    <table class="table">
        <thead>
        <tr>
            <th>Product</th>
            <th>Price (₹)</th>
            <th>Qty</th>
            <th>Subtotal (₹)</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($cart as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= number_format($item['price'], 2) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                <td>
                    <a href="remove_from_cart.php?id=<?= $item['id'] ?>"
                       class="btn btn-sm btn-danger">Remove</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h4>Total: ₹<?= number_format($total, 2) ?></h4>
    <a href="checkout.php" class="btn btn-primary mt-2">Proceed to checkout</a>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
