<?php
include 'koneksi.php';

$filterQuery = trim($_GET['q'] ?? '');
$filterStatus = $_GET['status_filter'] ?? '';
$conditions = [];

if ($filterQuery !== '') {
    $filterQueryEscaped = $conn->real_escape_string('%' . $filterQuery . '%');
    $conditions[] = "nama LIKE '$filterQueryEscaped'";
}
if (in_array($filterStatus, ['Sehat', 'Kering', 'Perlu Pupuk'], true)) {
    $filterStatusEscaped = $conn->real_escape_string($filterStatus);
    $conditions[] = "status = '$filterStatusEscaped'";
}

$query = 'SELECT * FROM lahan';
if ($conditions) {
    $query .= ' WHERE ' . implode(' AND ', $conditions);
}
$query .= ' ORDER BY id DESC';

$result = $conn->query($query);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="lahan_export_' . date('Ymd_His') . '.csv"');

$output = fopen('php://output', 'w');
if ($output) {
    fputcsv($output, ['ID', 'Nama', 'Luas', 'Umur', 'Status']);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, [$row['id'], $row['nama'], $row['luas'], $row['umur'], $row['status']]);
        }
    }
    fclose($output);
}
exit;
