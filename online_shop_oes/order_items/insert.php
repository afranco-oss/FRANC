<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)");
    $s->execute([$_POST['order_id'],
        $_POST['product_id'],
        $_POST['quantity'] !== '' ? $_POST['quantity'] : null,
        $_POST['unit_price'] !== '' ? $_POST['unit_price'] : null,
        $_POST['subtotal'] !== '' ? $_POST['subtotal'] : null]);
    echo json_encode(['message' => 'Order Items added successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>