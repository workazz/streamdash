<?php
// modules/reports/export_pdf.php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

// Pastikan autoloader Composer tersedia
$autoloadPath = __DIR__ . '/../../vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    die('Library Dompdf tidak ditemukan. Silakan jalankan `composer install` terlebih dahulu.');
}
require_once $autoloadPath;

use Dompdf\Dompdf;
use Dompdf\Options;

// Cek autentikasi dan otorisasi
if (!isLoggedIn() || !hasRole('OWNER')) {
    header('HTTP/1.0 403 Forbidden');
    exit('Akses ditolak. Fitur ini khusus untuk Owner.');
}

$workspace_id = $_SESSION['workspace_id'];
$pdo = Database::getConnection();

// Ambil info workspace
$stmtWorkspace = $pdo->prepare("SELECT name FROM workspaces WHERE id = :id LIMIT 1");
$stmtWorkspace->execute([':id' => $workspace_id]);
$workspace = $stmtWorkspace->fetch();
$workspaceName = $workspace['name'] ?? 'StreamDash Workspace';

// Ambil data pesanan
$sql = "SELECT o.*, u.name as creator_name, s.name as service_name 
        FROM orders o
        LEFT JOIN users u ON o.created_by_user_id = u.id
        LEFT JOIN services s ON o.service_id = s.id
        WHERE o.workspace_id = :workspace_id
        ORDER BY o.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':workspace_id' => $workspace_id]);
$orders = $stmt->fetchAll();

// Hitung Ringkasan
$totalOrders = count($orders);
$totalRevenue = 0;
foreach ($orders as $o) {
    if ($o['status'] === 'completed') {
        $totalRevenue += (float)$o['price'];
    }
}

// Konfigurasi Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'Helvetica');

$dompdf = new Dompdf($options);

// Template HTML & CSS untuk PDF
ob_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - <?= htmlspecialchars($workspaceName) ?></title>
    <style>
        @page {
            margin: 15mm 15mm 15mm 15mm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 10px;
            color: #1e293b;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header table {
            width: 100%;
        }
        .brand-title {
            font-size: 18px;
            font-weight: bold;
            color: #4f46e5;
            text-transform: uppercase;
        }
        .doc-title {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
        }
        .meta-text {
            font-size: 9px;
            color: #64748b;
        }
        .summary-box {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }
        .summary-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 8px 12px;
            border-radius: 4px;
        }
        .summary-label {
            font-size: 8px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: bold;
        }
        .summary-value {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 2px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        table.data-table th {
            background-color: #4f46e5;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 7px 6px;
            text-align: left;
        }
        table.data-table td {
            padding: 6px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 9px;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-completed { background-color: #dcfce7; color: #166534; }
        .badge-pending { background-color: #fef3c7; color: #92400e; }
        .badge-processing { background-color: #e0f2fe; color: #075985; }
        .badge-cancelled { background-color: #ffe4e6; color: #991b1b; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 8px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <!-- Header / Kop -->
    <div class="header">
        <table>
            <tr>
                <td>
                    <div class="brand-title">StreamDash</div>
                    <div class="doc-title">Laporan Transaksi & Penjualan</div>
                    <div class="meta-text">Workspace: <strong><?= htmlspecialchars($workspaceName) ?></strong></div>
                </td>
                <td class="text-right" style="vertical-align: top;">
                    <div class="meta-text">Dicetak Pada: <strong><?= date('d/m/Y H:i') ?> WIB</strong></div>
                    <div class="meta-text">Oleh: <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Owner') ?></strong></div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Ringkasan Statistik -->
    <table class="summary-box">
        <tr>
            <td style="width: 48%; padding-right: 2%;">
                <div class="summary-card">
                    <div class="summary-label">Total Pesanan</div>
                    <div class="summary-value"><?= number_format($totalOrders) ?> Transaction</div>
                </div>
            </td>
            <td style="width: 48%; padding-left: 2%;">
                <div class="summary-card">
                    <div class="summary-label">Total Pendapatan (Completed)</div>
                    <div class="summary-value" style="color: #4f46e5;">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Tabel Data Order -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 12%;">No. Invoice</th>
                <th style="width: 10%;">MLBB ID</th>
                <th style="width: 14%;">Nickname</th>
                <th style="width: 16%;">Layanan</th>
                <th style="width: 12%;" class="text-right">Harga</th>
                <th style="width: 10%;" class="text-center">Status</th>
                <th style="width: 12%;">Dibuat Oleh</th>
                <th style="width: 14%;" class="text-center">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($orders) > 0): ?>
                <?php foreach ($orders as $order): ?>
                    <?php
                    $badgeClass = match($order['status']) {
                        'completed'  => 'badge-completed',
                        'pending'    => 'badge-pending',
                        'processing' => 'badge-processing',
                        'cancelled'  => 'badge-cancelled',
                        default      => '',
                    };
                    ?>
                    <tr>
                        <td style="font-weight: bold;"><?= htmlspecialchars($order['invoice_number']) ?></td>
                        <td><?= htmlspecialchars($order['mlbb_id']) ?></td>
                        <td><?= htmlspecialchars($order['nickname']) ?></td>
                        <td><?= htmlspecialchars($order['service_name'] ?? '-') ?></td>
                        <td class="text-right" style="font-weight: bold;">Rp <?= number_format($order['price'], 0, ',', '.') ?></td>
                        <td class="text-center">
                            <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($order['status']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($order['creator_name'] ?? '-') ?></td>
                        <td class="text-center"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center" style="padding: 15px; color: #94a3b8;">
                        Tidak ada data pesanan ditemukan.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Footer Laporan -->
    <div class="footer">
        <table style="width: 100%;">
            <tr>
                <td>Laporan Otomatis StreamDash - Rahasia & Khusus Penggunaan Internal</td>
                <td class="text-right">Halaman 1</td>
            </tr>
        </table>
    </div>

</body>
</html>
<?php
$html = ob_get_clean();

// Render PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

// Output nama file dinamis
$filename = 'laporan_penjualan_' . date('Ymd_His') . '.pdf';
$dompdf->stream($filename, ['Attachment' => false]); // Set true untuk otomatis download
exit;