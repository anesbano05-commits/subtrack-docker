CREATE TABLE IF NOT EXISTS subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    biaya INT NOT NULL,
    siklus ENUM('Bulanan', 'Tahunan') DEFAULT 'Bulanan',
    tanggal_jatuh_tempo DATE NOT NULL,
    status ENUM('Aktif', 'Nonaktif') DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO subscriptions (nama_layanan, kategori, biaya, siklus, tanggal_jatuh_tempo, status) VALUES
('Spotify Student', 'Musik', 27500, 'Bulanan', '2026-12-25', 'Aktif'),
('Netflix Mobile', 'Streaming', 54000, 'Bulanan', '2026-12-28', 'Aktif'),
('Canva Pro', 'Produktivitas', 95000, 'Bulanan', '2027-01-05', 'Aktif');
