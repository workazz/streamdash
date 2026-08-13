<?php
// modules/reports/export_excel.php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

// Cek autentikasi dan otorisasi role OWNER
if (!isLoggedIn() || !hasRole('OWNER')) {
    header('HTTP/1.0 403 Forbidden');
    exit('Akses ditolak. Fitur ini khusus untuk Owner.');
}

$workspace_id = $_SESSION['workspace_id'];
$pdo = Database::getConnection();

// Ambil seluruh data order untuk ekspor
$sql = "SELECT o.*, u.name as creator_name, s.name as service_name 
        FROM orders o
        LEFT JOIN users u ON o.created_by_user_id = u.id
        LEFT JOIN services s ON o.service_id = s.id
        WHERE o.workspace_id = :workspace_id
        ORDER BY o.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':workspace_id' => $workspace_id]);
$orders = $stmt->fetchAll();

// Nama file ekspor dinamis dengan timestamp
$filename = "laporan_penjualan_" . date('Ymd_His') . ".csv";

// Header HTTP untuk pemicu download file CSV/Excel
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$output = fopen('php://output', 'w');

// Masukkan UTF-8 BOM agar Excel membaca simbol/karakter khusus pada Nickname MLBB secara presisi
fputs($output, "\xEF\xBB\xBF");

// Header Kolom Tabel Excel
fputcsv($output, [
    'No. Invoice',
    'ID MLBB',
    'Nickname MLBB',
    'Layanan',
    'Harga (Rp)',
    'Status',
    'Dibuat Oleh',
    'Tanggal Order'
]);

// Isi Baris Data Order
foreach ($orders as $order) {
    fputcsv($output, [
        $order['invoice_number'],
        "" . $order['mlbb_id'], // Trik petik tunggal agar Excel membaca ID MLBB sebagai teks (mencegah format eksponensial/scientific)
        $order['nickname'],
        $order['service_name'] ?? 'Custom Service',
        $order['price'],
        ucfirst($order['status']),
        $order['creator_name'] ?? 'System',
        date('d/m/Y H:i', strtotime($order['created_at']))
    ]);
}

fclose($output);
exit;