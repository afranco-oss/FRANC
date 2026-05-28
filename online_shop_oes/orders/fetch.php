<?php
require_once '../includes/init.php';
if (isset($_GET['id'])) {
    $s = $pdo->prepare("SELECT * FROM orders WHERE order_id = ?");
    $s->execute([$_GET['id']]);
    echo json_encode($s->fetchAll());
} else {
    $s = $pdo->query("SELECT o.*, CONCAT(c.first_name,' ',c.last_name) AS customer_name FROM orders o JOIN customers c ON o.customer_id=c.customer_id ORDER BY o.order_id DESC");
    echo json_encode(['data' => $s->fetchAll()]);
}
?>