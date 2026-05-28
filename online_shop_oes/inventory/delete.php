<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("DELETE FROM inventory WHERE inventory_id = ?");
    $s->execute([$_POST['id']]);
    echo json_encode(['message' => 'Inventory deleted successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>