<?php
// Ensure this file is only accessed from riwayat.php
if (!isset($report_data) || !isset($report_type)) {
    die('Akses tidak diizinkan');
}

// Set content type for proper printing
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $report_data['title']; ?> - KlikCare</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', serif;
            line-height: 1.6;
            color: #000;
            background: #fff;
            padding: 20px;
            font-size: 12pt;
        }

        .report-container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
        }

        .header h1 {
            font-size: 18pt;
            font-weight: bold;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .header h2 {
            font-size: 14pt;
            font-weight: normal;
            margin-bottom: 20px;
        }

        .header p {
            font-size: 10pt;
            margin-bottom: 5px;
        }

        .report-info {
            margin-bottom: 30px;
        }

        .report-info table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-info td {
            padding: 8px 0;
            vertical-align: top;
        }

        .report-info td:first-child {
            width: 150px;
            font-weight: bold;
        }

        .content-section {
            margin-bottom: 30px;
        }

        .content-section h3 {
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 15px;
            border-bottom: 1px solid #000;
            padding-bottom: 5px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .data-table th,
        .data-table td {
            padding: 8px 12px;
            text-align: left;
            border: 1px solid #000;
        }

        .data-table th {
            background: #f5f5f5;
            font-weight: bold;
            text-align: center;
        }

        .data-table .number {
            text-align: center;
        }

        .data-table .right {
            text-align: right;
        }

        .summary {
            margin-bottom: 30px;
            text-align: justify;
        }

        .summary p {
            margin-bottom: 10px;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 20px;
        }

        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            margin-bottom: 30px;
        }

        .signature-box {
            text-align: center;
            width: 200px;
        }

        .signature-box p {
            margin-bottom: 80px;
        }

        .signature-line {
            border-top: 1px solid #000;
            padding-top: 5px;
            font-weight: bold;
        }

        .print-button {
            background: #000;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .print-button:hover {
            background: #333;
        }

        /* Print styles */
        @media print {
            body {
                padding: 0;
            }

            .print-button {
                display: none;
            }

            .data-table th {
                background: #f5f5f5 !important;
                -webkit-print-color-adjust: exact;
            }
        }

        @page {
            size: A4;
            margin: 2cm;
        }
    </style>
</head>
<body>
    <div class="report-container">
        <!-- Print Button -->
        <div style="text-align: center; margin-bottom: 20px;">
            <button class="print-button" onclick="window.print()">Cetak Laporan</button>
        </div>

        <!-- Header -->
        <div class="header">
            <h1>KlikCare Diagnostic System</h1>
            <h2><?php echo $report_data['title']; ?></h2>
            <p>Jl. Teknologi No. 123, Jakarta 12345</p>
            <p>Telp: (021) 1234-5678 | Email: info@klikcare.com</p>
        </div>

        <!-- Report Information -->
        <div class="report-info">
            <table>
                <tr>
                    <td>Tanggal Pembuatan</td>
                    <td>: <?php echo date('d F Y'); ?></td>
                </tr>
                <tr>
                    <td>Periode Data</td>
                    <td>: <?php echo isset($report_data['period']) ? $report_data['period'] : 'Semua Periode'; ?></td>
                </tr>
                <tr>
                    <td>Total Data</td>
                    <td>: <?php echo count($report_data['data']); ?> record</td>
                </tr>
            </table>
        </div>

        <!-- Summary -->
        <div class="content-section">
            <h3>Ringkasan</h3>
            <div class="summary">
                <?php if ($report_type == 'top_diagnosis'): ?>
                    <p>Laporan ini menyajikan analisis distribusi diagnosis kerusakan dalam sistem KlikCare. 
                    Terdapat <?php echo count($report_data['data']); ?> kategori diagnosis yang telah teridentifikasi 
                    dengan total <?php echo array_sum(array_column($report_data['data'], 'total')); ?> kasus diagnosis.</p>
                    
                    <?php if (!empty($report_data['data'])): ?>
                        <p>Diagnosis yang paling dominan adalah "<?php echo $report_data['data'][0]['diagnosis']; ?>" 
                        dengan <?php echo $report_data['data'][0]['total']; ?> kasus atau sekitar 
                        <?php echo round(($report_data['data'][0]['total'] / array_sum(array_column($report_data['data'], 'total'))) * 100, 1); ?>% 
                        dari total keseluruhan kasus.</p>
                    <?php endif; ?>
                <?php else: ?>
                    <p>Laporan ini menyajikan analisis temporal distribusi diagnosis kerusakan dalam sistem KlikCare. 
                    Analisis mencakup <?php echo count($report_data['data']); ?> periode waktu dengan total 
                    <?php echo array_sum(array_column($report_data['data'], 'total')); ?> diagnosis yang telah diproses.</p>
                    
                    <?php if (!empty($report_data['data'])): ?>
                        <p>Periode dengan aktivitas tertinggi adalah "<?php echo $report_data['data'][0]['period']; ?>" 
                        dengan <?php echo $report_data['data'][0]['total']; ?> kasus diagnosis.</p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Data Table -->
        <div class="content-section">
            <h3>Data Lengkap</h3>
            
            <?php if (empty($report_data['data'])): ?>
                <p style="text-align: center; font-style: italic;">Tidak ada data yang tersedia untuk ditampilkan.</p>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No.</th>
                            <?php if ($report_type == 'top_diagnosis'): ?>
                                <th>Diagnosis</th>
                                <th style="width: 100px;">Jumlah</th>
                                <th style="width: 100px;">Persentase</th>
                            <?php else: ?>
                                <th>Periode</th>
                                <th style="width: 100px;">Jumlah</th>
                                <th style="width: 100px;">Persentase</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total_all = array_sum(array_column($report_data['data'], 'total'));
                        foreach ($report_data['data'] as $index => $item): 
                            $percentage = $total_all > 0 ? round(($item['total'] / $total_all) * 100, 1) : 0;
                        ?>
                            <tr>
                                <td class="number"><?php echo $index + 1; ?></td>
                                <?php if ($report_type == 'top_diagnosis'): ?>
                                    <td><?php echo htmlspecialchars($item['diagnosis']); ?></td>
                                <?php else: ?>
                                    <td><?php echo htmlspecialchars($item['period']); ?></td>
                                <?php endif; ?>
                                <td class="right"><?php echo number_format($item['total']); ?></td>
                                <td class="right"><?php echo $percentage; ?>%</td>
                            </tr>
                        <?php endforeach; ?>
                        <tr style="font-weight: bold; background: #f5f5f5;">
                            <td colspan="2" style="text-align: center;">TOTAL</td>
                            <td class="right"><?php echo number_format($total_all); ?></td>
                            <td class="right">100.0%</td>
                        </tr>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p style="font-size: 10pt; margin-top: 20px;">
                Dicetak pada: <?php echo date('d F Y, H:i:s'); ?> WIB
            </p>
            <p style="font-size: 10pt;">
                © <?php echo date('Y'); ?> KlikCare Diagnostic System
            </p>
        </div>
    </div>

    <script>
        // Keyboard shortcuts
        document.addEventListener('keydown', function(event) {
            // Ctrl+P to print
            if (event.ctrlKey && event.key === 'p') {
                event.preventDefault();
                window.print();
            }
            
            // ESC to close
            if (event.key === 'Escape') {
                window.close();
            }
        });

        // Set document title for printing
        window.addEventListener('beforeprint', function() {
            document.title = 'Laporan_<?php echo str_replace(' ', '_', $report_data['title']); ?>_<?php echo date('d-m-Y'); ?>';
        });
    </script>
</body>
</html>