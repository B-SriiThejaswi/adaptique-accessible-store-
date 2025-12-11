<?php
require_once 'config/db.php';
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$cart  = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

include 'includes/header.php';
?>
<h2>Checkout</h2>

<?php if (!$cart): ?>
    <div class="alert alert-info">Your cart is empty.</div>
<?php else: ?>
<form method="post" action="place_order.php" class="card p-3">
    <h5>Order total: ₹<?= number_format($total, 2) ?></h5>

    <div class="mb-3">
        <label class="form-label fw-bold">
            Custom measurements
            <small class="text-muted">(required for disabled‑friendly fit)</small>
        </label>
        <textarea name="measurements" class="form-control" rows="3" required
          placeholder="Example: Wheelchair width 65cm, ramp length 2m, door height 90cm"></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Special instructions (COD, delivery notes)</label>
        <textarea name="special_instructions" class="form-control" rows="2"
          placeholder="Cash on delivery, ground floor only, contact before arrival"></textarea>
    </div>

    <button type="submit" class="btn btn-success">Place order (COD)</button>
</form>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
