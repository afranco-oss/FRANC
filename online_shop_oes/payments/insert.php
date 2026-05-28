<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("INSERT INTO payments (order_id, payment_date, payment_method, amount) VALUES (?, ?, ?, ?)");
    $s->execute([$_POST['order_id'],
        $_POST['payment_date'] ?: null,
        $_POST['payment_method'],
        $_POST['amount'] !== '' ? $_POST['amount'] : null]);
    echo json_encode(['message' => 'Payments added successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>