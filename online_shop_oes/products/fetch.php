<?php
require_once '../includes/init.php';
if (isset($_GET['id'])) {
    $s = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
    $s->execute([$_GET['id']]);
    echo json_encode($s->fetchAll());
} else {
    $s = $pdo->query("SELECT p.*, c.category_name, s.supplier_name FROM products p
        LEFT JOIN categories c ON p.category_id=c.category_id
        LEFT JOIN suppliers s ON p.supplier_id=s.supplier_id ORDER BY p.product_id DESC");
    echo json_encode(['data' => $s->fetchAll()]);
}
?>