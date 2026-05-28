<?php
require_once '../includes/init.php';
if (isset($_GET['id'])) {
    $s = $pdo->prepare("SELECT * FROM inventory WHERE inventory_id = ?");
    $s->execute([$_GET['id']]);
    echo json_encode($s->fetchAll());
} else {
    $s = $pdo->query("SELECT i.*, p.product_name FROM inventory i JOIN products p ON i.product_id=p.product_id ORDER BY i.inventory_id DESC");
    echo json_encode(['data' => $s->fetchAll()]);
}
?>