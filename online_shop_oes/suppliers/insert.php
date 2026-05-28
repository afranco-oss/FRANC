<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("INSERT INTO suppliers (supplier_name, contact_person, phone, email, city, country) VALUES (?, ?, ?, ?, ?, ?)");
    $s->execute([$_POST['supplier_name'],
        $_POST['contact_person'],
        $_POST['phone'],
        $_POST['email'],
        $_POST['city'],
        $_POST['country']]);
    echo json_encode(['message' => 'Suppliers added successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>