<?php
require_once __DIR__ . '/../config/database.php';
$conn = getConnection();

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id) {
    $stmt = $conn->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();

header("Location: dashboard.php?pesan=hapus_berhasil");
exit();