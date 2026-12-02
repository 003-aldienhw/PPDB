<?php
require_once __DIR__ . '/../config/auth_guard.php';
require_role('admin');

$stmt = $pdo->query(
    'SELECT p.no_pendaftaran, p.nisn, u.nama_lengkap, p.jenis_kelamin,
            p.asal_sekolah, p.jurusan_pilihan, p.no_hp, p.status_pendaftaran
     FROM pendaftaran p
     INNER JOIN users u ON p.user_id = u.id
     ORDER BY p.no_pendaftaran ASC'
);
$rows = $stmt->fetchAll();

$page_title = 'Rekap Laporan Pendaftar PPDB';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<main class="flex-1 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
  <div class="no-print flex justify-between items-center mb-5">
    <a href="<?= BASE_URL ?>/admin/dashboard.php"
       class="px-4 py-2 rounded-lg bg-white border border-gray-300 text-gray-700 text-xs font-semibold hover:bg-gray-50">
      &larr; Kembali ke Data Pendaftar
    </a>
    <button onclick="window.print()"
            class="px-5 py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold shadow cursor-pointer">
      Cetak Laporan Rekap
    </button>
  </div>

  <div class="print-area bg-white rounded-2xl shadow-sm border border-emerald-200 p-6 sm:p-8">
    <div class="border-b-2 border-emerald-700 pb-4 mb-6 flex justify-between items-end">
      <div>
        <p class="text-xs font-semibold uppercase text-emerald-700">Laporan Rekapitulasi PPDB</p>
        <h1 class="text-xl font-bold text-gray-900">SMK LETRIS PAMULANG</h1>
        <p class="text-xs text-gray-500">Tahun Ajaran <?= date('Y') ?>/<?= date('Y') + 1 ?></p>
      </div>
      <p class="text-xs text-gray-500">Dicetak pada: <?= date('d/m/Y H:i') ?></p>
    </div>

    <table class="w-full text-xs border-collapse border border-gray-300">
      <thead>
        <tr class="bg-emerald-700 text-white">
          <th class="border border-emerald-800 py-2 px-2.5 text-center">No</th>
          <th class="border border-emerald-800 py-2 px-2.5 text-left">No. Daftar</th>
          <th class="border border-emerald-800 py-2 px-2.5 text-left">NISN</th>
          <th class="border border-emerald-800 py-2 px-2.5 text-left">Nama Lengkap</th>
          <th class="border border-emerald-800 py-2 px-2.5 text-left">L/P</th>
          <th class="border border-emerald-800 py-2 px-2.5 text-left">Asal Sekolah</th>
          <th class="border border-emerald-800 py-2 px-2.5 text-left">Jurusan Pilihan</th>
          <th class="border border-emerald-800 py-2 px-2.5 text-left">Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
          <tr>
            <td colspan="8" class="border border-gray-300 py-6 text-center text-gray-500">Belum ada data pendaftar.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($rows as $i => $r): ?>
            <tr class="<?= $i % 2 === 1 ? 'bg-emerald-50/40' : '' ?>">
              <td class="border border-gray-300 py-2 px-2.5 text-center"><?= $i + 1 ?></td>
              <td class="border border-gray-300 py-2 px-2.5 font-semibold"><?= e($r['no_pendaftaran']) ?></td>
              <td class="border border-gray-300 py-2 px-2.5"><?= e($r['nisn']) ?></td>
              <td class="border border-gray-300 py-2 px-2.5 font-medium"><?= e($r['nama_lengkap']) ?></td>
              <td class="border border-gray-300 py-2 px-2.5"><?= $r['jenis_kelamin'] === 'Laki-laki' ? 'L' : 'P' ?></td>
              <td class="border border-gray-300 py-2 px-2.5"><?= e($r['asal_sekolah']) ?></td>
              <td class="border border-gray-300 py-2 px-2.5"><?= e($r['jurusan_pilihan']) ?></td>
              <td class="border border-gray-300 py-2 px-2.5 font-semibold"><?= e($r['status_pendaftaran']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="mt-8 flex justify-end text-xs text-gray-700">
      <div class="text-center">
        <p>Pamulang, <?= date('d M Y') ?></p>
        <p class="font-semibold mt-1">Ketua Panitia PPDB</p>
        <div class="h-14"></div>
        <p class="font-bold underline">Panitia PPDB SMK Letris</p>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
