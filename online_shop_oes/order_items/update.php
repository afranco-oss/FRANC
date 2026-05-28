<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("UPDATE order_items SET order_id=?, product_id=?, quantity=?, unit_price=?, subtotal=? WHERE order_item_id=?");
    $s->execute([$_POST['order_id'],
        $_POST['product_id'],
        $_POST['quantity'] !== '' ? $_POST['quantity'] : null,
        $_POST['unit_price'] !== '' ? $_POST['unit_price'] : null,
        $_POST['subtotal'] !== '' ? $_POST['subtotal'] : null, $_POST['order_item_id']]);
    echo json_encode(['message' => 'Order Items updated successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>