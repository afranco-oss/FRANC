<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("INSERT INTO categories (category_name, description) VALUES (?, ?)");
    $s->execute([$_POST['category_name'],
        $_POST['description']]);
    echo json_encode(['message' => 'Categories added successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>