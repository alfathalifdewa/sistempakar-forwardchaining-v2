<?php
session_start();
require_once 'classes/ForwardChaining.php';

$fc = new ForwardChaining();

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Initialize variables
$riwayat_list = [];
$total_records = 0;
$total_pages = 0;

// Search functionality - only show data when search is performed
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$show_data = !empty($search); // Only show data if search is performed

if ($show_data) {
    $riwayat_result = $fc->searchRiwayat($search, $limit, $offset);
    $riwayat_list = $riwayat_result['data'];
    $total_records = $riwayat_result['total'];
    $total_pages = ceil($total_records / $limit);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Diagnosis - KlikCare Cibinong</title>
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
            <h1><i class="bi bi-clock-history"></i> Riwayat Diagnosis</h1>
            <p>Cari data hasil diagnosis kerusakan smartphone yang telah dilakukan sebelumnya</p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Search Form Card -->
            <div class="card search-card">
                <div class="card-body">
                    <form method="GET" action="">
                        <div class="search-row">
                            <div class="search-group">
                                <label for="search">Kata Kunci Pencarian</label>
                                <input type="text" id="search" name="search" 
                                       placeholder="Cari berdasarkan nama, email, atau hasil diagnosis..." 
                                       value="<?php echo htmlspecialchars($search); ?>"
                                       required>
                            </div>
                            <div style="display: flex; gap: 8px;">
                                <button type="submit" class="btn-search"><i class="bi bi-search"></i> Cari Data</button>
                                <?php if (!empty($search)): ?>
                                    <a href="riwayat.php" class="btn-clear"><i class="bi bi-x-lg"></i> Clear</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Search Instructions (shown when no search is performed) -->
            <?php if (!$show_data): ?>
                <div class="instruction-card">
                    <h3><i class="bi bi-search-heart-fill" style="color: var(--primary);"></i> Cara Mencari Riwayat Diagnosis</h3>
                    <p>Masukkan kata kunci pada kolom pencarian di atas untuk menemukan data riwayat diagnosis Anda.</p>
                    <ul>
                        <li><i class="bi bi-person-fill"></i> Nama Lengkap</li>
                        <li><i class="bi bi-envelope-fill"></i> Alamat Email</li>
                        <li><i class="bi bi-tools"></i> Jenis Kerusakan</li>
                    </ul>
                    <p style="margin-top: 10px; font-weight: 600;">Klik tombol "Cari Data" untuk menampilkan hasil.</p>
                </div>
            <?php endif; ?>

            <!-- Riwayat Table (only shown when search is performed) -->
            <?php if ($show_data): ?>
                <div class="table-container">
                    <div class="table-header">
                        <h3>Hasil Pencarian</h3>
                        <p>Menampilkan hasil pencarian untuk: "<strong><?php echo htmlspecialchars($search); ?></strong>" (Total: <?php echo $total_records; ?> data)</p>
                    </div>
                    
                    <?php if (!empty($riwayat_list)): ?>
                        <div class="table-responsive">
                            <table class="riwayat-table">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">No</th>
                                        <th>Nama User</th>
                                        <th>Email</th>
                                        <th>Hasil Diagnosis</th>
                                        <th>Tanggal & Waktu</th>
                                        <th>Status</th>
                                        <th style="width: 100px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = $offset + 1;
                                    foreach ($riwayat_list as $riwayat): 
                                    ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><strong><?php echo htmlspecialchars($riwayat['nama']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($riwayat['email']) ?: '-'; ?></td>
                                            <td>
                                                <strong style="color: var(--primary-dark);"><?php echo htmlspecialchars($riwayat['hasil_diagnosis']); ?></strong>
                                            </td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($riwayat['tanggal_diagnosis'])); ?></td>
                                            <td>
                                                <span class="badge badge-success"><i class="bi bi-check-circle-fill"></i> Selesai</span>
                                            </td>
                                            <td>
                                                <a href="detail_riwayat.php?id=<?php echo $riwayat['id']; ?>" class="btn-detail">
                                                    <i class="bi bi-eye-fill"></i> Detail
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <h3>Tidak Ditemukan Hasil</h3>
                            <p>Tidak ditemukan riwayat diagnosis yang sesuai dengan pencarian "<strong><?php echo htmlspecialchars($search); ?></strong>".</p>
                            <p>Silakan periksa kembali ejaan kata kunci Anda.</p>
                        </div>
                    <?php endif; ?>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">&laquo; Sebelumnya</a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <?php if ($i == $page): ?>
                                    <span class="current"><?php echo $i; ?></span>
                                <?php else: ?>
                                    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">Selanjutnya &raquo;</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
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