<?php
require 'config.php';

// Ambil semua data langganan
$stmt = $pdo->query("SELECT * FROM subscriptions ORDER BY tanggal_jatuh_tempo ASC");
$subscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Hitung ringkasan
$totalBulanan = 0;
$jumlahAktif = 0;
foreach ($subscriptions as $sub) {
    if ($sub['status'] === 'Aktif') {
        $jumlahAktif++;
        if ($sub['siklus'] === 'Bulanan') {
            $totalBulanan += $sub['biaya'];
        } else {
            // Jika tahunan, bagi 12 untuk estimasi per bulan
            $totalBulanan += ($sub['biaya'] / 12);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SubTrack - Pencatat Langganan Digital</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div>
                <h1>SubTrack <span>LanggananKu</span></h1>
                <p>Kelola jadwal langganan digital & tanggal jatuh tempo dalam satu tempat.</p>
            </div>
            <a href="tambah.php" class="btn btn-primary">+ Tambah Langganan</a>
        </header>

        <section class="summary-grid">
            <div class="card summary-card">
                <span class="label">Estimasi Biaya / Bulan</span>
                <h2 class="value">Rp <?= number_format($totalBulanan, 0, ',', '.') ?></h2>
                <small>Dari semua langganan aktif</small>
            </div>
            <div class="card summary-card">
                <span class="label">Langganan Aktif</span>
                <h2 class="value"><?= $jumlahAktif ?> Layanan</h2>
                <small>Total terdaftar: <?= count($subscriptions) ?> layanan</small>
            </div>
        </section>

        <section class="card table-card">
            <div class="table-header">
                <h3>Daftar Langganan</h3>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Layanan</th>
                            <th>Kategori</th>
                            <th>Biaya</th>
                            <th>Siklus</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($subscriptions)): ?>
                            <tr>
                                <td colspan="7" class="empty">Belum ada data langganan. Silakan tambah data baru.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($subscriptions as $row): ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($row['nama_layanan']) ?></td>
                                    <td><span class="badge badge-category"><?= htmlspecialchars($row['kategori']) ?></span></td>
                                    <td>Rp <?= number_format($row['biaya'], 0, ',', '.') ?></td>
                                    <td><?= htmlspecialchars($row['siklus']) ?></td>
                                    <td><?= date('d M Y', strtotime($row['tanggal_jatuh_tempo'])) ?></td>
                                    <td>
                                        <span class="badge <?= $row['status'] === 'Aktif' ? 'badge-active' : 'badge-inactive' ?>">
                                            <?= htmlspecialchars($row['status']) ?>
                                        </span>
                                    </td>
                                    <td class="actions">
                                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-sm btn-edit">Edit</a>
                                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-sm btn-delete" onclick="return confirm('Yakin ingin menghapus <?= htmlspecialchars($row['nama_layanan']) ?>?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</body>
</html>
