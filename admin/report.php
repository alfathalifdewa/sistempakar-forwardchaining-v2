<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
$db = new Database();

// Handle AJAX requests
if (isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    switch ($_POST['action']) {
        case 'monthly_report':
            $month = intval($_POST['month']);
            $year = intval($_POST['year']);
            
            // Total diagnosis dalam bulan
            $result = $db->query("SELECT COUNT(*) as total FROM riwayat_diagnosis 
                                WHERE MONTH(created_at) = $month AND YEAR(created_at) = $year");
            $total_diagnosis = $result->fetch_assoc()['total'];
            
            // Kerusakan terbanyak
            $kerusakan_data = [];
            $result = $db->query("SELECT hasil_diagnosis FROM riwayat_diagnosis 
                                WHERE MONTH(created_at) = $month AND YEAR(created_at) = $year");
            
            $kerusakan_count = [];
            while ($row = $result->fetch_assoc()) {
                $hasil = json_decode($row['hasil_diagnosis'], true);
                if ($hasil && is_array($hasil) && !empty($hasil)) {
                    $nama = $hasil[0]['nama_kerusakan'] ?? 'Tidak Diketahui';
                    $kerusakan_count[$nama] = ($kerusakan_count[$nama] ?? 0) + 1;
                }
            }
            arsort($kerusakan_count);
            $kerusakan_data = array_slice($kerusakan_count, 0, 10, true);
            
            // Gejala terbanyak
            $gejala_data = [];
            $result = $db->query("SELECT gejala_terpilih FROM riwayat_diagnosis 
                                WHERE MONTH(created_at) = $month AND YEAR(created_at) = $year");
            
            $gejala_count = [];
            while ($row = $result->fetch_assoc()) {
                $gejala_list = json_decode($row['gejala_terpilih'], true);
                if ($gejala_list && is_array($gejala_list)) {
                    foreach ($gejala_list as $kode_gejala) {
                        $gejala_result = $db->query("SELECT nama_gejala FROM gejala WHERE kode_gejala = '" . addslashes($kode_gejala) . "'");
                        if ($gejala_result && $gejala_result->num_rows > 0) {
                            $nama_gejala = $gejala_result->fetch_assoc()['nama_gejala'];
                            $gejala_count[$nama_gejala] = ($gejala_count[$nama_gejala] ?? 0) + 1;
                        }
                    }
                }
            }
            arsort($gejala_count);
            $gejala_data = array_slice($gejala_count, 0, 10, true);
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'period' => date('F Y', mktime(0, 0, 0, $month, 1, $year)),
                    'total_diagnosis' => $total_diagnosis,
                    'kerusakan_data' => $kerusakan_data,
                    'gejala_data' => $gejala_data
                ]
            ]);
            break;
            
        case 'yearly_report':
            $year = intval($_POST['year']);
            
            // Total diagnosis dalam tahun
            $result = $db->query("SELECT COUNT(*) as total FROM riwayat_diagnosis 
                                WHERE YEAR(created_at) = $year");
            $total_diagnosis = $result->fetch_assoc()['total'];
            
            // Data per bulan
            $monthly_data = [];
            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            for ($m = 1; $m <= 12; $m++) {
                $result = $db->query("SELECT COUNT(*) as total FROM riwayat_diagnosis 
                                    WHERE MONTH(created_at) = $m AND YEAR(created_at) = $year");
                $monthly_data[$months[$m-1]] = $result->fetch_assoc()['total'];
            }
            
            // Kerusakan terbanyak tahun ini
            $kerusakan_data = [];
            $result = $db->query("SELECT hasil_diagnosis FROM riwayat_diagnosis 
                                WHERE YEAR(created_at) = $year");
            
            $kerusakan_count = [];
            while ($row = $result->fetch_assoc()) {
                $hasil = json_decode($row['hasil_diagnosis'], true);
                if ($hasil && is_array($hasil) && !empty($hasil)) {
                    $nama = $hasil[0]['nama_kerusakan'] ?? 'Tidak Diketahui';
                    $kerusakan_count[$nama] = ($kerusakan_count[$nama] ?? 0) + 1;
                }
            }
            arsort($kerusakan_count);
            $kerusakan_data = array_slice($kerusakan_count, 0, 10, true);
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'year' => $year,
                    'total_diagnosis' => $total_diagnosis,
                    'monthly_data' => $monthly_data,
                    'kerusakan_data' => $kerusakan_data
                ]
            ]);
            break;
    }
    exit;
}

