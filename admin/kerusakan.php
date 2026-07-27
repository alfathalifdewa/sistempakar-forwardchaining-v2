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

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $kode_kerusakan = trim($_POST['kode_kerusakan']);
                $nama_kerusakan = trim($_POST['nama_kerusakan']);
                $solusi = trim($_POST['solusi']);
                
                if (!empty($kode_kerusakan) && !empty($nama_kerusakan) && !empty($solusi)) {
                    $stmt_check = $db->prepare("SELECT kode_kerusakan FROM kerusakan WHERE kode_kerusakan = ?");
                    $stmt_check->bind_param("s", $kode_kerusakan);
                    $stmt_check->execute();
                    $result_check = $stmt_check->get_result();
                    
                    if ($result_check->num_rows == 0) {
                        $stmt = $db->prepare("INSERT INTO kerusakan (kode_kerusakan, nama_kerusakan, solusi) VALUES (?, ?, ?)");
                        $stmt->bind_param("sss", $kode_kerusakan, $nama_kerusakan, $solusi);
                        
                        if ($stmt->execute()) {
                            $message = "Data kerusakan berhasil ditambahkan";
                            $message_type = "success";
                        } else {
                            $message = "Gagal menambahkan data kerusakan";
                            $message_type = "error";
                        }
                        $stmt->close();
                    } else {
                        $message = "Kode kerusakan sudah ada";
                        $message_type = "warning";
                    }
                    $stmt_check->close();
                } else {
                    $message = "Semua field harus diisi";
                    $message_type = "warning";
                }
                break;
                
            case 'edit':
                $id = $_POST['id'];
                $kode_kerusakan = trim($_POST['kode_kerusakan']);
                $nama_kerusakan = trim($_POST['nama_kerusakan']);
                $solusi = trim($_POST['solusi']);
                
                if (!empty($kode_kerusakan) && !empty($nama_kerusakan) && !empty($solusi)) {
                    $stmt_check = $db->prepare("SELECT id FROM kerusakan WHERE kode_kerusakan = ? AND id != ?");
                    $stmt_check->bind_param("si", $kode_kerusakan, $id);
                    $stmt_check->execute();
                    $result_check = $stmt_check->get_result();
                    
                    if ($result_check->num_rows == 0) {
                        $stmt = $db->prepare("UPDATE kerusakan SET kode_kerusakan = ?, nama_kerusakan = ?, solusi = ? WHERE id = ?");
                        $stmt->bind_param("sssi", $kode_kerusakan, $nama_kerusakan, $solusi, $id);
                        
                        if ($stmt->execute()) {
                            $message = "Data kerusakan berhasil diupdate";
                            $message_type = "success";
                        } else {
                            $message = "Gagal mengupdate data kerusakan";
                            $message_type = "error";
                        }
                        $stmt->close();
                    } else {
                        $message = "Kode kerusakan sudah ada";
                        $message_type = "warning";
                    }
                    $stmt_check->close();
                } else {
                    $message = "Semua field harus diisi";
                    $message_type = "warning";
                }
                break;
                
            case 'delete':
                $id = $_POST['id'];
                
                $stmt_check = $db->prepare("SELECT id FROM aturan WHERE kode_kerusakan = (SELECT kode_kerusakan FROM kerusakan WHERE id = ?)");
                $stmt_check->bind_param("i", $id);
                $stmt_check->execute();
                $result_check = $stmt_check->get_result();
                
                if ($result_check->num_rows == 0) {
                    $stmt_delete = $db->prepare("DELETE FROM kerusakan WHERE id = ?");
                    $stmt_delete->bind_param("i", $id);
                    
                    if ($stmt_delete->execute()) {
                        $message = "Data kerusakan berhasil dihapus";
                        $message_type = "success";
                    } else {
                        $message = "Gagal menghapus data kerusakan";
                        $message_type = "error";
                    }
                    $stmt_delete->close();
                } else {
                    $message = "Data kerusakan tidak dapat dihapus karena masih digunakan dalam aturan diagnosis";
                    $message_type = "warning";
                }
                $stmt_check->close();
                break;
        }
    }
}

