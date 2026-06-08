<?php
session_start();
include 'koneksi.php';

// flash message session
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Data untuk chart: jumlah lahan per status
$chartRes = $conn->query("SELECT status, COUNT(*) AS cnt FROM lahan GROUP BY status");
$labels = [];
$counts = [];
$summary = ['Sehat' => 0, 'Kering' => 0, 'Perlu Pupuk' => 0];
if ($chartRes) {
    while ($r = $chartRes->fetch_assoc()) {
        $labels[] = $r['status'];
        $counts[] = (int)$r['cnt'];
        if (array_key_exists($r['status'], $summary)) {
            $summary[$r['status']] = (int)$r['cnt'];
        }
    }
}

$total = array_sum($counts);

// filter table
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

$data = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Smart Farming Tebu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: #f8fafc; }
        .hero-card { background: linear-gradient(135deg,#198754,#0d6efd); color: white; }
        .hero-card .card-body { min-height: 180px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">Smart Farming Tebu</a>
    </div>
</nav>

<div class="container mt-4">
    <?php if ($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']); ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($flash['message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($filterQuery !== '' || $filterStatus !== ''): ?>
        <div class="alert alert-info d-flex justify-content-between align-items-center">
            <div>
                Menampilkan hasil untuk:
                <?php if ($filterQuery !== ''): ?>"<strong><?= htmlspecialchars($filterQuery); ?></strong>"<?php endif; ?>
                <?php if ($filterQuery !== '' && $filterStatus !== ''): ?> dan <?php endif; ?>
                <?php if ($filterStatus !== ''): ?><strong><?= htmlspecialchars($filterStatus); ?></strong><?php endif; ?>
            </div>
            <a href="index.php" class="btn btn-sm btn-outline-secondary">Reset filter</a>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Tambah Data Lahan</h5>
                    <p class="text-muted">Isi informasi lahan tebu baru.</p>
                    <form action="simpan.php" method="POST" class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nama Lahan</label>
                            <input class="form-control" type="text" name="nama" placeholder="Contoh: Lahan A" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Luas (Ha)</label>
                            <input class="form-control" type="number" name="luas" step="0.01" min="0" placeholder="0.00" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Umur (bulan)</label>
                            <input class="form-control" type="number" name="umur" min="0" placeholder="0" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option>Sehat</option>
                                <option>Kering</option>
                                <option>Perlu Pupuk</option>
                            </select>
                        </div>
                        <div class="col-12 text-end">
                            <button class="btn btn-success" type="submit">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="row g-4">
                <div class="col-12">
                    <div class="card hero-card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h5 class="card-title text-white">Ringkasan Lahan</h5>
                                    <p class="text-white-75 mb-0">Statistik kondisi lahan saat ini.</p>
                                </div>
                                <div class="fs-2">📈</div>
                            </div>
                            <div class="row text-white">
                                <div class="col-3">
                                    <div class="rounded-3 p-3 bg-white bg-opacity-15 mb-2">
                                        <div class="text-uppercase small opacity-75">Total</div>
                                        <div class="fs-4 fw-bold"><?= $total; ?></div>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="rounded-3 p-3 bg-white bg-opacity-15 mb-2">
                                        <div class="text-uppercase small opacity-75">Sehat</div>
                                        <div class="fs-4 fw-bold text-success"><?= $summary['Sehat']; ?></div>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="rounded-3 p-3 bg-white bg-opacity-15 mb-2">
                                        <div class="text-uppercase small opacity-75">Kering</div>
                                        <div class="fs-4 fw-bold text-danger"><?= $summary['Kering']; ?></div>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="rounded-3 p-3 bg-white bg-opacity-15 mb-2">
                                        <div class="text-uppercase small opacity-75">Perlu Pupuk</div>
                                        <div class="fs-4 fw-bold text-warning"><?= $summary['Perlu Pupuk']; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Grafik Kondisi Lahan</h5>
                            <canvas id="myChart" style="min-height: 260px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-column flex-md-row gap-3">
                <div>
                    <h5 class="card-title mb-0">Data Lahan</h5>
                    <p class="text-muted mb-0">Semua rekaman lahan tebu.</p>
                </div>
                <span class="badge bg-primary"><?= $data ? $data->num_rows : 0; ?> catatan</span>
            </div>
            <form method="GET" class="row g-3 align-items-end mb-4">
                <div class="col-md-5">
                    <label class="form-label">Cari Nama Lahan</label>
                    <input type="text" name="q" class="form-control" value="<?= htmlspecialchars($filterQuery); ?>" placeholder="Cari berdasarkan nama...">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Filter Status</label>
                    <select class="form-select" name="status_filter">
                        <option value=""<?= $filterStatus === '' ? ' selected' : ''; ?>>Semua Status</option>
                        <option value="Sehat"<?= $filterStatus === 'Sehat' ? ' selected' : ''; ?>>Sehat</option>
                        <option value="Kering"<?= $filterStatus === 'Kering' ? ' selected' : ''; ?>>Kering</option>
                        <option value="Perlu Pupuk"<?= $filterStatus === 'Perlu Pupuk' ? ' selected' : ''; ?>>Perlu Pupuk</option>
                    </select>
                </div>
                <div class="col-md-3 d-grid">
                    <button class="btn btn-outline-primary" type="submit">Terapkan Filter</button>
                </div>
                <div class="col-md-2 d-grid">
                    <a href="export.php?q=<?= urlencode($filterQuery); ?>&status_filter=<?= urlencode($filterStatus); ?>" class="btn btn-success">Export CSV</a>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Luas</th>
                            <th>Umur</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($data && $data->num_rows > 0): ?>
                        <?php while ($row = $data->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nama']); ?></td>
                                <td><?= htmlspecialchars($row['luas']); ?> Ha</td>
                                <td><?= htmlspecialchars($row['umur']); ?> bln</td>
                                <td>
                                    <?php
                                    $s = $row['status'];
                                    if ($s == 'Sehat') {
                                        echo "<span class='badge bg-success'>Sehat</span>";
                                    } elseif ($s == 'Kering') {
                                        echo "<span class='badge bg-danger'>Kering</span>";
                                    } else {
                                        echo "<span class='badge bg-warning text-dark'>Perlu Pupuk</span>";
                                    }
                                    ?>
                                </td>
                                <td>
                                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-warning me-1">Edit</a>
                                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-4">Belum ada data.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const ctx = document.getElementById('myChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels); ?>,
        datasets: [{
            label: 'Jumlah Lahan',
            data: <?= json_encode($counts); ?>,
            backgroundColor: ['#198754','#dc3545','#ffc107'],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: { beginAtZero: true, precision: 0 }
        }
    }
});
</script>

</body>
</html>
