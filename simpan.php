<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$luas = $_POST['luas'] ?? null;
$umur = $_POST['umur'] ?? null;
$status = trim($_POST['status'] ?? '');

if ($nama === '' || $luas === '' || $umur === '') {
    $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Lengkapi semua field terlebih dahulu.'
    ];
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("INSERT INTO lahan (nama, luas, umur, status) VALUES (?, ?, ?, ?)");
if ($stmt) {
    $luas_val = (float)$luas;
    $umur_val = (int)$umur;
    $stmt->bind_param('sdis', $nama, $luas_val, $umur_val, $status);
    $stmt->execute();
    $stmt->close();
}

$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Data berhasil disimpan.'
];
header('Location: index.php');
exit;
?>
