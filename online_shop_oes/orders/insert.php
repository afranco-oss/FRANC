<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("INSERT INTO orders (customer_id, order_date, status, total_amount) VALUES (?, ?, ?, ?)");
    $s->execute([$_POST['customer_id'],
        $_POST['order_date'] ?: null,
        $_POST['status'],
        $_POST['total_amount'] !== '' ? $_POST['total_amount'] : null]);
    echo json_encode(['message' => 'Orders added successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>