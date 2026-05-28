<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("DELETE FROM order_items WHERE order_item_id = ?");
    $s->execute([$_POST['id']]);
    echo json_encode(['message' => 'Order Items deleted successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>