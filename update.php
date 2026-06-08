<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$nama = trim($_POST['nama'] ?? '');
$luas = $_POST['luas'] ?? null;
$umur = $_POST['umur'] ?? null;
$status = trim($_POST['status'] ?? '');

if ($id <= 0 || $nama === '' || $luas === '' || $umur === '') {
    $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Lengkapi semua field terlebih dahulu.'
    ];
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("UPDATE lahan SET nama = ?, luas = ?, umur = ?, status = ? WHERE id = ?");
if ($stmt) {
    $luas_val = (float)$luas;
    $umur_val = (int)$umur;
    $stmt->bind_param('sdisi', $nama, $luas_val, $umur_val, $status, $id);
    $stmt->execute();
    $stmt->close();
}

$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Data berhasil diperbarui.'
];
header('Location: index.php');
exit;
?>
