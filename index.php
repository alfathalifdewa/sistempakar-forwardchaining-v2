<?php
session_start();
require_once 'classes/ForwardChaining.php';

$fc = new ForwardChaining();
$gejala_list = $fc->getGejala();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['diagnose'])) {
    $nama = $_POST['nama'] ?? '';
    $email = $_POST['email'] ?? '';
    $gejala_terpilih = $_POST['gejala'] ?? [];
    
    if (!empty($gejala_terpilih)) {
        $hasil_diagnosis = $fc->diagnose($gejala_terpilih);
        
        if ($hasil_diagnosis['success']) {
            // Simpan riwayat
            $fc->saveRiwayat($nama, $email, $gejala_terpilih, $hasil_diagnosis['data']);
            $_SESSION['hasil_diagnosis'] = $hasil_diagnosis['data'];
            $_SESSION['gejala_terpilih'] = $gejala_terpilih;
            $_SESSION['nama_user'] = $nama;
            header('Location: diagnosis.php');
            exit;
        } else {
            $error = $hasil_diagnosis['message'];
        }
    } else {
        $error = "Silakan pilih minimal satu gejala";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pakar Diagnosis Smartphone - KlikCare Cibinong</title>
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
                    <li><a href="index.php" class="active"><i class="bi bi-house-door-fill"></i> Beranda</a></li>
                    <li><a href="riwayat.php"><i class="bi bi-clock-history"></i> Riwayat</a></li>
                    <li><a href="admin/login.php" class="nav-btn"><i class="bi bi-shield-lock-fill"></i> Admin Panel</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Sistem Pakar Diagnosis Kerusakan Smartphone</h1>
            <p>Dapatkan diagnosis akurat untuk masalah hp Anda secara cepat, gratis, dan terpercaya menggunakan metode Forward Chaining.</p>
            <a href="#diagnosis-form" class="hero-btn">
                <i class="bi bi-play-circle-fill"></i> Mulai Diagnosis Sekarang
            </a>
        </div>
    </section>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Diagnosis Form Card -->
            <div class="card diagnosis-form" id="diagnosis-form">
                <div class="card-header">
                    <h2><i class="bi bi-clipboard2-pulse-fill"></i> Form Diagnosis Kerusakan</h2>
                    <p>Isi data diri Anda dan pilih gejala yang dialami smartphone Anda</p>
                </div>
                
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-error">
                            <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nama" class="form-label">Nama Lengkap *</label>
                                <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama Anda" required>
                            </div>
                            <div class="form-group">
                                <label for="email" class="form-label">Email (Opsional)</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="contoh@email.com">
                            </div>
                        </div>

                        <div class="gejala-section">
                            <h3><i class="bi bi-check2-square"></i> Pilih Gejala yang Dialami:</h3>
                            <p>Centang satu atau lebih gejala yang sesuai dengan kondisi smartphone Anda</p>
                            
                            <div class="gejala-grid">
                                <?php foreach ($gejala_list as $gejala): ?>
                                    <div class="gejala-item">
                                        <input type="checkbox" 
                                               id="gejala_<?php echo $gejala['id']; ?>" 
                                               name="gejala[]" 
                                               value="<?php echo $gejala['kode_gejala']; ?>">
                                        <label for="gejala_<?php echo $gejala['id']; ?>">
                                            <span class="gejala-code"><?php echo $gejala['kode_gejala']; ?></span>
                                            <span><?php echo htmlspecialchars($gejala['nama_gejala']); ?></span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <button type="submit" name="diagnose" class="btn-submit">
                            <i class="bi bi-search"></i> Mulai Diagnosis Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2>Keunggulan Sistem Pakar KlikCare</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="bi bi-cpu-fill"></i>
                    </div>
                    <h3>Forward Chaining</h3>
                    <p>Menggunakan algoritma penalaran pakar terkini untuk mendeteksi jenis kerusakan dari gejala yang ada</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>
                    <h3>Cepat & Real-Time</h3>
                    <p>Proses analisis instan tanpa menunggu waktu lama, memberikan kepastian kondisi smartphone Anda</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="bi bi-tools"></i>
                    </div>
                    <h3>Solusi & Estimasi</h3>
                    <p>Dilengkapi langkah perbaikan praktis dan instruksi penanganan awal sebelum dibawa ke service center</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>KlikCare Cibinong</h3>
                    <p>Pusat Layanan Informasi dan Diagnosis Kerusakan Smartphone Berbasis Sistem Pakar Terpercaya.</p>
                </div>
                <div class="footer-section">
                    <h3>Kontak & Lokasi</h3>
                    <p>
                        <i class="bi bi-geo-alt-fill"></i> Cibinong, Bogor, Jawa Barat<br>
                        <i class="bi bi-envelope-fill"></i> info@klikcare.com<br>
                        <i class="bi bi-telephone-fill"></i> (021) 123-4567
                    </p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 KlikCare Cibinong. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>