<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("INSERT INTO customers (first_name, last_name, email, phone, address, city, country) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $s->execute([$_POST['first_name'],
        $_POST['last_name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['address'],
        $_POST['city'],
        $_POST['country']]);
    echo json_encode(['message' => 'Customers added successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>