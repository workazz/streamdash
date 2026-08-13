<?php
// modules/orders/delete.php
require_once __DIR__ . '/../../includes/header.php';
// Tidak perlu sidebar karena hanya proses

$workspace_id = $_SESSION['workspace_id'];
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$pdo = Database::getConnection();

$id = $_GET['id'] ?? 0;
if (!$id) redirect(base_url('modules/orders/index.php'), 'ID order tidak valid.', 'error');

// Ambil data order untuk cek kepemilikan
$sqlOrder = "SELECT * FROM orders WHERE id = :id AND workspace_id = :workspace_id";
$stmt = $pdo->prepare($sqlOrder);
$stmt->execute([':id' => $id, ':workspace_id' => $workspace_id]);
$order = $stmt->fetch();
if (!$order) redirect(base_url('modules/orders/index.php'), 'Order tidak ditemukan.', 'error');

// Otorisasi: hanya OWNER atau pembuat order yang bisa hapus
if ($role !== 'OWNER' && $user_id != $order['created_by_user_id']) {
    redirect(base_url('modules/orders/index.php'), 'Anda tidak memiliki izin untuk menghapus order ini.', 'error');
}

// Proses hapus
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        redirect(base_url('modules/orders/index.php'), 'Invalid CSRF token.', 'error');
    }

    $sqlDelete = "DELETE FROM orders WHERE id = :id AND workspace_id = :workspace_id";
    $stmt = $pdo->prepare($sqlDelete);
    $stmt->execute([':id' => $id, ':workspace_id' => $workspace_id]);

    logActivity($pdo, $workspace_id, $user_id, "Deleted order {$order['invoice_number']}.");
    redirect(base_url('modules/orders/index.php'), 'Order berhasil dihapus.', 'success');
}

// Tampilkan konfirmasi
?>
<div class="max-w-md mx-auto mt-10 card p-6 rounded">
    <h2 class="text-xl font-bold text-red-600 mb-4">Konfirmasi Hapus Order</h2>
    <p>Apakah Anda yakin ingin menghapus order dengan invoice <strong><?= e($order['invoice_number']) ?></strong> untuk <strong><?= e($order['nickname']) ?></strong>?</p>
    <p class="text-sm text-gray-500 mt-2">Tindakan ini tidak dapat dibatalkan.</p>
    <form method="POST" action="" class="mt-4 flex gap-4">
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Ya, Hapus</button>
        <a href="<?= base_url('modules/orders/index.php') ?>" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Batal</a>
    </form>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>