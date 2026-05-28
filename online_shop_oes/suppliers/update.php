<?php
require_once '../includes/init.php';
try {
    $s = $pdo->prepare("UPDATE suppliers SET supplier_name=?, contact_person=?, phone=?, email=?, city=?, country=? WHERE supplier_id=?");
    $s->execute([$_POST['supplier_name'],
        $_POST['contact_person'],
        $_POST['phone'],
        $_POST['email'],
        $_POST['city'],
        $_POST['country'], $_POST['supplier_id']]);
    echo json_encode(['message' => 'Suppliers updated successfully']);
} catch (PDOException $e) {
    echo json_encode(['message' => 'Error: ' . $e->getMessage()]);
}
?>