<?php
require_once '../includes/init.php';
if (isset($_GET['id'])) {
    $s = $pdo->prepare("SELECT * FROM categories WHERE category_id = ?");
    $s->execute([$_GET['id']]);
    echo json_encode($s->fetchAll());
} else {
    $s = $pdo->query("SELECT * FROM categories ORDER BY category_id DESC");
    echo json_encode(['data' => $s->fetchAll()]);
}
?>