$months = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];
$current_year = date('Y');
$current_month = date('n');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Diagnosis - KlikCare Admin</title>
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
                    <a href="riwayat.php" class="menu-link">
                        <i class="bi bi-clock-history menu-icon"></i>
                        <span>Riwayat Diagnosis</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="report.php" class="menu-link active">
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
                        <span class="current">Laporan</span>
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
                <div class="page-header no-print">
                    <div>
                        <h1 class="page-title">Laporan Rekapitulasi Diagnosis</h1>
                        <p class="page-subtitle">Generate dan cetak laporan bulanan maupun tahunan</p>
                    </div>
                </div>

                <div class="card no-print">
                    <div class="card-header">
                        <h3 class="card-title"><i class="bi bi-sliders"></i> Filter Laporan</h3>
                    </div>
                    <div class="card-body">
                        <div class="report-controls" style="padding: 0; background: transparent; border: none;">
                            <div class="form-group">
                                <label class="form-label">Jenis Laporan</label>
                                <select id="report-type" class="form-control">
                                    <option value="monthly">Laporan Bulanan</option>
                                    <option value="yearly">Laporan Tahunan</option>
                                </select>
                            </div>
                            
                            <div class="form-group" id="month-group">
                                <label class="form-label">Bulan</label>
                                <select id="report-month" class="form-control">
                                    <?php foreach ($months as $num => $name): ?>
                                        <option value="<?php echo $num; ?>" <?php echo ($num == $current_month) ? 'selected' : ''; ?>>
                                            <?php echo $name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Tahun</label>
                                <select id="report-year" class="form-control">
                                    <?php for ($y = $current_year; $y >= $current_year - 3; $y--): ?>
                                        <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            <button class="btn btn-primary" onclick="generateReport()">
                                <i class="bi bi-play-circle-fill"></i> Generate Laporan
                            </button>
                            <button class="btn btn-success" onclick="printReport()" style="display: none;" id="print-btn">
                                <i class="bi bi-printer-fill"></i> Cetak Laporan
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="report-header-section">
                            <h2>LAPORAN SISTEM DIAGNOSIS KERUSAKAN SMARTPHONE</h2>
                            <p>KlikCare Cibinong — Sistem Pakar Diagnosis Kerusakan Smartphone</p>
                        </div>

                        <div id="report-results">
                            <div class="empty-state">
                                <div class="empty-icon"><i class="bi bi-file-earmark-text"></i></div>
                                <h4>Silakan Pilihi Periode</h4>
                                <p>Pilih jenis dan periode laporan lalu klik "Generate Laporan".</p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <!-- Admin Footer -->
            <footer class="admin-footer no-print">
                &copy; 2025 KlikCare Cibinong — Sistem Pakar Diagnosis Kerusakan Smartphone.
            </footer>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('adminSidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }

        document.getElementById('report-type').addEventListener('change', function() {
            const monthGroup = document.getElementById('month-group');
            if (this.value === 'yearly') {
                monthGroup.style.display = 'none';
            } else {
                monthGroup.style.display = 'block';
            }
        });

        function generateReport() {
            const reportType = document.getElementById('report-type').value;
            const resultsDiv = document.getElementById('report-results');
            const printBtn = document.getElementById('print-btn');
            
            resultsDiv.innerHTML = '<div class="loading">Sedang memproses laporan</div>';
            printBtn.style.display = 'none';
            
            if (reportType === 'monthly') {
                generateMonthlyReport();
            } else {
                generateYearlyReport();
            }
        }

        function generateMonthlyReport() {
            const month = document.getElementById('report-month').value;
            const year = document.getElementById('report-year').value;
            
            fetch('report.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=monthly_report&month=${month}&year=${year}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayMonthlyReport(data.data);
                    document.getElementById('print-btn').style.display = 'inline-flex';
                } else {
                    document.getElementById('report-results').innerHTML = '<div class="empty-state"><h4>Gagal memuat laporan</h4></div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('report-results').innerHTML = '<div class="empty-state"><h4>Terjadi kesalahan</h4></div>';
            });
        }

        function generateYearlyReport() {
            const year = document.getElementById('report-year').value;
            
            fetch('report.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=yearly_report&year=${year}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayYearlyReport(data.data);
                    document.getElementById('print-btn').style.display = 'inline-flex';
                } else {
                    document.getElementById('report-results').innerHTML = '<div class="empty-state"><h4>Gagal memuat laporan</h4></div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('report-results').innerHTML = '<div class="empty-state"><h4>Terjadi kesalahan</h4></div>';
            });
        }

        function displayMonthlyReport(data) {
            const resultsDiv = document.getElementById('report-results');
            
            let html = `
                <div class="report-meta">
                    <strong>Laporan Bulanan:</strong> ${data.period} | <strong>Dicetak pada:</strong> ${new Date().toLocaleDateString('id-ID')}
                </div>
                
                <div style="margin-top: 20px;">
                    <div class="summary-info">
                        <div class="summary-item">
                            <strong>Periode Laporan:</strong> ${data.period}
                        </div>
                        <div class="summary-item">
                            <strong>Total Diagnosis:</strong> ${data.total_diagnosis} kasus
                        </div>
                        <div class="summary-item">
                            <strong>Jenis Kerusakan:</strong> ${Object.keys(data.kerusakan_data).length} jenis
                        </div>
                        <div class="summary-item">
                            <strong>Variasi Gejala:</strong> ${Object.keys(data.gejala_data).length} gejala
                        </div>
                    </div>
                    
                    <div class="report-section">
                        <h3>Kerusakan Paling Sering Didiagnosis</h3>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Jenis Kerusakan</th>
                                    <th style="width: 130px;">Jumlah Kasus</th>
                                    <th style="width: 110px;">Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
            `;
            
            if (Object.keys(data.kerusakan_data).length > 0) {
                let no = 1;
                for (const [nama, jumlah] of Object.entries(data.kerusakan_data)) {
                    const persentase = data.total_diagnosis > 0 ? ((jumlah / data.total_diagnosis) * 100).toFixed(1) : 0;
                    html += `
                        <tr>
                            <td class="text-center">${no}</td>
                            <td><strong>${nama}</strong></td>
                            <td class="text-center">${jumlah}</td>
                            <td class="text-center">${persentase}%</td>
                        </tr>
                    `;
                    no++;
                }
            } else {
                html += `
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            Tidak ada data kerusakan untuk periode ini
                        </td>
                    </tr>
                `;
            }
            
            html += `
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="report-section">
                        <h3>Gejala Paling Sering Dipilih</h3>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Gejala</th>
                                    <th style="width: 130px;">Frekuensi</th>
                                </tr>
                            </thead>
                            <tbody>
            `;
            
            if (Object.keys(data.gejala_data).length > 0) {
                let no = 1;
                for (const [nama, jumlah] of Object.entries(data.gejala_data)) {
                    html += `
                        <tr>
                            <td class="text-center">${no}</td>
                            <td>${nama}</td>
                            <td class="text-center">${jumlah}</td>
                        </tr>
                    `;
                    no++;
                }
            } else {
                html += `
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Tidak ada data gejala untuk periode ini
                        </td>
                    </tr>
                `;
            }
            
            html += `
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="report-signature">
                    <p>Cibinong, ${new Date().toLocaleDateString('id-ID')}</p>
                    <div class="signature-space"></div>
                    <p><strong>KlikCare Cibinong</strong></p>
                </div>
            `;
            
            resultsDiv.innerHTML = html;
        }

        function displayYearlyReport(data) {
            const resultsDiv = document.getElementById('report-results');
            
            let html = `
                <div class="report-meta">
                    <strong>Laporan Tahunan:</strong> ${data.year} | <strong>Dicetak pada:</strong> ${new Date().toLocaleDateString('id-ID')}
                </div>
                
                <div style="margin-top: 20px;">
                    <div class="summary-info">
                        <div class="summary-item">
                            <strong>Tahun Laporan:</strong> ${data.year}
                        </div>
                        <div class="summary-item">
                            <strong>Total Diagnosis:</strong> ${data.total_diagnosis} kasus
                        </div>
                        <div class="summary-item">
                            <strong>Rata-rata per Bulan:</strong> ${Math.round(data.total_diagnosis / 12)} kasus
                        </div>
                        <div class="summary-item">
                            <strong>Jenis Kerusakan:</strong> ${Object.keys(data.kerusakan_data).length} jenis
                        </div>
                    </div>
                    
                    <div class="report-section">
                        <h3>Statistik Diagnosis per Bulan</h3>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Bulan</th>
                                    <th style="width: 160px;">Jumlah Diagnosis</th>
                                </tr>
                            </thead>
                            <tbody>
            `;
            
            for (const [bulan, jumlah] of Object.entries(data.monthly_data)) {
                html += `
                    <tr>
                        <td><strong>${bulan}</strong></td>
                        <td class="text-center">${jumlah}</td>
                    </tr>
                `;
            }
            
            html += `
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="report-section">
                        <h3>Kerusakan Terbanyak Tahun ${data.year}</h3>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Jenis Kerusakan</th>
                                    <th style="width: 130px;">Jumlah Kasus</th>
                                    <th style="width: 110px;">Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
            `;
            
            if (Object.keys(data.kerusakan_data).length > 0) {
                let no = 1;
                for (const [nama, jumlah] of Object.entries(data.kerusakan_data)) {
                    const persentase = data.total_diagnosis > 0 ? ((jumlah / data.total_diagnosis) * 100).toFixed(1) : 0;
                    html += `
                        <tr>
                            <td class="text-center">${no}</td>
                            <td><strong>${nama}</strong></td>
                            <td class="text-center">${jumlah}</td>
                            <td class="text-center">${persentase}%</td>
                        </tr>
                    `;
                    no++;
                }
            } else {
                html += `
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            Tidak ada data kerusakan untuk tahun ini
                        </td>
                    </tr>
                `;
            }
            
            html += `
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="report-signature">
                    <p>Cibinong, ${new Date().toLocaleDateString('id-ID')}</p>
                    <div class="signature-space"></div>
                    <p><strong>KlikCare Cibinong</strong></p>
                </div>
            `;
            
            resultsDiv.innerHTML = html;
        }

        function printReport() {
            window.print();
        }

        window.addEventListener('load', function() {
            generateReport();
        });
    </script>
</body>
</html>