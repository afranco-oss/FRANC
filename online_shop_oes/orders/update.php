<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("UPDATE orders SET customer_id=?, order_date=?, status=?, total_amount=? WHERE order_id=?");
    $s->execute([$_POST['customer_id'],
        $_POST['order_date'] ?: null,
        $_POST['status'],
        $_POST['total_amount'] !== '' ? $_POST['total_amount'] : null, $_POST['order_id']]);
    echo json_encode(['message' => 'Orders updated successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>