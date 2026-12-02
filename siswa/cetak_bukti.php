<?php
require_once __DIR__ . '/../config/auth_guard.php';
require_login();

$role = $_SESSION['role'];

if ($role === 'admin' && isset($_GET['id'])) {
    $stmt = $pdo->prepare(
        'SELECT u.nama_lengkap, u.email, p.*
         FROM pendaftaran p
         INNER JOIN users u ON p.user_id = u.id
         WHERE p.id = ? LIMIT 1'
    );
    $stmt->execute([(int) $_GET['id']]);
    $data = $stmt->fetch();
} else {
    // Jika siswa, wajib hanya mengambil data berdasarkan session user_id miliknya sendiri
    require_role('siswa');
    $stmt = $pdo->prepare(
        'SELECT u.nama_lengkap, u.email, p.*
         FROM pendaftaran p
         INNER JOIN users u ON p.user_id = u.id
         WHERE p.user_id = ? LIMIT 1'
    );
    $stmt->execute([$_SESSION['user_id']]);
    $data = $stmt->fetch();
}

if (!$data) {
    set_flash('warning', 'Data pendaftaran belum ditemukan. Silakan isi formulir terlebih dahulu.');
    header('Location: ' . BASE_URL . ($role === 'admin' ? '/admin/dashboard.php' : '/siswa/form_pendaftaran.php'));
    exit;
}

$page_title = 'Bukti Pendaftaran - ' . $data['no_pendaftaran'];
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<main class="flex-1 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
  <!-- Tombol Aksi (Tersembunyi saat print) -->
  <div class="no-print flex justify-between items-center mb-5">
    <a href="<?= BASE_URL . ($role === 'admin' ? '/admin/dashboard.php' : '/siswa/dashboard.php') ?>"
       class="px-4 py-2 rounded-lg bg-white border border-gray-300 text-gray-700 text-xs font-semibold hover:bg-gray-50">
      &larr; Kembali
    </a>
    <button onclick="window.print()"
            class="px-5 py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold shadow cursor-pointer">
      Cetak Bukti / Simpan PDF
    </button>
  </div>

  <!-- Area Kartu Bukti Pendaftaran -->
  <div class="print-area bg-white rounded-2xl shadow-md border border-emerald-200 p-6 sm:p-10">
    <!-- Kop Surat -->
    <div class="flex items-center gap-4 pb-5 border-b-2 border-emerald-700">
      <img src="<?= BASE_URL ?>/assets/img/logo-sekolah.png"
           onerror="this.style.display='none'"
           alt="Logo Sekolah"
           class="w-16 h-16 object-contain">
      <div class="flex-1">
        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Panitia Penerimaan Peserta Didik Baru</p>
        <h1 class="text-xl font-bold text-gray-900">SMK LETRIS PAMULANG</h1>
        <p class="text-xs text-gray-500">Program Keahlian Pengembangan Perangkat Lunak dan Gim (PPLG / RPL)</p>
      </div>
      <div class="text-right">
        <span class="inline-block px-3 py-1 rounded bg-emerald-50 border border-emerald-600 text-emerald-800 text-xs font-bold">
          BUKTI PENDAFTARAN
        </span>
      </div>
    </div>

    <!-- Sorotan Nomor Pendaftaran & Status -->
    <div class="my-6 p-4 rounded-xl bg-emerald-50/70 border border-emerald-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
      <div>
        <span class="text-xs text-gray-500 block">Nomor Pendaftaran Resmi</span>
        <span class="text-2xl font-bold text-emerald-800 tracking-wide"><?= e($data['no_pendaftaran']) ?></span>
      </div>
      <div class="sm:text-right">
        <span class="text-xs text-gray-500 block">Status Pendaftaran</span>
        <span class="inline-block mt-0.5 px-3 py-1 rounded-full bg-white border border-emerald-600 text-emerald-800 text-xs font-bold">
          <?= e($data['status_pendaftaran']) ?>
        </span>
      </div>
    </div>

    <!-- Tabel Biodata Pendaftar -->
    <table class="w-full text-sm border-collapse">
      <tbody>
        <tr class="border-b border-gray-200">
          <td class="py-2.5 text-gray-500 w-1/3">Nama Lengkap</td>
          <td class="py-2.5 font-semibold text-gray-900">: <?= e($data['nama_lengkap']) ?></td>
        </tr>
        <tr class="border-b border-gray-200">
          <td class="py-2.5 text-gray-500">NISN</td>
          <td class="py-2.5 font-semibold text-gray-900">: <?= e($data['nisn']) ?></td>
        </tr>
        <tr class="border-b border-gray-200">
          <td class="py-2.5 text-gray-500">Email Akun</td>
          <td class="py-2.5 font-semibold text-gray-900">: <?= e($data['email']) ?></td>
        </tr>
        <tr class="border-b border-gray-200">
          <td class="py-2.5 text-gray-500">Tempat, Tanggal Lahir</td>
          <td class="py-2.5 font-semibold text-gray-900">: <?= e($data['tempat_lahir']) ?>, <?= e($data['tanggal_lahir']) ?></td>
        </tr>
        <tr class="border-b border-gray-200">
          <td class="py-2.5 text-gray-500">Jenis Kelamin</td>
          <td class="py-2.5 font-semibold text-gray-900">: <?= e($data['jenis_kelamin']) ?></td>
        </tr>
        <tr class="border-b border-gray-200">
          <td class="py-2.5 text-gray-500">Asal Sekolah</td>
          <td class="py-2.5 font-semibold text-gray-900">: <?= e($data['asal_sekolah']) ?></td>
        </tr>
        <tr class="border-b border-gray-200">
          <td class="py-2.5 text-gray-500">Jurusan Pilihan</td>
          <td class="py-2.5 font-semibold text-emerald-800">: <?= e($data['jurusan_pilihan']) ?></td>
        </tr>
        <tr class="border-b border-gray-200">
          <td class="py-2.5 text-gray-500">Nomor HP / WhatsApp</td>
          <td class="py-2.5 font-semibold text-gray-900">: <?= e($data['no_hp']) ?></td>
        </tr>
        <tr class="border-b border-gray-200">
          <td class="py-2.5 text-gray-500">Alamat</td>
          <td class="py-2.5 font-semibold text-gray-900">: <?= e($data['alamat']) ?></td>
        </tr>
        <tr>
          <td class="py-2.5 text-gray-500">Waktu Pendaftaran</td>
          <td class="py-2.5 font-semibold text-gray-900">: <?= e($data['created_at']) ?></td>
        </tr>
      </tbody>
    </table>

    <!-- Tanda Tangan & Catatan -->
    <div class="mt-8 pt-6 border-t border-gray-200 grid grid-cols-2 gap-6 text-xs text-gray-600">
      <div>
        <p class="font-semibold text-gray-800 mb-1">Catatan Penting:</p>
        <ul class="list-disc pl-4 space-y-1">
          <li>Simpan bukti pendaftaran ini untuk proses verifikasi berkas fisik.</li>
          <li>Pantau perubahan status kelulusan secara berkala melalui akun PPDB Anda.</li>
        </ul>
      </div>
      <div class="text-right">
        <p>Pamulang, <?= date('d M Y') ?></p>
        <p class="font-semibold text-gray-800 mt-1">Panitia PPDB</p>
        <div class="h-14"></div>
        <p class="font-bold text-gray-900 underline">Panitia Penerimaan Siswa Baru</p>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
