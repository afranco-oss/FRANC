<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("UPDATE products SET product_name=?, category_id=?, supplier_id=?, price=?, description=? WHERE product_id=?");
    $s->execute([$_POST['product_name'],
        $_POST['category_id'],
        $_POST['supplier_id'],
        $_POST['price'] !== '' ? $_POST['price'] : null,
        $_POST['description'], $_POST['product_id']]);
    echo json_encode(['message' => 'Products updated successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>