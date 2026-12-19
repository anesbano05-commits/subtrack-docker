<?php
require 'config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM subscriptions WHERE id = ?");
$stmt->execute([$id]);
$sub = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$sub) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_layanan = trim($_POST['nama_layanan']);
    $kategori     = trim($_POST['kategori']);
    $biaya        = (int) $_POST['biaya'];
    $siklus       = $_POST['siklus'];
    $tgl_tempo    = $_POST['tanggal_jatuh_tempo'];
    $status       = $_POST['status'];

    $update = $pdo->prepare("UPDATE subscriptions SET nama_layanan = ?, kategori = ?, biaya = ?, siklus = ?, tanggal_jatuh_tempo = ?, status = ? WHERE id = ?");
    $update->execute([$nama_layanan, $kategori, $biaya, $siklus, $tgl_tempo, $status, $id]);

    header('Location: index.php');
    exit;
}

$kategoriList = ['Streaming', 'Musik', 'Produktivitas', 'Paket Data', 'Cloud Storage', 'Lainnya'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Langganan - SubTrack</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container container-sm">
        <div class="card form-card">
            <h2>Edit Langganan</h2>
            <p class="subtitle">Perbarui informasi untuk <strong><?= htmlspecialchars($sub['nama_layanan']) ?></strong>.</p>

            <form method="POST">
                <div class="form-group">
                    <label for="nama_layanan">Nama Layanan</label>
                    <input type="text" id="nama_layanan" name="nama_layanan" value="<?= htmlspecialchars($sub['nama_layanan']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" required>
                        <?php foreach ($kategoriList as $kat): ?>
                            <option value="<?= $kat ?>" <?= $sub['kategori'] === $kat ? 'selected' : '' ?>><?= $kat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="biaya">Biaya (Rp)</label>
                        <input type="number" id="biaya" name="biaya" min="0" value="<?= htmlspecialchars($sub['biaya']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="siklus">Siklus Tagihan</label>
                        <select id="siklus" name="siklus" required>
                            <option value="Bulanan" <?= $sub['siklus'] === 'Bulanan' ? 'selected' : '' ?>>Bulanan</option>
                            <option value="Tahunan" <?= $sub['siklus'] === 'Tahunan' ? 'selected' : '' ?>>Tahunan</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tanggal_jatuh_tempo">Tanggal Jatuh Tempo</label>
                        <input type="date" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo" value="<?= htmlspecialchars($sub['tanggal_jatuh_tempo']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="Aktif" <?= $sub['status'] === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="Nonaktif" <?= $sub['status'] === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
