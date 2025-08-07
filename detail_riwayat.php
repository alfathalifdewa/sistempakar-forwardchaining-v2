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
    <link rel="stylesheet" href="assets/css/style.css">
     <style>
    /* Additional styles for detail page */
    .breadcrumb {
        margin-top: 10px;
        font-size: 14px;
        color: rgba(255, 255, 255, 0.8);
    }
    
    .breadcrumb a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
    }
    
    .breadcrumb a:hover {
        color: white;
    }
    
    .detail-container {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    
    .btn-back {
        display: inline-flex;
        align-items: center;
        padding: 10px 20px;
        background: #6c757d;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: background 0.3s;
    }
    
    .btn-back:hover {
        background: #545b62;
        color: white;
    }
    
    .btn-print {
        padding: 10px 20px;
        background: #17a2b8;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background 0.3s;
    }
    
    .btn-print:hover {
        background: #138496;
    }
    
    .detail-card {
        background: white;
        padding: 30px;
        margin-bottom: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .detail-card h3 {
        color: #2c3e50;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e9ecef;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }
    
    .info-item {
        display: flex;
        flex-direction: column;
    }
    
    .info-item label {
        font-weight: 600;
        color: #6c757d;
        margin-bottom: 5px;
        font-size: 14px;
    }
    
    .info-item value {
        color: #2c3e50;
        font-size: 16px;
    }
    
    .diagnosis-result {
        text-align: center;
        padding: 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
    }
    
    .result-header h4 {
        font-size: 24px;
        margin-bottom: 10px;
    }
    
    .result-description {
        opacity: 0.9;
        line-height: 1.6;
    }
    
    .symptoms-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 15px;
    }
    
    .symptom-item {
        display: flex;
        align-items: center;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        border-left: 4px solid #007bff;
    }
    
    .symptom-number {
        background: #007bff;
        color: white;
        width: 25px;
        height: 25px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: bold;
        margin-right: 15px;
        flex-shrink: 0;
    }
    
    .symptom-text {
        flex: 1;
        color: #2c3e50;
    }
    
    .solution-content, .notes-content {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        border-left: 4px solid #28a745;
    }
    
    .solution-text, .notes-content p {
        line-height: 1.8;
        color: #2c3e50;
        margin: 0;
    }
    
    .process-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }
    
    .process-item {
        display: flex;
        flex-direction: column;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
    }
    
    .process-item label {
        font-weight: 600;
        color: #6c757d;
        margin-bottom: 5px;
        font-size: 14px;
    }
    
    .process-item value {
        color: #2c3e50;
        font-size: 16px;
        font-weight: 500;
    }
    
    .detail-actions-bottom {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-top: 30px;
        padding-top: 30px;
        border-top: 1px solid #e9ecef;
    }
    
    .btn-secondary {
        padding: 12px 30px;
        background: #6c757d;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: all 0.3s;
    }
    
    .btn-secondary:hover {
        background: #545b62;
        color: white;
    }
    
    .btn-primary {
        padding: 12px 30px;
        background: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: all 0.3s;
    }
    
    .btn-primary:hover {
        background: #0056b3;
        color: white;
    }
    
    .error-state {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 400px;
    }
    
    .error-card {
        text-align: center;
        padding: 40px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .error-card h3 {
        color: #dc3545;
        margin-bottom: 15px;
    }
    
    .error-card p {
        color: #6c757d;
        margin-bottom: 25px;
        line-height: 1.6;
    }
    
    .no-data {
        text-align: center;
        color: #6c757d;
        font-style: italic;
        padding: 20px;
    }
    
    .badge {
        padding: 5px 12px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .badge-success {
        background: #d4edda;
        color: #155724;
    }
    
    @media print {
        .header, .footer, .detail-header, .detail-actions-bottom {
            display: none !important;
        }
        
        .detail-card {
            box-shadow: none;
            border: 1px solid #ddd;
            page-break-inside: avoid;
        }
    }
    
    @media (max-width: 768px) {
        .detail-header {
            flex-direction: column;
            gap: 15px;
            align-items: stretch;
        }
        
        .info-grid {
            grid-template-columns: 1fr;
        }
        
        .symptoms-grid {
            grid-template-columns: 1fr;
        }
        
        .process-info {
            grid-template-columns: 1fr;
        }
        
        .detail-actions-bottom {
            flex-direction: column;
        }
    }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">KlikCare Cibinong</div>
                <nav>
                    <ul class="nav">
                        <li><a href="index.php">Beranda</a></li>
                        <li><a href="riwayat.php" class="active">Riwayat</a></li>
                        <li><a href="admin/login.php">Admin</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Detail Riwayat Diagnosis</h1>
            <p>Informasi lengkap hasil diagnosis kerusakan smartphone</p>
            <div class="breadcrumb">
                <a href="riwayat.php">Riwayat</a> > Detail Diagnosis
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
                        <h3>Data Tidak Ditemukan</h3>
                        <p><?php echo htmlspecialchars($error_message); ?></p>
                        <a href="riwayat.php" class="btn-back">Kembali ke Riwayat</a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Detail Content -->
                <div class="detail-container">
                    <!-- Back Button -->
                    <div class="detail-header">
                        <a href="riwayat.php" class="btn-back">← Kembali ke Riwayat</a>
                        <div class="detail-actions">
                            <button onclick="window.print()" class="btn-print">Print</button>
                        </div>
                    </div>

                    <!-- Patient Information -->
                    <div class="detail-card">
                        <h3>Informasi Pasien</h3>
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
                                <label>Status</label>
                                <value><span class="badge badge-success">Selesai</span></value>
                            </div>
                        </div>
                    </div>

                    <!-- Diagnosis Result -->
                    <div class="detail-card">
                        <h3>Hasil Diagnosis</h3>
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
                        <h3>Gejala yang Dipilih</h3>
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
                        <h3>Solusi & Rekomendasi</h3>
                        <div class="solution-content">
                            <div class="solution-text">
                                <?php echo nl2br(htmlspecialchars($riwayat_detail['solusi'])); ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Processing Information -->
                    <div class="detail-card">
                        <h3>Informasi Proses Diagnosis</h3>
                        <div class="process-info">
                            <div class="process-item">
                                <label>Metode Diagnosis</label>
                                <value>Forward Chaining (Sistem Pakar)</value>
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
                                <label>ID Diagnosis</label>
                                <value>#<?php echo str_pad($id, 6, '0', STR_PAD_LEFT); ?></value>
                            </div>
                        </div>
                    </div>

                    <!-- Notes (if any) -->
                    <?php if (!empty($riwayat_detail['catatan'])): ?>
                    <div class="detail-card">
                        <h3>Catatan Tambahan</h3>
                        <div class="notes-content">
                            <p><?php echo nl2br(htmlspecialchars($riwayat_detail['catatan'])); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Action Buttons -->
                    <div class="detail-actions-bottom">
                        <a href="riwayat.php" class="btn-secondary">Kembali ke Riwayat</a>
                        <a href="index.php" class="btn-primary">Diagnosis Baru</a>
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
                    <p>Sistem Pakar Diagnosis Kerusakan Smartphone yang mudah dan terpercaya</p>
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