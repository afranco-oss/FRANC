<?php
require_once '../includes/init.php';
if (isset($_GET['id'])) {
    $s = $pdo->prepare("SELECT * FROM suppliers WHERE supplier_id = ?");
    $s->execute([$_GET['id']]);
    echo json_encode($s->fetchAll());
} else {
    $s = $pdo->query("SELECT * FROM suppliers ORDER BY supplier_id DESC");
    echo json_encode(['data' => $s->fetchAll()]);
}
?>