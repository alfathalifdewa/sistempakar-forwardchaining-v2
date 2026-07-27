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
                $kode_gejala = trim($_POST['kode_gejala']);
                $nama_gejala = trim($_POST['nama_gejala']);
                
                if (!empty($kode_gejala) && !empty($nama_gejala)) {
                    $stmt_check = $db->prepare("SELECT kode_gejala FROM gejala WHERE kode_gejala = ?");
                    $stmt_check->bind_param("s", $kode_gejala);
                    $stmt_check->execute();
                    $result_check = $stmt_check->get_result();
                    
                    if ($result_check->num_rows == 0) {
                        $stmt = $db->prepare("INSERT INTO gejala (kode_gejala, nama_gejala) VALUES (?, ?)");
                        $stmt->bind_param("ss", $kode_gejala, $nama_gejala);
                        
                        if ($stmt->execute()) {
                            $message = "Data gejala berhasil ditambahkan";
                            $message_type = "success";
                        } else {
                            $message = "Gagal menambahkan data gejala";
                            $message_type = "error";
                        }
                        $stmt->close();
                    } else {
                        $message = "Kode gejala sudah ada";
                        $message_type = "warning";
                    }
                    $stmt_check->close();
                } else {
                    $message = "Semua field harus diisi";
                    $message_type = "warning";
                }
                break;

            case 'edit':
                $id = (int)$_POST['id'];
                $kode_gejala = trim($_POST['kode_gejala']);
                $nama_gejala = trim($_POST['nama_gejala']);
                
                if (!empty($kode_gejala) && !empty($nama_gejala) && $id > 0) {
                    $stmt_check = $db->prepare("SELECT id FROM gejala WHERE kode_gejala = ? AND id != ?");
                    $stmt_check->bind_param("si", $kode_gejala, $id);
                    $stmt_check->execute();
                    $result_check = $stmt_check->get_result();
                    
                    if ($result_check->num_rows == 0) {
                        $stmt = $db->prepare("UPDATE gejala SET kode_gejala = ?, nama_gejala = ? WHERE id = ?");
                        $stmt->bind_param("ssi", $kode_gejala, $nama_gejala, $id);
                        
                        if ($stmt->execute()) {
                            $message = "Data gejala berhasil diupdate";
                            $message_type = "success";
                        } else {
                            $message = "Gagal mengupdate data gejala";
                            $message_type = "error";
                        }
                        $stmt->close();
                    } else {
                        $message = "Kode gejala sudah ada";
                        $message_type = "warning";
                    }
                    $stmt_check->close();
                } else {
                    $message = "Kode gejala dan nama gejala harus diisi";
                    $message_type = "warning";
                }
                break;
                
            case 'delete':
                $id = (int)$_POST['id'];
                if ($id > 0) {
                    $stmt_check = $db->prepare("SELECT id FROM aturan WHERE kode_gejala = (SELECT kode_gejala FROM gejala WHERE id = ?)");
                    $stmt_check->bind_param("i", $id);
                    $stmt_check->execute();
                    $result_check = $stmt_check->get_result();
                    
                    if ($result_check->num_rows == 0) {
                        $stmt = $db->prepare("DELETE FROM gejala WHERE id = ?");
                        $stmt->bind_param("i", $id);
                        
                        if ($stmt->execute()) {
                            $message = "Data gejala berhasil dihapus";
                            $message_type = "success";
                        } else {
                            $message = "Gagal menghapus data gejala";
                            $message_type = "error";
                        }
                        $stmt->close();
                    } else {
                        $message = "Data gejala tidak dapat dihapus karena masih digunakan dalam aturan diagnosis";
                        $message_type = "warning";
                    }
                    $stmt_check->close();
                }
                break;
        }
    }
}

