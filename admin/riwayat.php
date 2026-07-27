<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
$db = new Database();

$message = '';
$message_type = '';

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

// Handle delete diagnosis
if (isset($_POST['action']) && $_POST['action'] == 'delete' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $result = $db->query("DELETE FROM riwayat_diagnosis WHERE id = $id");
    
    if ($result) {
        $message = 'Riwayat diagnosis berhasil dihapus';
        $message_type = 'success';
    } else {
        $message = 'Gagal menghapus riwayat diagnosis';
        $message_type = 'error';
    }
}

// Handle delete all
if (isset($_POST['action']) && $_POST['action'] == 'delete_all') {
    $result = $db->query("DELETE FROM riwayat_diagnosis");
    
    if ($result) {
        $message = 'Semua riwayat diagnosis berhasil dihapus';
        $message_type = 'success';
    } else {
        $message = 'Gagal menghapus riwayat diagnosis';
        $message_type = 'error';
    }
}

// Pagination setup
$limit = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// Search functionality
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_condition = '';
if (!empty($search)) {
    $search_escaped = addslashes($search);
    $search_condition = "WHERE nama_user LIKE '%$search_escaped%' OR email LIKE '%$search_escaped%'";
}

// Get total records for pagination
$count_result = $db->query("SELECT COUNT(*) as total FROM riwayat_diagnosis $search_condition");
$total_records = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_records / $limit);

// Get diagnosis records
$riwayat_diagnosis = [];
$result = $db->query("SELECT * FROM riwayat_diagnosis $search_condition ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $riwayat_diagnosis[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Diagnosis - KlikCare Admin</title>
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
                    <a href="dashboard.php" class="menu-link">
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
                    <a href="riwayat.php" class="menu-link active">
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
                        <span class="current">Riwayat Diagnosis</span>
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
                        <h1 class="page-title">Riwayat Diagnosis</h1>
                        <p class="page-subtitle">Daftar seluruh transaksi diagnosis user pada sistem</p>
                    </div>
                    <?php if (!empty($riwayat_diagnosis)): ?>
                        <button class="btn btn-danger" onclick="confirmDeleteAll()">
                            <i class="bi bi-trash3-fill"></i> Hapus Semua Riwayat
                        </button>
                    <?php endif; ?>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <i class="bi bi-info-circle-fill"></i> <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <div class="search-box">
                            <form method="GET" class="d-flex gap-2">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Cari nama atau email..." 
                                       value="<?php echo htmlspecialchars($search); ?>">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
                                <?php if (!empty($search)): ?>
                                    <a href="riwayat.php" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i> Reset</a>
                                <?php endif; ?>
                            </form>
                        </div>
                        <span class="badge badge-warning">Total: <?php echo $total_records; ?> record</span>
                    </div>

                    <?php if (empty($riwayat_diagnosis)): ?>
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-inbox"></i></div>
                            <h4>Belum Ada Riwayat Diagnosis</h4>
                            <p><?php echo !empty($search) ? 'Tidak ada data yang sesuai dengan kata kunci pencarian.' : 'Belum ada data riwayat diagnosis yang tersimpan.'; ?></p>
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
                                        <th>Hasil Utama</th>
                                        <th style="width: 160px;" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($riwayat_diagnosis as $index => $riwayat): ?>
                                        <?php 
                                        $hasil_diagnosis = json_decode($riwayat['hasil_diagnosis'], true) ?: [];
                                        $diagnosis_utama = !empty($hasil_diagnosis) ? $hasil_diagnosis[0] : null;
                                        ?>
                                        <tr>
                                            <td><?php echo $offset + $index + 1; ?></td>
                                            <td><strong><?php echo htmlspecialchars($riwayat['nama_user']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($riwayat['email'] ?? '-'); ?></td>
                                            <td>
                                                <span class="badge badge-dark">
                                                    <i class="bi bi-calendar3"></i> <?php echo date('d/m/Y H:i', strtotime($riwayat['created_at'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($diagnosis_utama): ?>
                                                    <span class="badge badge-danger">
                                                        <?php echo htmlspecialchars($diagnosis_utama['nama_kerusakan']); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-light-primary" onclick="viewDiagnosis(<?php echo $riwayat['id']; ?>)">
                                                    <i class="bi bi-eye"></i> Detail
                                                </button>
                                                <button class="btn btn-sm btn-light-danger" onclick="confirmDelete(<?php echo $riwayat['id']; ?>, '<?php echo htmlspecialchars(addslashes($riwayat['nama_user'])); ?>')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <?php if ($total_pages > 1): ?>
                            <div class="card-footer">
                                <div class="pagination">
                                    <?php if ($page > 1): ?>
                                        <a href="?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                            <i class="bi bi-chevron-left"></i>
                                        </a>
                                    <?php endif; ?>

                                    <?php
                                    $start_page = max(1, $page - 2);
                                    $end_page = min($total_pages, $page + 2);
                                    for ($i = $start_page; $i <= $end_page; $i++):
                                    ?>
                                        <?php if ($i == $page): ?>
                                            <span class="active"><?php echo $i; ?></span>
                                        <?php else: ?>
                                            <a href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>"><?php echo $i; ?></a>
                                        <?php endif; ?>
                                    <?php endfor; ?>

                                    <?php if ($page < $total_pages): ?>
                                        <a href="?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                            <i class="bi bi-chevron-right"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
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

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="modal-overlay">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title"><i class="bi bi-exclamation-triangle-fill text-danger"></i> Konfirmasi Hapus</h3>
                <button class="modal-close" onclick="closeDeleteModal()">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="delete_id">
                    <p>Apakah Anda yakin ingin menghapus riwayat diagnosis dari <strong id="delete_name"></strong>?</p>
                    <p class="text-muted mt-2" style="font-size: 12px;">Aksi ini tidak dapat dibatalkan!</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>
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
            
            fetch(`riwayat.php?action=get_diagnosis_detail&id=${id}`)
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
        
        function confirmDelete(id, nama) {
            document.getElementById('delete_id').value = id;
            document.getElementById('delete_name').textContent = nama;
            document.getElementById('deleteModal').classList.add('show');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('show');
        }
        
        function confirmDeleteAll() {
            if (confirm('Apakah Anda yakin ingin menghapus SEMUA riwayat diagnosis?\n\nAksi ini tidak dapat dibatalkan!')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.style.display = 'none';
                
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'delete_all';
                
                form.appendChild(actionInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        window.onclick = function(event) {
            const diagnosisModal = document.getElementById('diagnosisModal');
            const deleteModal = document.getElementById('deleteModal');
            if (event.target == diagnosisModal) closeModal();
            if (event.target == deleteModal) closeDeleteModal();
        }

        setTimeout(function() {
            const alert = document.querySelector('.alert');
            if (alert) alert.style.display = 'none';
        }, 3000);
    </script>
</body>
</html>