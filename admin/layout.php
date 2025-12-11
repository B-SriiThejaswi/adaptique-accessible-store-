<?php
require_once '../config/db.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

function admin_header($title = 'Admin') {
    $name = htmlspecialchars($_SESSION['admin_name']);
    echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{$title} - Adaptique Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin_assets/admin.css">
</head>
<body>
<div class="admin-wrapper">
    <div class="admin-navbar">
        <div class="brand">Adaptique Admin</div>
        <div class="nav-right">
            <span>Hi, {$name}</span>
            <a href="logout.php" class="btn btn-sm btn-light">Logout</a>
        </div>
    </div>
    <div class="sidebar">
        <div class="menu-title">Main</div>
        <a href="dashboard.php">Dashboard</a>
        <a href="view_products.php">Products</a>
        <a href="add_product.php">Add Product</a>
        <a href="view_orders.php">Orders</a>
    </div>
    <div class="admin-content">
HTML;
}

function admin_footer() {
    echo <<<HTML
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="admin_assets/admin.js"></script>
</body>
</html>
HTML;
}
?>
