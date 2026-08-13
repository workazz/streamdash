<?php
// modules/moderators/delete.php
require_once __DIR__ . '/../../includes/header.php';

if (!hasRole('OWNER')) redirect(base_url('modules/dashboard/index.php'), 'Akses ditolak.', 'error');

$workspace_id = $_SESSION['workspace_id'];
$user_id = $_SESSION['user_id'];
$pdo = Database::getConnection();

$id = $_GET['id'] ?? 0;
if (!$id) redirect(base_url('modules/moderators/index.php'), 'ID moderator tidak valid.', 'error');

$sql = "SELECT * FROM users WHERE id = :id AND workspace_id = :workspace_id AND role = 'MODERATOR'";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id, ':workspace_id' => $workspace_id]);
$mod = $stmt->fetch();
if (!$mod) redirect(base_url('modules/moderators/index.php'), 'Moderator tidak ditemukan.', 'error');

// Cek apakah moderator ini pernah membuat order (optional: boleh dihapus jika tidak ada order)
$checkOrder = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE created_by_user_id = :user_id AND workspace_id = :workspace_id");
$checkOrder->execute([':user_id' => $id, ':workspace_id' => $workspace_id]);
$orderCount = $checkOrder->fetchColumn();
if ($orderCount > 0) {
    redirect(base_url('modules/moderators/index.php'), 'Moderator ini masih memiliki order, tidak dapat dihapus.', 'error');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        redirect(base_url('modules/moderators/index.php'), 'Invalid CSRF token.', 'error');
    }
    $sqlDelete = "DELETE FROM users WHERE id = :id AND workspace_id = :workspace_id AND role = 'MODERATOR'";
    $stmt = $pdo->prepare($sqlDelete);
    $stmt->execute([':id' => $id, ':workspace_id' => $workspace_id]);
    logActivity($pdo, $workspace_id, $user_id, "Deleted moderator {$mod['username']}.");
    redirect(base_url('modules/moderators/index.php'), 'Moderator berhasil dihapus.', 'success');
}
?>

<div class="max-w-md mx-auto mt-10 card p-6 rounded">
    <h2 class="text-xl font-bold text-red-600 mb-4">Konfirmasi Hapus Moderator</h2>
    <p>Apakah Anda yakin ingin menghapus moderator <strong><?= e($mod['username']) ?></strong> (<?= e($mod['name']) ?>)?</p>
    <p class="text-sm text-gray-500 mt-2">Tindakan ini tidak dapat dibatalkan.</p>
    <form method="POST" action="" class="mt-4 flex gap-4">
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Ya, Hapus</button>
        <a href="<?= base_url('modules/moderators/index.php') ?>" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Batal</a>
    </form>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>