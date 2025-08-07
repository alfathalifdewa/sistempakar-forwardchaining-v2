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
    <link rel="stylesheet" href="../assets/css/adminstyle.css">
    <link rel="stylesheet" href="../assets/css/report.css">

</head>
<body>
    <div class="header no-print">
        <div class="header-content">
            <div class="logo">KlikCare Admin</div>
            <div class="user-info">
                <span class="user-name">Selamat datang, <?php echo $_SESSION['admin_nama']; ?></span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="main-wrapper">
            <div class="sidebar no-print">
                <h3>Menu Admin</h3>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="gejala.php">Data Gejala</a></li>
                    <li><a href="kerusakan.php">Data Kerusakan</a></li>
                    <li><a href="aturan.php">Aturan Diagnosis</a></li>
                    <li><a href="riwayat.php">Riwayat Diagnosis</a></li>
                    <li><a href="report.php" class="active">Laporan</a></li>
                </ul>
            </div>

            <div class="main-content">
                <div class="page-header no-print">
                    <h1 class="page-title">Laporan Diagnosis</h1>
                </div>

                <div class="report-container">
                    <div class="report-header">
                        <h2>LAPORAN SISTEM DIAGNOSIS KERUSAKAN SMARTPHONE</h2>
                        <p>KlikCare Cibinong - Sistem Pakar Diagnosis Kerusakan Smartphone</p>
                    </div>

                    <div class="report-controls no-print">
                        <div class="form-group">
                            <label>Jenis Laporan:</label>
                            <select id="report-type">
                                <option value="monthly">Laporan Bulanan</option>
                                <option value="yearly">Laporan Tahunan</option>
                            </select>
                        </div>
                        
                        <div class="form-group" id="month-group">
                            <label>Bulan:</label>
                            <select id="report-month">
                                <?php foreach ($months as $num => $name): ?>
                                    <option value="<?php echo $num; ?>" <?php echo ($num == $current_month) ? 'selected' : ''; ?>>
                                        <?php echo $name; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Tahun:</label>
                            <select id="report-year">
                                <?php for ($y = $current_year; $y >= $current_year - 3; $y--): ?>
                                    <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        
                        <button class="btn-generate" onclick="generateReport()">Generate Laporan</button>
                        <button class="btn-print" onclick="printReport()" style="display: none;" id="print-btn">Cetak Laporan</button>
                    </div>

                    <div id="report-results">
                        <div class="no-data">
                            Silakan pilih periode laporan dan klik "Generate Laporan"
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle month field based on report type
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
            
            resultsDiv.innerHTML = '<div class="loading">Sedang memproses laporan...</div>';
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
                    document.getElementById('print-btn').style.display = 'inline-block';
                } else {
                    document.getElementById('report-results').innerHTML = '<div class="no-data">Gagal memuat laporan</div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('report-results').innerHTML = '<div class="no-data">Terjadi kesalahan</div>';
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
                    document.getElementById('print-btn').style.display = 'inline-block';
                } else {
                    document.getElementById('report-results').innerHTML = '<div class="no-data">Gagal memuat laporan</div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('report-results').innerHTML = '<div class="no-data">Terjadi kesalahan</div>';
            });
        }

        function displayMonthlyReport(data) {
            const resultsDiv = document.getElementById('report-results');
            
            let html = `
                <div class="report-meta">
                    Laporan Bulanan - ${data.period}<br>
                    Dicetak pada: ${new Date().toLocaleDateString('id-ID')}
                </div>
                
                <div class="report-content">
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
                                    <th width="50">No</th>
                                    <th>Jenis Kerusakan</th>
                                    <th width="120">Jumlah Kasus</th>
                                    <th width="100">Persentase</th>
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
                            <td>${no}</td>
                            <td>${nama}</td>
                            <td>${jumlah}</td>
                            <td>${persentase}%</td>
                        </tr>
                    `;
                    no++;
                }
            } else {
                html += `
                    <tr>
                        <td colspan="4" style="text-align: center; color: #666;">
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
                                    <th width="50">No</th>
                                    <th>Gejala</th>
                                    <th width="120">Frekuensi</th>
                                </tr>
                            </thead>
                            <tbody>
            `;
            
            if (Object.keys(data.gejala_data).length > 0) {
                let no = 1;
                for (const [nama, jumlah] of Object.entries(data.gejala_data)) {
                    html += `
                        <tr>
                            <td>${no}</td>
                            <td>${nama}</td>
                            <td>${jumlah}</td>
                        </tr>
                    `;
                    no++;
                }
            } else {
                html += `
                    <tr>
                        <td colspan="3" style="text-align: center; color: #666;">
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
                    <p>KlikCare Cibinong</p>
                </div>
            `;
            
            resultsDiv.innerHTML = html;
        }

        function displayYearlyReport(data) {
            const resultsDiv = document.getElementById('report-results');
            
            let html = `
                <div class="report-meta">
                    Laporan Tahunan - ${data.year}<br>
                    Dicetak pada: ${new Date().toLocaleDateString('id-ID')}
                </div>
                
                <div class="report-content">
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
                                    <th width="150">Jumlah Diagnosis</th>
                                </tr>
                            </thead>
                            <tbody>
            `;
            
            for (const [bulan, jumlah] of Object.entries(data.monthly_data)) {
                html += `
                    <tr>
                        <td>${bulan}</td>
                        <td>${jumlah}</td>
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
                                    <th width="50">No</th>
                                    <th>Jenis Kerusakan</th>
                                    <th width="120">Jumlah Kasus</th>
                                    <th width="100">Persentase</th>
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
                            <td>${no}</td>
                            <td>${nama}</td>
                            <td>${jumlah}</td>
                            <td>${persentase}%</td>
                        </tr>
                    `;
                    no++;
                }
            } else {
                html += `
                    <tr>
                        <td colspan="4" style="text-align: center; color: #666;">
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
                    <p>KlikCare Cibinong</p>
                </div>
            `;
            
            resultsDiv.innerHTML = html;
        }

        function printReport() {
            window.print();
        }

        // Auto generate current month report on page load
        window.addEventListener('load', function() {
            generateReport();
        });
    </script>
</body>
</html>