// Get all kerusakan data
$kerusakan_list = [];
$result = $db->query("SELECT * FROM kerusakan ORDER BY kode_kerusakan");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $kerusakan_list[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kerusakan - KlikCare Admin</title>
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
                    <a href="kerusakan.php" class="menu-link active">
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
                        <span class="current">Data Kerusakan</span>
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
                        <h1 class="page-title">Kelola Data Kerusakan</h1>
                        <p class="page-subtitle">Daftar jenis kerusakan smartphone dan rekomendasi solusinya</p>
                    </div>
                    <button class="btn btn-primary" onclick="openAddModal()">
                        <i class="bi bi-plus-lg"></i> Tambah Kerusakan
                    </button>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <i class="bi bi-info-circle-fill"></i> <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="bi bi-wrench-gap-fill"></i> Daftar Kerusakan</h3>
                        <span class="badge badge-danger">Total: <?php echo count($kerusakan_list); ?></span>
                    </div>

                    <?php if (empty($kerusakan_list)): ?>
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-inbox"></i></div>
                            <h4>Belum Ada Data Kerusakan</h4>
                            <p>Klik tombol "Tambah Kerusakan" untuk menambahkan data baru.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th style="width: 60px;">No</th>
                                        <th style="width: 120px;">Kode</th>
                                        <th style="width: 220px;">Nama Kerusakan</th>
                                        <th>Solusi & Perbaikan</th>
                                        <th style="width: 160px;" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($kerusakan_list as $index => $kerusakan): ?>
                                        <tr>
                                            <td><?php echo $index + 1; ?></td>
                                            <td>
                                                <span class="badge badge-danger"><?php echo $kerusakan['kode_kerusakan']; ?></span>
                                            </td>
                                            <td><strong><?php echo htmlspecialchars($kerusakan['nama_kerusakan']); ?></strong></td>
                                            <td>
                                                <div style="max-width: 400px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                    <?php echo htmlspecialchars($kerusakan['solusi']); ?>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-light-primary" onclick="editKerusakan(<?php echo htmlspecialchars(json_encode($kerusakan)); ?>)">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </button>
                                                <button class="btn btn-sm btn-light-danger" onclick="deleteKerusakan(<?php echo $kerusakan['id']; ?>, '<?php echo htmlspecialchars(addslashes($kerusakan['nama_kerusakan'])); ?>')">
                                                    <i class="bi bi-trash"></i> Hapus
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

    <!-- Modal Tambah Kerusakan -->
    <div id="addKerusakanModal" class="modal-overlay">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Kerusakan Baru</h3>
                <button class="modal-close" onclick="closeModal('addKerusakanModal')">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <div class="form-group">
                        <label class="form-label">Kode Kerusakan</label>
                        <input type="text" class="form-control" name="kode_kerusakan" required placeholder="Contoh: K001">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Kerusakan</label>
                        <input type="text" class="form-control" name="nama_kerusakan" required placeholder="Contoh: Layar Retak">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Solusi</label>
                        <textarea class="form-control" name="solusi" required placeholder="Masukkan solusi untuk kerusakan ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addKerusakanModal')">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah Kerusakan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Kerusakan -->
    <div id="editKerusakanModal" class="modal-overlay">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title">Edit Kerusakan</h3>
                <button class="modal-close" onclick="closeModal('editKerusakanModal')">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="form-group">
                        <label class="form-label">Kode Kerusakan</label>
                        <input type="text" class="form-control" id="edit_kode_kerusakan" name="kode_kerusakan" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Kerusakan</label>
                        <input type="text" class="form-control" id="edit_nama_kerusakan" name="nama_kerusakan" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Solusi</label>
                        <textarea class="form-control" id="edit_solusi" name="solusi" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('editKerusakanModal')">Batal</button>
                    <button type="submit" class="btn btn-primary">Update Kerusakan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Delete -->
    <div id="deleteModal" class="modal-overlay">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title"><i class="bi bi-exclamation-triangle-fill text-danger"></i> Konfirmasi Hapus</h3>
                <button class="modal-close" onclick="closeModal('deleteModal')">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="delete_id">
                    <p>Apakah Anda yakin ingin menghapus kerusakan <strong id="delete_name"></strong>?</p>
                    <p class="text-muted mt-2" style="font-size: 12px;">Aksi ini tidak dapat dibatalkan!</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('deleteModal')">Batal</button>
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

        function openAddModal() {
            document.getElementById('addKerusakanModal').classList.add('show');
        }

        function editKerusakan(kerusakan) {
            document.getElementById('edit_id').value = kerusakan.id;
            document.getElementById('edit_kode_kerusakan').value = kerusakan.kode_kerusakan;
            document.getElementById('edit_nama_kerusakan').value = kerusakan.nama_kerusakan;
            document.getElementById('edit_solusi').value = kerusakan.solusi;
            document.getElementById('editKerusakanModal').classList.add('show');
        }

        function deleteKerusakan(id, nama) {
            document.getElementById('delete_id').value = id;
            document.getElementById('delete_name').textContent = nama;
            document.getElementById('deleteModal').classList.add('show');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('show');
        }

        window.onclick = function(event) {
            const modals = document.querySelectorAll('.modal-overlay');
            modals.forEach(modal => {
                if (event.target == modal) {
                    modal.classList.remove('show');
                }
            });
        }

        setTimeout(function() {
            const alert = document.querySelector('.alert');
            if (alert) alert.style.display = 'none';
        }, 3000);
    </script>
</body>
</html>