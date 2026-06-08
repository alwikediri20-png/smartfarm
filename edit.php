<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$row = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT id, nama, luas, umur, status FROM lahan WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();
    }
}

if (!$row) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Edit Data Lahan</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">Smart Farming Tebu</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="card-title">Edit Data Lahan</h2>
            <p class="text-muted">Perbarui informasi lahan yang dipilih.</p>
            <form action="update.php" method="POST" class="row g-3">
                <input type="hidden" name="id" value="<?= $row['id']; ?>">

                <div class="col-md-6">
                    <label class="form-label">Nama</label>
                    <input class="form-control" type="text" name="nama" value="<?= htmlspecialchars($row['nama']); ?>" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Luas</label>
                    <input class="form-control" type="number" name="luas" step="0.01" min="0" value="<?= htmlspecialchars($row['luas']); ?>" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Umur</label>
                    <input class="form-control" type="number" name="umur" min="0" value="<?= htmlspecialchars($row['umur']); ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option <?= $row['status'] == 'Sehat' ? 'selected' : ''; ?>>Sehat</option>
                        <option <?= $row['status'] == 'Kering' ? 'selected' : ''; ?>>Kering</option>
                        <option <?= $row['status'] == 'Perlu Pupuk' ? 'selected' : ''; ?>>Perlu Pupuk</option>
                    </select>
                </div>

                <div class="col-12">
                    <button class="btn btn-primary" type="submit">Update</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
