<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("INSERT INTO products (product_name, category_id, supplier_id, price, description) VALUES (?, ?, ?, ?, ?)");
    $s->execute([$_POST['product_name'],
        $_POST['category_id'],
        $_POST['supplier_id'],
        $_POST['price'] !== '' ? $_POST['price'] : null,
        $_POST['description']]);
    echo json_encode(['message' => 'Products added successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>