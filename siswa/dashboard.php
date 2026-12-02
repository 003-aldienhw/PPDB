<?php
require_once __DIR__ . '/../config/auth_guard.php';
require_role('siswa');

$user_id = $_SESSION['user_id'];

// Query JOIN antara users dan pendaftaran
$stmt = $pdo->prepare(
    'SELECT u.nama_lengkap, u.email, p.*
     FROM users u
     LEFT JOIN pendaftaran p ON p.user_id = u.id
     WHERE u.id = ? LIMIT 1'
);
$stmt->execute([$user_id]);
$data = $stmt->fetch();

$sudah_daftar = !empty($data['no_pendaftaran']);

$page_title = 'Dashboard Calon Siswa';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<main class="flex-1 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
  <!-- Header Sambutan -->
  <div class="bg-white rounded-2xl shadow-sm border border-emerald-100 p-6 sm:p-8 mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
      <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 mb-2">
        Portal Calon Peserta Didik
      </span>
      <h1 class="text-2xl font-bold text-gray-900">Halo, <?= e($data['nama_lengkap']) ?>!</h1>
      <p class="text-sm text-gray-600 mt-1">
        Pantau status pendaftaran dan kelola formulir PPDB Anda melalui halaman ini.
      </p>
    </div>

    <div class="flex flex-wrap gap-3">
      <a href="<?= BASE_URL ?>/siswa/form_pendaftaran.php"
         class="px-4 py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold shadow-sm transition">
        <?= $sudah_daftar ? 'Edit Formulir PPDB' : 'Isi Formulir PPDB' ?>
      </a>
      <?php if ($sudah_daftar): ?>
        <a href="<?= BASE_URL ?>/siswa/cetak_bukti.php"
           class="px-4 py-2.5 rounded-lg bg-white hover:bg-emerald-50 text-emerald-800 border border-emerald-600 text-sm font-semibold transition">
          Cetak Bukti Pendaftaran
        </a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Kartu Ringkasan Status -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
    <div class="bg-white rounded-xl p-5 border border-emerald-100 shadow-sm">
      <p class="text-xs font-medium text-gray-500 uppercase">Nomor Pendaftaran</p>
      <p class="text-xl font-bold text-emerald-700 mt-1">
        <?= $sudah_daftar ? e($data['no_pendaftaran']) : 'Belum Terbit' ?>
      </p>
      <p class="text-xs text-gray-400 mt-1">Otomatis dibuat saat form disimpan</p>
    </div>

    <div class="bg-white rounded-xl p-5 border border-emerald-100 shadow-sm">
      <p class="text-xs font-medium text-gray-500 uppercase">Status Pendaftaran</p>
      <?php
        $status = $sudah_daftar ? $data['status_pendaftaran'] : 'Belum Mengisi Formulir';
        $badgeClass = match ($status) {
            'Diterima', 'Terverifikasi' => 'bg-emerald-100 text-emerald-800',
            'Perlu Perbaikan'           => 'bg-amber-100 text-amber-800',
            'Ditolak'                   => 'bg-red-100 text-red-800',
            default                     => 'bg-gray-100 text-gray-700',
        };
      ?>
      <div class="mt-2">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold <?= $badgeClass ?>">
          <?= e($status) ?>
        </span>
      </div>
      <?php if (!empty($data['catatan_admin'])): ?>
        <p class="text-xs text-amber-700 mt-2">Catatan Panitia: <?= e($data['catatan_admin']) ?></p>
      <?php endif; ?>
    </div>

    <div class="bg-white rounded-xl p-5 border border-emerald-100 shadow-sm">
      <p class="text-xs font-medium text-gray-500 uppercase">Kompetensi Keahlian Pilihan</p>
      <p class="text-base font-bold text-gray-800 mt-1">
        <?= $sudah_daftar ? e($data['jurusan_pilihan']) : '-' ?>
      </p>
      <p class="text-xs text-gray-400 mt-1">Asal Sekolah: <?= $sudah_daftar ? e($data['asal_sekolah']) : '-' ?></p>
    </div>
  </div>

  <!-- Detail Data Tersimpan -->
  <?php if ($sudah_daftar): ?>
    <div class="bg-white rounded-2xl shadow-sm border border-emerald-100 overflow-hidden">
      <div class="bg-emerald-700 px-6 py-4 text-white flex justify-between items-center">
        <h2 class="font-semibold text-sm">Ringkasan Biodata Pendaftar</h2>
        <span class="text-xs text-emerald-100">Terakhir diperbarui: <?= e($data['updated_at']) ?></span>
      </div>
      <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
        <div>
          <span class="text-xs text-gray-500 block">Nama Lengkap</span>
          <span class="font-semibold text-gray-800"><?= e($data['nama_lengkap']) ?></span>
        </div>
        <div>
          <span class="text-xs text-gray-500 block">NISN</span>
          <span class="font-semibold text-gray-800"><?= e($data['nisn']) ?></span>
        </div>
        <div>
          <span class="text-xs text-gray-500 block">Tempat, Tanggal Lahir</span>
          <span class="font-semibold text-gray-800"><?= e($data['tempat_lahir']) ?>, <?= e($data['tanggal_lahir']) ?></span>
        </div>
        <div>
          <span class="text-xs text-gray-500 block">Jenis Kelamin</span>
          <span class="font-semibold text-gray-800"><?= e($data['jenis_kelamin']) ?></span>
        </div>
        <div>
          <span class="text-xs text-gray-500 block">Nomor HP / WhatsApp</span>
          <span class="font-semibold text-gray-800"><?= e($data['no_hp']) ?></span>
        </div>
        <div>
          <span class="text-xs text-gray-500 block">Asal Sekolah</span>
          <span class="font-semibold text-gray-800"><?= e($data['asal_sekolah']) ?></span>
        </div>
        <div class="sm:col-span-2">
          <span class="text-xs text-gray-500 block">Alamat Lengkap</span>
          <span class="font-semibold text-gray-800"><?= e($data['alamat']) ?></span>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div class="bg-white rounded-2xl border-2 border-dashed border-emerald-200 p-8 text-center">
      <h3 class="text-base font-bold text-gray-800">Anda Belum Mengisi Formulir Pendaftaran</h3>
      <p class="text-sm text-gray-600 mt-1 max-w-md mx-auto">
        Silakan lengkapi biodata pendaftaran untuk mendapatkan nomor pendaftaran resmi dan mengaktifkan fitur cetak bukti pendaftaran.
      </p>
      <a href="<?= BASE_URL ?>/siswa/form_pendaftaran.php"
         class="inline-block mt-4 px-5 py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold shadow">
        Mulai Isi Formulir
      </a>
    </div>
  <?php endif; ?>
</main>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
