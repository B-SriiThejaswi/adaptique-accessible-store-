<?php
require_once 'config/db.php';

$id = (int)($_GET['id'] ?? 0);

if (!empty($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
}

header('Location: cart.php');
exit;
