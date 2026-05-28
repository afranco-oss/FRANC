<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("UPDATE inventory SET product_id=?, stock_quantity=?, min_stock_level=? WHERE inventory_id=?");
    $s->execute([$_POST['product_id'],
        $_POST['stock_quantity'] !== '' ? $_POST['stock_quantity'] : null,
        $_POST['min_stock_level'] !== '' ? $_POST['min_stock_level'] : null, $_POST['inventory_id']]);
    echo json_encode(['message' => 'Inventory updated successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>