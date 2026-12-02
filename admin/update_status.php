<?php
require_once __DIR__ . '/../config/auth_guard.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

$id     = (int) ($_POST['id'] ?? 0);
$action = $_POST['action'] ?? 'update';

if ($id <= 0) {
    set_flash('error', 'ID pendaftar tidak valid.');
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

if ($action === 'delete') {
    $del = $pdo->prepare('DELETE FROM pendaftaran WHERE id = ?');
    $del->execute([$id]);
    set_flash('success', 'Data pendaftaran berhasil dihapus.');
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

$status  = $_POST['status_pendaftaran'] ?? '';
$catatan = trim($_POST['catatan_admin'] ?? '');
$allowed = ['Menunggu Verifikasi', 'Terverifikasi', 'Diterima', 'Perlu Perbaikan', 'Ditolak'];

if (!in_array($status, $allowed, true)) {
    set_flash('error', 'Status pendaftaran tidak valid.');
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

$upd = $pdo->prepare('UPDATE pendaftaran SET status_pendaftaran = ?, catatan_admin = ? WHERE id = ?');
$upd->execute([$status, $catatan !== '' ? $catatan : null, $id]);

set_flash('success', 'Status pendaftaran berhasil diperbarui menjadi "' . $status . '".');
header('Location: ' . BASE_URL . '/admin/dashboard.php');
exit;
