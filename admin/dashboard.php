<?php
require_once __DIR__ . '/../config/auth_guard.php';
require_role('admin');

$keyword = trim($_GET['q'] ?? '');
$status_filter = trim($_GET['status'] ?? '');

$sql = 'SELECT p.*, u.nama_lengkap, u.email
        FROM pendaftaran p
        INNER JOIN users u ON p.user_id = u.id
        WHERE 1=1';
$params = [];

if ($keyword !== '') {
    $sql .= ' AND (u.nama_lengkap LIKE ? OR p.no_pendaftaran LIKE ? OR p.nisn LIKE ? OR p.asal_sekolah LIKE ?)';
    $like = '%' . $keyword . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if ($status_filter !== '') {
    $sql .= ' AND p.status_pendaftaran = ?';
    $params[] = $status_filter;
}

$sql .= ' ORDER BY p.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pendaftar_list = $stmt->fetchAll();

// Ringkasan statistik
$total_pendaftar = (int) $pdo->query('SELECT COUNT(*) FROM pendaftaran')->fetchColumn();
$total_menunggu  = (int) $pdo->query("SELECT COUNT(*) FROM pendaftaran WHERE status_pendaftaran = 'Menunggu Verifikasi'")->fetchColumn();
$total_diterima  = (int) $pdo->query("SELECT COUNT(*) FROM pendaftaran WHERE status_pendaftaran IN ('Terverifikasi', 'Diterima')")->fetchColumn();

$page_title = 'Dashboard Admin PPDB';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<main class="flex-1 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
  <!-- Header -->
  <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
      <h1 class="text-2xl font-bold text-gray-900">Manajemen Data Pendaftar PPDB</h1>
      <p class="text-sm text-gray-600">Verifikasi data calon siswa, perbarui status kelulusan, dan cetak rekapitulasi.</p>
    </div>
    <a href="<?= BASE_URL ?>/admin/cetak_rekap.php"
       class="px-4 py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold shadow">
      Cetak Laporan Rekap
    </a>
  </div>

  <!-- Kartu Statistik -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-5 rounded-xl border border-emerald-100 shadow-sm">
      <p class="text-xs font-medium text-gray-500 uppercase">Total Pendaftar</p>
      <p class="text-2xl font-bold text-gray-900 mt-1"><?= $total_pendaftar ?> Siswa</p>
    </div>
    <div class="bg-white p-5 rounded-xl border border-emerald-100 shadow-sm">
      <p class="text-xs font-medium text-gray-500 uppercase">Menunggu Verifikasi</p>
      <p class="text-2xl font-bold text-amber-600 mt-1"><?= $total_menunggu ?> Siswa</p>
    </div>
    <div class="bg-white p-5 rounded-xl border border-emerald-100 shadow-sm">
      <p class="text-xs font-medium text-gray-500 uppercase">Terverifikasi / Diterima</p>
      <p class="text-2xl font-bold text-emerald-700 mt-1"><?= $total_diterima ?> Siswa</p>
    </div>
  </div>

  <!-- Filter & Pencarian -->
  <form method="GET" action="" class="bg-white p-4 rounded-xl border border-emerald-100 shadow-sm mb-6 flex flex-col sm:flex-row gap-3">
    <input type="text" name="q" value="<?= e($keyword) ?>"
           placeholder="Cari nama, no. pendaftaran, NISN, atau asal sekolah..."
           class="flex-1 px-3.5 py-2 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
    <select name="status"
            class="px-3.5 py-2 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
      <option value="">Semua Status</option>
      <?php
        $statuses = ['Menunggu Verifikasi', 'Terverifikasi', 'Diterima', 'Perlu Perbaikan', 'Ditolak'];
        foreach ($statuses as $st):
      ?>
        <option value="<?= e($st) ?>" <?= $status_filter === $st ? 'selected' : '' ?>><?= e($st) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit"
            class="px-5 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold cursor-pointer">
      Filter
    </button>
    <?php if ($keyword !== '' || $status_filter !== ''): ?>
      <a href="<?= BASE_URL ?>/admin/dashboard.php"
         class="px-4 py-2 rounded-lg border border-gray-300 text-gray-600 text-sm font-medium text-center hover:bg-gray-50">
        Reset
      </a>
    <?php endif; ?>
  </form>

  <!-- Tabel Data Pendaftar -->
  <div class="bg-white rounded-2xl shadow-sm border border-emerald-100 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-sm">
        <thead>
          <tr class="bg-emerald-700 text-white text-xs uppercase">
            <th class="py-3.5 px-4">No. Daftar</th>
            <th class="py-3.5 px-4">Calon Siswa</th>
            <th class="py-3.5 px-4">Asal Sekolah &amp; Jurusan</th>
            <th class="py-3.5 px-4">Status</th>
            <th class="py-3.5 px-4">Verifikasi / Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php if (empty($pendaftar_list)): ?>
            <tr>
              <td colspan="5" class="py-8 text-center text-gray-500 text-sm">
                Belum ada data pendaftar yang sesuai filter.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($pendaftar_list as $row): ?>
              <tr class="hover:bg-emerald-50/40 align-top">
                <td class="py-3.5 px-4 font-bold text-emerald-800 whitespace-nowrap">
                  <?= e($row['no_pendaftaran']) ?>
                  <span class="block text-[11px] font-normal text-gray-400">NISN: <?= e($row['nisn']) ?></span>
                </td>
                <td class="py-3.5 px-4">
                  <p class="font-semibold text-gray-900"><?= e($row['nama_lengkap']) ?></p>
                  <p class="text-xs text-gray-500"><?= e($row['email']) ?> &bull; <?= e($row['no_hp']) ?></p>
                </td>
                <td class="py-3.5 px-4">
                  <p class="font-medium text-gray-800"><?= e($row['asal_sekolah']) ?></p>
                  <p class="text-xs text-emerald-700"><?= e($row['jurusan_pilihan']) ?></p>
                </td>
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <?php
                    $badge = match ($row['status_pendaftaran']) {
                        'Diterima', 'Terverifikasi' => 'bg-emerald-100 text-emerald-800',
                        'Perlu Perbaikan'           => 'bg-amber-100 text-amber-800',
                        'Ditolak'                   => 'bg-red-100 text-red-800',
                        default                     => 'bg-gray-100 text-gray-700',
                    };
                  ?>
                  <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold <?= $badge ?>">
                    <?= e($row['status_pendaftaran']) ?>
                  </span>
                </td>
                <td class="py-3.5 px-4">
                  <form method="POST" action="<?= BASE_URL ?>/admin/update_status.php" class="flex flex-wrap items-center gap-2">
                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                    <select name="status_pendaftaran"
                            class="px-2.5 py-1.5 text-xs rounded-lg border border-gray-300 focus:ring-1 focus:ring-emerald-600">
                      <?php foreach ($statuses as $st): ?>
                        <option value="<?= e($st) ?>" <?= $row['status_pendaftaran'] === $st ? 'selected' : '' ?>>
                          <?= e($st) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <input type="text" name="catatan_admin" value="<?= e($row['catatan_admin'] ?? '') ?>"
                           placeholder="Catatan (opsional)"
                           class="px-2.5 py-1.5 text-xs rounded-lg border border-gray-300 w-36">
                    <button type="submit" name="action" value="update"
                            class="px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold cursor-pointer">
                      Simpan
                    </button>
                    <a href="<?= BASE_URL ?>/siswa/cetak_bukti.php?id=<?= (int) $row['id'] ?>"
                       class="px-2.5 py-1.5 rounded-lg border border-emerald-600 text-emerald-700 hover:bg-emerald-50 text-xs font-semibold">
                      Bukti
                    </a>
                    <button type="submit" name="action" value="delete"
                            onclick="return confirm('Hapus data pendaftaran <?= e($row['nama_lengkap']) ?>?')"
                            class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 text-xs font-semibold cursor-pointer">
                      Hapus
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
