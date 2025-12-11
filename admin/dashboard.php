<?php
require_once 'layout.php';

$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders   = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalUsers    = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();

admin_header('Dashboard');
?>
<h2 class="mb-4">Dashboard</h2>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card admin-card p-3">
            <h5>Total Products</h5>
            <h2><?= $totalProducts ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card admin-card p-3">
            <h5>Total Orders</h5>
            <h2><?= $totalOrders ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card admin-card p-3">
            <h5>Registered Users</h5>
            <h2><?= $totalUsers ?></h2>
        </div>
    </div>
</div>
<?php admin_footer(); ?>
