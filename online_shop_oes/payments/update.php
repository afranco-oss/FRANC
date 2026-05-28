<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("UPDATE payments SET order_id=?, payment_date=?, payment_method=?, amount=? WHERE payment_id=?");
    $s->execute([$_POST['order_id'],
        $_POST['payment_date'] ?: null,
        $_POST['payment_method'],
        $_POST['amount'] !== '' ? $_POST['amount'] : null, $_POST['payment_id']]);
    echo json_encode(['message' => 'Payments updated successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>