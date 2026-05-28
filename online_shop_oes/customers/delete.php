<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("DELETE FROM customers WHERE customer_id = ?");
    $s->execute([$_POST['id']]);
    echo json_encode(['message' => 'Customers deleted successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>