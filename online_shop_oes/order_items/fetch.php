<?php
require_once '../includes/init.php';
if (isset($_GET['id'])) {
    $s = $pdo->prepare("SELECT * FROM order_items WHERE order_item_id = ?");
    $s->execute([$_GET['id']]);
    echo json_encode($s->fetchAll());
} else {
    $s = $pdo->query("SELECT oi.*, CONCAT('Order #',oi.order_id) AS order_label, p.product_name FROM order_items oi JOIN products p ON oi.product_id=p.product_id ORDER BY oi.order_item_id DESC");
    echo json_encode(['data' => $s->fetchAll()]);
}
?>