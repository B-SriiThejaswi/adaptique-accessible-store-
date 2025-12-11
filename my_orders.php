<?php
require_once 'config/db.php';
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>
<h2>My Orders</h2>

<?php if (!$orders): ?>
    <div class="alert alert-info">No orders yet.</div>
<?php else: ?>
<table class="table table-hover">
    <thead>
    <tr>
        <th>#</th>
        <th>Total (₹)</th>
        <th>Status</th>
        <th>Placed at</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
        <tr>
            <td><?= $o['id'] ?></td>
            <td><?= number_format($o['total'], 2) ?></td>
            <td><?= ucfirst($o['status']) ?></td>
            <td><?= $o['created_at'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
