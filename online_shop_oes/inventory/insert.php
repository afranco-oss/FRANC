<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("INSERT INTO inventory (product_id, stock_quantity, min_stock_level) VALUES (?, ?, ?)");
    $s->execute([$_POST['product_id'],
        $_POST['stock_quantity'] !== '' ? $_POST['stock_quantity'] : null,
        $_POST['min_stock_level'] !== '' ? $_POST['min_stock_level'] : null]);
    echo json_encode(['message' => 'Inventory added successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>