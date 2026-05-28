<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("UPDATE customers SET first_name=?, last_name=?, email=?, phone=?, address=?, city=?, country=? WHERE customer_id=?");
    $s->execute([$_POST['first_name'],
        $_POST['last_name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['address'],
        $_POST['city'],
        $_POST['country'], $_POST['customer_id']]);
    echo json_encode(['message' => 'Customers updated successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>