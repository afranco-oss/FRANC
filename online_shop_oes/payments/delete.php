<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("DELETE FROM payments WHERE payment_id = ?");
    $s->execute([$_POST['id']]);
    echo json_encode(['message' => 'Payments deleted successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>