$gejala_list = [];
$result = $db->query("SELECT * FROM gejala ORDER BY kode_gejala");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $gejala_list[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Gejala - KlikCare Admin</title>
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
                    <a href="gejala.php" class="menu-link active">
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
                        <span class="current">Data Gejala</span>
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
                        <h1 class="page-title">Kelola Data Gejala</h1>
                        <p class="page-subtitle">Daftar seluruh gejala kerusakan smartphone pada sistem</p>
                    </div>
                    <button class="btn btn-primary" onclick="openAddModal()">
                        <i class="bi bi-plus-lg"></i> Tambah Gejala
                    </button>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <i class="bi bi-info-circle-fill"></i> <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="bi bi-thermometer-half"></i> Daftar Gejala</h3>
                        <span class="badge badge-primary">Total: <?php echo count($gejala_list); ?></span>
                    </div>

                    <?php if (empty($gejala_list)): ?>
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-inbox"></i></div>
                            <h4>Belum Ada Data Gejala</h4>
                            <p>Klik tombol "Tambah Gejala" untuk menambahkan data baru.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th style="width: 60px;">No</th>
                                        <th style="width: 120px;">Kode</th>
                                        <th>Nama Gejala</th>
                                        <th style="width: 160px;" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($gejala_list as $index => $gejala): ?>
                                        <tr>
                                            <td><?php echo $index + 1; ?></td>
                                            <td>
                                                <span class="badge badge-primary"><?php echo $gejala['kode_gejala']; ?></span>
                                            </td>
                                            <td><?php echo htmlspecialchars($gejala['nama_gejala']); ?></td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-light-primary" onclick="editGejala(<?php echo $gejala['id']; ?>, '<?php echo addslashes($gejala['kode_gejala']); ?>', '<?php echo addslashes($gejala['nama_gejala']); ?>')">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </button>
                                                <button class="btn btn-sm btn-light-danger" onclick="deleteGejala(<?php echo $gejala['id']; ?>, '<?php echo addslashes($gejala['nama_gejala']); ?>')">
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

    <!-- Modal Tambah/Edit -->
    <div id="gejalaModal" class="modal-overlay">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Tambah Gejala Baru</h3>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST" id="gejalaForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="gejalaId">
                    <div class="form-group">
                        <label for="kode_gejala" class="form-label">Kode Gejala</label>
                        <input type="text" class="form-control" id="kode_gejala" name="kode_gejala" required placeholder="Contoh: G001">
                    </div>
                    <div class="form-group">
                        <label for="nama_gejala" class="form-label">Nama Gejala</label>
                        <input type="text" class="form-control" id="nama_gejala" name="nama_gejala" required placeholder="Contoh: Tidak bisa dinyalakan">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">Tambah Gejala</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Delete -->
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
                    <p>Apakah Anda yakin ingin menghapus gejala <strong id="delete_name"></strong>?</p>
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

        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Tambah Gejala Baru';
            document.getElementById('formAction').value = 'add';
            document.getElementById('submitBtn').textContent = 'Tambah Gejala';
            document.getElementById('gejalaForm').reset();
            document.getElementById('gejalaId').value = '';
            document.getElementById('gejalaModal').classList.add('show');
        }

        function editGejala(id, kode, nama) {
            document.getElementById('modalTitle').textContent = 'Edit Gejala';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('submitBtn').textContent = 'Update Gejala';
            document.getElementById('gejalaId').value = id;
            document.getElementById('kode_gejala').value = kode;
            document.getElementById('nama_gejala').value = nama;
            document.getElementById('gejalaModal').classList.add('show');
        }

        function deleteGejala(id, nama) {
            document.getElementById('delete_id').value = id;
            document.getElementById('delete_name').textContent = nama;
            document.getElementById('deleteModal').classList.add('show');
        }

        function closeModal() {
            document.getElementById('gejalaModal').classList.remove('show');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('show');
        }

        window.onclick = function(event) {
            const modal = document.getElementById('gejalaModal');
            const deleteModal = document.getElementById('deleteModal');
            if (event.target == modal) closeModal();
            if (event.target == deleteModal) closeDeleteModal();
        }

        setTimeout(function() {
            const alert = document.querySelector('.alert');
            if (alert) alert.style.display = 'none';
        }, 3000);
    </script>
</body>
</html>