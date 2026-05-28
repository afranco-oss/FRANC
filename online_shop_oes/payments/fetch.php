<?php
require_once '../includes/init.php';
if (isset($_GET['id'])) {
    $s = $pdo->prepare("SELECT * FROM payments WHERE payment_id = ?");
    $s->execute([$_GET['id']]);
    echo json_encode($s->fetchAll());
} else {
    $s = $pdo->query("SELECT pay.*, CONCAT('Order #',pay.order_id) AS order_label FROM payments pay ORDER BY pay.payment_id DESC");
    echo json_encode(['data' => $s->fetchAll()]);
}
?>