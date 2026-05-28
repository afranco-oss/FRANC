<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("UPDATE categories SET category_name=?, description=? WHERE category_id=?");
    $s->execute([$_POST['category_name'],
        $_POST['description'], $_POST['category_id']]);
    echo json_encode(['message' => 'Categories updated successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>