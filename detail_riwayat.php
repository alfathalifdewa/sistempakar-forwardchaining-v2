<?php
session_start();
require_once 'classes/ForwardChaining.php';

$fc = new ForwardChaining();

// Get ID from URL parameter
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Initialize variables
$riwayat_detail = null;
$error_message = '';

// Fetch detail data
if ($id > 0) {
    $riwayat_detail = $fc->getRiwayatDetail($id);
    if (!$riwayat_detail) {
        $error_message = 'Data riwayat diagnosis tidak ditemukan.';
    }
} else {
    $error_message = 'ID riwayat diagnosis tidak valid.';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Riwayat Diagnosis - KlikCare Cibinong</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/public.css">
</head>
<body>
    <!-- Header Navbar -->
    <header class="navbar">
        <div class="container">
            <a href="index.php" class="navbar-brand">
                <img src="assets/images/logo.jpg" alt="Logo" class="brand-icon">
                <span class="brand-name">KlikCare Cibinong</span>
            </a>
            <nav>
                <ul class="navbar-nav">
                    <li><a href="index.php"><i class="bi bi-house-door-fill"></i> Beranda</a></li>
                    <li><a href="riwayat.php" class="active"><i class="bi bi-clock-history"></i> Riwayat</a></li>
                    <li><a href="admin/login.php" class="nav-btn"><i class="bi bi-shield-lock-fill"></i> Admin Panel</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <h1>Detail Riwayat Diagnosis</h1>
            <p>Informasi lengkap hasil diagnosis kerusakan smartphone</p>
            <div class="breadcrumb">
                <a href="riwayat.php">Riwayat</a> &gt; Detail Diagnosis #<?php echo str_pad($id, 6, '0', STR_PAD_LEFT); ?>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <?php if ($error_message): ?>
                <!-- Error State -->
                <div class="error-state">
                    <div class="error-card">
                        <h3><i class="bi bi-exclamation-triangle-fill"></i> Data Tidak Ditemukan</h3>
                        <p><?php echo htmlspecialchars($error_message); ?></p>
                        <a href="riwayat.php" class="btn-back"><i class="bi bi-arrow-left"></i> Kembali ke Riwayat</a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Detail Content -->
                <div class="detail-container">
                    <!-- Back Button & Actions -->
                    <div class="detail-header">
                        <a href="riwayat.php" class="btn-back"><i class="bi bi-arrow-left"></i> Kembali ke Riwayat</a>
                        <button onclick="window.print()" class="btn-print"><i class="bi bi-printer-fill"></i> Cetak Laporan</button>
                    </div>

                    <!-- User Information -->
                    <div class="detail-card">
                        <h3><i class="bi bi-person-fill"></i> Informasi Pasien / User</h3>
                        <div class="info-grid">
                            <div class="info-item">
                                <label>Nama Lengkap</label>
                                <value><?php echo htmlspecialchars($riwayat_detail['nama']); ?></value>
                            </div>
                            <div class="info-item">
                                <label>Email</label>
                                <value><?php echo htmlspecialchars($riwayat_detail['email']) ?: '-'; ?></value>
                            </div>
                            <div class="info-item">
                                <label>Tanggal Diagnosis</label>
                                <value><?php echo date('d F Y, H:i', strtotime($riwayat_detail['tanggal_diagnosis'])); ?> WIB</value>
                            </div>
                            <div class="info-item">
                                <label>Status Diagnosis</label>
                                <value><span class="badge badge-success"><i class="bi bi-check-circle-fill"></i> Selesai</span></value>
                            </div>
                        </div>
                    </div>

                    <!-- Diagnosis Result -->
                    <div class="detail-card">
                        <h3><i class="bi bi-patch-exclamation-fill"></i> Hasil Diagnosis Utama</h3>
                        <div class="diagnosis-result">
                            <div class="result-header">
                                <h4><?php echo htmlspecialchars($riwayat_detail['hasil_diagnosis']); ?></h4>
                            </div>
                            <?php if (!empty($riwayat_detail['deskripsi_hasil'])): ?>
                                <div class="result-description">
                                    <p><?php echo nl2br(htmlspecialchars($riwayat_detail['deskripsi_hasil'])); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Symptoms Selected -->
                    <div class="detail-card">
                        <h3><i class="bi bi-list-check"></i> Gejala yang Dipilih</h3>
                        <div class="symptoms-list">
                            <?php 
                            $symptoms = $fc->getDiagnosisSymptoms($id);
                            if (!empty($symptoms)): 
                            ?>
                                <div class="symptoms-grid">
                                    <?php foreach ($symptoms as $index => $symptom): ?>
                                        <div class="symptom-item">
                                            <span class="symptom-number"><?php echo $index + 1; ?></span>
                                            <span class="symptom-text"><?php echo htmlspecialchars($symptom['gejala']); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="no-data">Data gejala tidak tersedia.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Solution/Recommendation -->
                    <?php if (!empty($riwayat_detail['solusi'])): ?>
                    <div class="detail-card">
                        <h3>💡 Solusi & Rekomendasi Perbaikan</h3>
                        <div class="solution-content">
                            <div class="solution-text">
                                <?php echo nl2br(htmlspecialchars($riwayat_detail['solusi'])); ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Processing Information -->
                    <div class="detail-card">
                        <h3><i class="bi bi-cpu-fill"></i> Informasi Mesin Inferensi</h3>
                        <div class="process-info">
                            <div class="process-item">
                                <label>Metode Algoritma</label>
                                <value>Forward Chaining</value>
                            </div>
                            <div class="process-item">
                                <label>Tingkat Kepercayaan</label>
                                <value>
                                    <?php 
                                    $confidence = isset($riwayat_detail['confidence']) ? $riwayat_detail['confidence'] : 95;
                                    echo $confidence; 
                                    ?>%
                                </value>
                            </div>
                            <div class="process-item">
                                <label>ID Transaksi</label>
                                <value>#<?php echo str_pad($id, 6, '0', STR_PAD_LEFT); ?></value>
                            </div>
                        </div>
                    </div>

                    <!-- Catatan Tambahan (jika ada) -->
                    <?php if (!empty($riwayat_detail['catatan'])): ?>
                    <div class="detail-card">
                        <h3><i class="bi bi-journal-text"></i> Catatan Tambahan</h3>
                        <div class="notes-content">
                            <p><?php echo nl2br(htmlspecialchars($riwayat_detail['catatan'])); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Action Buttons -->
                    <div class="detail-actions-bottom">
                        <a href="riwayat.php" class="btn-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Riwayat</a>
                        <a href="index.php" class="btn-primary"><i class="bi bi-plus-circle-fill"></i> Diagnosis Baru</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>KlikCare Cibinong</h3>
                    <p>Sistem Pakar Diagnosis Kerusakan Smartphone yang mudah dan terpercaya.</p>
                </div>
                <div class="footer-section">
                    <h3>Kontak</h3>
                    <p>Email: info@klikcare.com<br>
                       Telepon: (021) 123-4567</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 KlikCare Cibinong. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>