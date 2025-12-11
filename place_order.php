<?php
require_once 'config/db.php';
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    header('Location: products.php');
    exit;
}

$measure = trim($_POST['measurements'] ?? '');
$notes   = trim($_POST['special_instructions'] ?? '');

$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO orders (user_id,total,measurements,special_instructions)
                           VALUES (?,?,?,?)");
    $stmt->execute([$_SESSION['user_id'], $total, $measure, $notes]);
    $orderId = $pdo->lastInsertId();

    $itemStmt = $pdo->prepare(
        "INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)"
    );
    foreach ($cart as $item) {
        $itemStmt->execute([
            $orderId,
            $item['id'],
            $item['quantity'],
            $item['price']
        ]);
    }

    $pdo->commit();
    unset($_SESSION['cart']);

    header('Location: my_orders.php');
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    die('Order error: ' . $e->getMessage());
}
