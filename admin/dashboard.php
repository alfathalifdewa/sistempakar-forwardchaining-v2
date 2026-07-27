<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

$db = new Database();

// Ambil statistik
$stats = [];
$stats['total_gejala'] = $db->query("SELECT COUNT(*) as count FROM gejala")->fetch_assoc()['count'];
$stats['total_kerusakan'] = $db->query("SELECT COUNT(*) as count FROM kerusakan")->fetch_assoc()['count'];
$stats['total_aturan'] = $db->query("SELECT COUNT(*) as count FROM aturan")->fetch_assoc()['count'];
$stats['total_diagnosis'] = $db->query("SELECT COUNT(*) as count FROM riwayat_diagnosis")->fetch_assoc()['count'];

// Ambil riwayat diagnosis terbaru
$riwayat_terbaru = [];
$result = $db->query("SELECT * FROM riwayat_diagnosis ORDER BY created_at DESC LIMIT 5");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $riwayat_terbaru[] = $row;
    }
}

// Handle AJAX request untuk detail diagnosis
if (isset($_GET['action']) && $_GET['action'] == 'get_diagnosis_detail' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $db->query("SELECT * FROM riwayat_diagnosis WHERE id = $id");
    
    if ($result && $result->num_rows > 0) {
        $diagnosis = $result->fetch_assoc();
        
        // Decode JSON data
        $gejala_terpilih = json_decode($diagnosis['gejala_terpilih'], true) ?: [];
        $hasil_diagnosis = json_decode($diagnosis['hasil_diagnosis'], true) ?: [];
        
        // Ambil nama gejala
        $gejala_names = [];
        foreach ($gejala_terpilih as $kode_gejala) {
            $gejala_result = $db->query("SELECT nama_gejala FROM gejala WHERE kode_gejala = '$kode_gejala'");
            if ($gejala_result && $gejala_result->num_rows > 0) {
                $gejala_row = $gejala_result->fetch_assoc();
                $gejala_names[] = $gejala_row['nama_gejala'];
            }
        }
        
        // Return JSON response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => [
                'id' => $diagnosis['id'],
                'nama_user' => $diagnosis['nama_user'],
                'email' => $diagnosis['email'],
                'created_at' => $diagnosis['created_at'],
                'gejala_names' => $gejala_names,
                'hasil_diagnosis' => $hasil_diagnosis
            ]
        ]);
        exit;
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Diagnosis tidak ditemukan']);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - KlikCare Cibinong</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/adminlte.css">
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-brand">
                <div class="brand-logo">KC</div>
                <div class="brand-text">
                    KlikCare
                    <small>Admin Panel</small>
                </div>
            </div>
            <ul class="sidebar-menu">
                <li class="menu-header">NAVIGASI UTAMA</li>
                <li class="menu-item">
                    <a href="dashboard.php" class="menu-link active">
                        <i class="bi bi-speedometer2 menu-icon"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="gejala.php" class="menu-link">
                        <i class="bi bi-thermometer-half menu-icon"></i>
                        <span>Data Gejala</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="kerusakan.php" class="menu-link">
                        <i class="bi bi-wrench-gap-fill menu-icon"></i>
                        <span>Data Kerusakan</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="aturan.php" class="menu-link">
                        <i class="bi bi-diagram-3-fill menu-icon"></i>
                        <span>Aturan Diagnosis</span>
                    </a>
                </li>
                <li class="menu-header">REKAP & LAPORAN</li>
                <li class="menu-item">
                    <a href="riwayat.php" class="menu-link">
                        <i class="bi bi-clock-history menu-icon"></i>
                        <span>Riwayat Diagnosis</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="report.php" class="menu-link">
                        <i class="bi bi-file-earmark-bar-graph-fill menu-icon"></i>
                        <span>Laporan</span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content Area -->
        <div class="admin-main">
            <!-- Top Navbar -->
            <header class="admin-navbar">
                <div class="navbar-left">
                    <button class="sidebar-toggle" onclick="toggleSidebar()">
                        <i class="bi bi-list"></i>
                    </button>
                    <nav class="navbar-breadcrumb">
                        <a href="dashboard.php"><i class="bi bi-house-door"></i> Admin</a>
                        <span class="separator">/</span>
                        <span class="current">Dashboard</span>
                    </nav>
                </div>
                <div class="navbar-right">
                    <a href="../index.php" target="_blank" class="navbar-btn btn-outline-secondary">
                        <i class="bi bi-globe"></i> <span>Lihat Website</span>
                    </a>
                    <div class="navbar-user">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($_SESSION['admin_nama'], 0, 1)); ?>
                        </div>
                        <div class="user-info">
                            <span class="user-name"><?php echo htmlspecialchars($_SESSION['admin_nama']); ?></span>
                            <span class="user-role">Administrator</span>
                        </div>
                    </div>
                    <a href="logout.php" class="navbar-btn btn-logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </header>

            <!-- Page Content -->
            <main class="admin-content">
                <div class="page-header">
                    <div>
                        <h1 class="page-title">Dashboard Overview</h1>
                        <p class="page-subtitle">Selamat datang kembali, <?php echo htmlspecialchars($_SESSION['admin_nama']); ?>!</p>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card primary">
                        <div class="stat-info">
                            <div class="stat-title">Total Gejala</div>
                            <div class="stat-number"><?php echo $stats['total_gejala']; ?></div>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-thermometer-half"></i>
                        </div>
                    </div>
                    <div class="stat-card danger">
                        <div class="stat-info">
                            <div class="stat-title">Total Kerusakan</div>
                            <div class="stat-number"><?php echo $stats['total_kerusakan']; ?></div>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-wrench-gap-fill"></i>
                        </div>
                    </div>
                    <div class="stat-card success">
                        <div class="stat-info">
                            <div class="stat-title">Total Aturan</div>
                            <div class="stat-number"><?php echo $stats['total_aturan']; ?></div>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-diagram-3-fill"></i>
                        </div>
                    </div>
                    <div class="stat-card warning">
                        <div class="stat-info">
                            <div class="stat-title">Total Diagnosis</div>
                            <div class="stat-number"><?php echo $stats['total_diagnosis']; ?></div>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>
                </div>

                <!-- Recent Diagnosis Table -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="bi bi-clock-history"></i> Riwayat Diagnosis Terbaru</h3>
                        <a href="riwayat.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                    
                    <?php if (empty($riwayat_terbaru)): ?>
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-inbox"></i></div>
                            <h4>Belum Ada Data</h4>
                            <p>Belum ada riwayat diagnosis yang tercatat dalam sistem.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th style="width: 60px;">No</th>
                                        <th>Nama User</th>
                                        <th>Email</th>
                                        <th>Tanggal & Waktu</th>
                                        <th style="width: 120px;" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($riwayat_terbaru as $riwayat): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><strong><?php echo htmlspecialchars($riwayat['nama_user']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($riwayat['email'] ?? '-'); ?></td>
                                            <td>
                                                <span class="badge badge-dark">
                                                    <i class="bi bi-calendar3"></i> <?php echo date('d/m/Y H:i', strtotime($riwayat['created_at'])); ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-light-primary" onclick="viewDiagnosis(<?php echo $riwayat['id']; ?>)">
                                                    <i class="bi bi-eye"></i> Detail
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </main>

            <!-- Admin Footer -->
            <footer class="admin-footer">
                &copy; 2025 KlikCare Cibinong — Sistem Pakar Diagnosis Kerusakan Smartphone.
            </footer>
        </div>
    </div>

    <!-- Modal Detail Diagnosis -->
    <div id="diagnosisModal" class="modal-overlay">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title"><i class="bi bi-file-earmark-text"></i> Detail Riwayat Diagnosis</h3>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body" id="diagnosisModalBody">
                <div class="loading">Memuat data diagnosis</div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal()">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('adminSidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }

        function viewDiagnosis(id) {
            document.getElementById('diagnosisModal').classList.add('show');
            document.getElementById('diagnosisModalBody').innerHTML = '<div class="loading">Memuat data diagnosis</div>';
            
            fetch(`dashboard.php?action=get_diagnosis_detail&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayDiagnosisDetail(data.data);
                    } else {
                        document.getElementById('diagnosisModalBody').innerHTML = `
                            <div class="alert alert-error">
                                <i class="bi bi-exclamation-triangle"></i> ${data.message || 'Gagal memuat data diagnosis'}
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('diagnosisModalBody').innerHTML = `
                        <div class="alert alert-error">
                            <i class="bi bi-exclamation-triangle"></i> Terjadi kesalahan saat memuat data
                        </div>
                    `;
                });
        }
        
        function displayDiagnosisDetail(data) {
            const formatDate = (dateString) => {
                const date = new Date(dateString);
                return date.toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            };
            
            let html = `
                <div class="detail-section">
                    <h4>Informasi User</h4>
                    <div class="detail-item"><strong>Nama:</strong> ${data.nama_user}</div>
                    <div class="detail-item"><strong>Email:</strong> ${data.email || 'Tidak ada'}</div>
                    <div class="detail-item"><strong>Tanggal Diagnosis:</strong> ${formatDate(data.created_at)}</div>
                </div>
                
                <div class="detail-section">
                    <h4>Gejala yang Dipilih</h4>
                    <ul class="gejala-list">
            `;
            
            if (data.gejala_names && data.gejala_names.length > 0) {
                data.gejala_names.forEach(gejala => {
                    html += `<li>${gejala}</li>`;
                });
            } else {
                html += `<li style="color: #7f8c8d;">Tidak ada gejala yang dipilih</li>`;
            }
            
            html += `
                    </ul>
                </div>
                
                <div class="detail-section">
                    <h4>Hasil Diagnosis</h4>
            `;
            
            if (data.hasil_diagnosis && data.hasil_diagnosis.length > 0) {
                const diagnosisUtama = data.hasil_diagnosis[0];
                html += `
                    <div class="diagnosis-item">
                        <h5><i class="bi bi-check-circle-fill"></i> ${diagnosisUtama.nama_kerusakan}</h5>
                        <p><strong>Solusi:</strong> ${diagnosisUtama.solusi || 'Tidak ada solusi'}</p>
                    </div>
                `;
            } else {
                html += `<p style="color: #7f8c8d;">Tidak ada hasil diagnosis</p>`;
            }
            
            html += `</div>`;
            
            document.getElementById('diagnosisModalBody').innerHTML = html;
        }
        
        function closeModal() {
            document.getElementById('diagnosisModal').classList.remove('show');
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('diagnosisModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>