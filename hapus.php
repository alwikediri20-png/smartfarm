<?php
session_start();
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM lahan WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }
}

$_SESSION['flash'] = [
    'type' => 'warning',
    'message' => 'Data berhasil dihapus.'
];
header('Location: index.php');
exit;
?>
