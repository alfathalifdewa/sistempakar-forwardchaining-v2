<?php
session_start();

// Cek apakah ada hasil diagnosis
if (!isset($_SESSION['hasil_diagnosis'])) {
    header('Location: index.php');
    exit;
}

// Ambil data dari session
$hasil_diagnosis = $_SESSION['hasil_diagnosis'];
$gejala_terpilih = $_SESSION['gejala_terpilih'];
$nama_user = $_SESSION['nama_user'];

// Ambil diagnosis utama (yang pertama)
$diagnosis_utama = $hasil_diagnosis[0];

// Ambil nama gejala dari database
require_once 'config/database.php';
$db = new Database();
$gejala_names = [];

foreach ($gejala_terpilih as $kode_gejala) {
    $result = $db->query("SELECT nama_gejala FROM gejala WHERE kode_gejala = '$kode_gejala'");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $gejala_names[] = $row['nama_gejala'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Diagnosis - KlikCare Cibinong</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/public.css">
</head>
<body>
    <!-- Navbar -->
    <header class="navbar">
        <div class="container">
            <a href="index.php" class="navbar-brand">
                <img src="assets/images/logo.jpg" alt="Logo" class="brand-icon">
                <span class="brand-name">KlikCare Cibinong</span>
            </a>
            <nav>
                <ul class="navbar-nav">
                    <li><a href="index.php"><i class="bi bi-house-door-fill"></i> Beranda</a></li>
                    <li><a href="riwayat.php"><i class="bi bi-clock-history"></i> Riwayat</a></li>
                    <li><a href="admin/login.php" class="nav-btn"><i class="bi bi-shield-lock-fill"></i> Admin Panel</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="diagnosis-page">
        <div class="user-info-card">
            <h2><i class="bi bi-person-check-fill"></i> Halo, <?php echo htmlspecialchars($nama_user); ?>!</h2>
            <p>Berikut adalah hasil analisis sistem pakar untuk smartphone Anda</p>
        </div>

        <div class="section">
            <h3><i class="bi bi-list-check"></i> Gejala yang Anda Pilih</h3>
            <div class="gejala-list">
                <?php foreach ($gejala_names as $gejala): ?>
                    <div class="gejala-item">
                        <?php echo htmlspecialchars($gejala); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="diagnosis-result">
            <h3><i class="bi bi-patch-exclamation-fill"></i> Hasil Diagnosis Kerusakan</h3>
            <div class="diagnosis-info">
                <strong><?php echo htmlspecialchars($diagnosis_utama['nama_kerusakan']); ?></strong>
            </div>
            <div class="diagnosis-info" style="opacity: 0.85; font-size: 14px;">
                Kode Kerusakan: <?php echo htmlspecialchars($diagnosis_utama['kode_kerusakan']); ?>
            </div>
        </div>

        <div class="solusi-box">
            <h3>💡 Solusi & Langkah Perbaikan</h3>
            <div class="solusi-content">
                <?php echo nl2br(htmlspecialchars($diagnosis_utama['solusi'])); ?>
            </div>
        </div>

        <div class="peringatan">
            <h4><i class="bi bi-exclamation-triangle-fill"></i> Peringatan Penting!</h4>
            <ul>
                <li>Hasil ini merupakan perkiraan berdasarkan algoritma forward chaining.</li>
                <li>Untuk kerusakan komponen internal, disarankan dibawa ke teknisi berpengalaman.</li>
                <li>Selalu lakukan cadangan (backup) data penting Anda terlebih dahulu.</li>
            </ul>
        </div>

        <div class="button-group">
            <a href="index.php" class="btn btn-primary"><i class="bi bi-arrow-repeat"></i> Diagnosis Lagi</a>
            <button onclick="window.print()" class="btn btn-secondary"><i class="bi bi-printer-fill"></i> Cetak Hasil</button>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2025 KlikCare Cibinong. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>

<?php
// Hapus data session setelah ditampilkan
unset($_SESSION['hasil_diagnosis']);
unset($_SESSION['gejala_terpilih']);
unset($_SESSION['nama_user']);
?>