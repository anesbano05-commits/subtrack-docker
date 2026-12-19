<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_layanan = trim($_POST['nama_layanan']);
    $kategori     = trim($_POST['kategori']);
    $biaya        = (int) $_POST['biaya'];
    $siklus       = $_POST['siklus'];
    $tgl_tempo    = $_POST['tanggal_jatuh_tempo'];
    $status       = $_POST['status'];

    $stmt = $pdo->prepare("INSERT INTO subscriptions (nama_layanan, kategori, biaya, siklus, tanggal_jatuh_tempo, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nama_layanan, $kategori, $biaya, $siklus, $tgl_tempo, $status]);

    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Langganan - SubTrack</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container container-sm">
        <div class="card form-card">
            <h2>Tambah Langganan Baru</h2>
            <p class="subtitle">Catat detail layanan digital yang kamu gunakan.</p>

            <form method="POST">
                <div class="form-group">
                    <label for="nama_layanan">Nama Layanan</label>
                    <input type="text" id="nama_layanan" name="nama_layanan" placeholder="Contoh: Netflix, Spotify, Canva Pro" required>
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" required>
                        <option value="Streaming">Streaming</option>
                        <option value="Musik">Musik</option>
                        <option value="Produktivitas">Produktivitas</option>
                        <option value="Paket Data">Paket Data</option>
                        <option value="Cloud Storage">Cloud Storage</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="biaya">Biaya (Rp)</label>
                        <input type="number" id="biaya" name="biaya" min="0" placeholder="54000" required>
                    </div>
                    <div class="form-group">
                        <label for="siklus">Siklus Tagihan</label>
                        <select id="siklus" name="siklus" required>
                            <option value="Bulanan">Bulanan</option>
                            <option value="Tahunan">Tahunan</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tanggal_jatuh_tempo">Tanggal Jatuh Tempo</label>
                        <input type="date" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo" required>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Langganan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
