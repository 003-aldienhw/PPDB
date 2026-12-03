<?php
require_once __DIR__ . '/../config/auth_guard.php';
require_role('siswa');

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare('SELECT * FROM pendaftaran WHERE user_id = ? LIMIT 1');
$stmt->execute([$user_id]);
$existing = $stmt->fetch();

$jurusanStmt = $pdo->query('SELECT * FROM jurusan ORDER BY nama_jurusan ASC');
$jurusanList = $jurusanStmt->fetchAll();

$is_locked = $existing && in_array($existing['status_pendaftaran'], ['Diterima', 'Ditolak'], true);

$errors = [];
$form = [
    'nama_lengkap'    => $_SESSION['nama_lengkap'],
    'nisn'            => $existing['nisn'] ?? '',
    'tempat_lahir'    => $existing['tempat_lahir'] ?? '',
    'tanggal_lahir'   => $existing['tanggal_lahir'] ?? '',
    'jenis_kelamin'   => $existing['jenis_kelamin'] ?? 'Laki-laki',
    'alamat'          => $existing['alamat'] ?? '',
    'asal_sekolah'    => $existing['asal_sekolah'] ?? '',
    'jurusan_id'      => $existing['jurusan_id'] ?? '',
    'no_hp'           => $existing['no_hp'] ?? '',
    'nilai_rata_rata' => $existing['nilai_rata_rata'] ?? '',
    'nama_orang_tua'  => $existing['nama_orang_tua'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$is_locked) {
    $form['nama_lengkap']    = trim($_POST['nama_lengkap'] ?? '');
    $form['nisn']            = trim($_POST['nisn'] ?? '');
    $form['tempat_lahir']    = trim($_POST['tempat_lahir'] ?? '');
    $form['tanggal_lahir']   = trim($_POST['tanggal_lahir'] ?? '');
    $form['jenis_kelamin']   = $_POST['jenis_kelamin'] ?? '';
    $form['alamat']          = trim($_POST['alamat'] ?? '');
    $form['asal_sekolah']    = trim($_POST['asal_sekolah'] ?? '');
    $form['jurusan_id']      = (int) ($_POST['jurusan_id'] ?? 0);
    $form['no_hp']           = trim($_POST['no_hp'] ?? '');
    $form['nilai_rata_rata'] = trim($_POST['nilai_rata_rata'] ?? '');
    $form['nama_orang_tua']  = trim($_POST['nama_orang_tua'] ?? '');

    if ($form['nama_lengkap'] === '') $errors[] = 'Nama lengkap wajib diisi.';
    if ($form['nisn'] === '' || !ctype_digit($form['nisn'])) $errors[] = 'NISN wajib diisi berupa angka.';
    if ($form['tempat_lahir'] === '') $errors[] = 'Tempat lahir wajib diisi.';
    if ($form['tanggal_lahir'] === '') $errors[] = 'Tanggal lahir wajib diisi.';
    if (!in_array($form['jenis_kelamin'], ['Laki-laki', 'Perempuan'], true)) $errors[] = 'Pilih jenis kelamin yang valid.';
    if ($form['alamat'] === '') $errors[] = 'Alamat lengkap wajib diisi.';
    if ($form['asal_sekolah'] === '') $errors[] = 'Asal sekolah wajib diisi.';
    if ($form['jurusan_id'] <= 0) $errors[] = 'Pilih kompetensi keahlian/jurusan yang valid.';
    if ($form['no_hp'] === '') $errors[] = 'Nomor HP wajib diisi.';
    if ($form['nilai_rata_rata'] === '' || !is_numeric($form['nilai_rata_rata'])) $errors[] = 'Nilai rata-rata rapor wajib diisi angka.';
    if ($form['nama_orang_tua'] === '') $errors[] = 'Nama orang tua/wali wajib diisi.';

    if (empty($errors)) {
        $cekNisn = $pdo->prepare('SELECT id FROM pendaftaran WHERE nisn = ? AND user_id != ? LIMIT 1');
        $cekNisn->execute([$form['nisn'], $user_id]);
        if ($cekNisn->fetch()) {
            $errors[] = 'NISN tersebut sudah digunakan oleh pendaftar lain.';
        }
    }

    if (empty($errors)) {
        $updUser = $pdo->prepare('UPDATE users SET nama_lengkap = ? WHERE id = ?');
        $updUser->execute([$form['nama_lengkap'], $user_id]);
        $_SESSION['nama_lengkap'] = $form['nama_lengkap'];

        if ($existing) {
            $newStatus = ($existing['status_pendaftaran'] === 'Perlu Perbaikan')
                ? 'Menunggu Verifikasi'
                : $existing['status_pendaftaran'];

            $upd = $pdo->prepare(
                'UPDATE pendaftaran
                 SET nisn = ?, tempat_lahir = ?, tanggal_lahir = ?, jenis_kelamin = ?,
                     alamat = ?, asal_sekolah = ?, jurusan_id = ?, no_hp = ?, 
                     nilai_rata_rata = ?, nama_orang_tua = ?, status_pendaftaran = ?
                 WHERE user_id = ?'
            );
            $upd->execute([
                $form['nisn'],
                $form['tempat_lahir'],
                $form['tanggal_lahir'],
                $form['jenis_kelamin'],
                $form['alamat'],
                $form['asal_sekolah'],
                $form['jurusan_id'],
                $form['no_hp'],
                $form['nilai_rata_rata'],
                $form['nama_orang_tua'],
                $newStatus,
                $user_id,
            ]);

            set_flash('success', 'Perubahan formulir pendaftaran berhasil disimpan!');
        } else {
            $maxIdStmt = $pdo->query('SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM pendaftaran');
            $nextNum   = (int) $maxIdStmt->fetch()['next_id'];
            $no_pendaftaran = sprintf('PPDB-%s-%04d', date('Y'), $nextNum);

            $ins = $pdo->prepare(
                'INSERT INTO pendaftaran
                 (user_id, jurusan_id, no_pendaftaran, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, nilai_rata_rata, nama_orang_tua)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $ins->execute([
                $user_id,
                $form['jurusan_id'],
                $no_pendaftaran,
                $form['nisn'],
                $form['tempat_lahir'],
                $form['tanggal_lahir'],
                $form['jenis_kelamin'],
                $form['alamat'],
                $form['asal_sekolah'],
                $form['no_hp'],
                $form['nilai_rata_rata'],
                $form['nama_orang_tua'],
            ]);

            set_flash('success', 'Pendaftaran berhasil! Nomor Pendaftaran Anda: ' . $no_pendaftaran);
        }

        header('Location: ' . BASE_URL . '/siswa/dashboard.php');
        exit;
    }
}

$page_title = $existing ? 'Edit Formulir Pendaftaran' : 'Isi Formulir Pendaftaran';
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
?>

<main class="flex-1 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
  <div class="bg-white rounded-2xl shadow-sm border border-emerald-100 overflow-hidden">
    <div class="bg-emerald-700 px-6 py-5 text-white flex flex-col sm:flex-row justify-between sm:items-center gap-2">
      <div>
        <h1 class="text-lg font-bold">
          <?= $existing ? 'Edit Formulir Pendaftaran PPDB' : 'Formulir Pendaftaran Peserta Didik Baru' ?>
        </h1>
        <p class="text-xs text-emerald-100">Pastikan seluruh data diisi sesuai dengan Ijazah / Kartu Keluarga.</p>
      </div>
      <?php if ($existing): ?>
        <span class="px-3 py-1 rounded-full bg-white text-emerald-800 text-xs font-bold self-start sm:self-center">
          No: <?= e($existing['no_pendaftaran']) ?>
        </span>
      <?php endif; ?>
    </div>

    <div class="p-6 sm:p-8">
      <?php if ($is_locked): ?>
        <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-800 text-sm">
          Formulir tidak dapat diubah karena status pendaftaran Anda sudah final (<strong><?= e($existing['status_pendaftaran']) ?></strong>).
        </div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
          <?php foreach ($errors as $err): ?>
            <p>&bull; <?= e($err) ?></p>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="" class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap *</label>
          <input type="text" name="nama_lengkap" value="<?= e($form['nama_lengkap']) ?>" <?= $is_locked ? 'disabled' : 'required' ?>
                 class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 disabled:bg-gray-100">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">NISN (10 Digit) *</label>
          <input type="text" name="nisn" value="<?= e($form['nisn']) ?>" maxlength="20" <?= $is_locked ? 'disabled' : 'required' ?>
                 placeholder="Contoh: 0081234567"
                 class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 disabled:bg-gray-100">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Tempat Lahir *</label>
          <input type="text" name="tempat_lahir" value="<?= e($form['tempat_lahir']) ?>" <?= $is_locked ? 'disabled' : 'required' ?>
                 placeholder="Contoh: Tangerang Selatan"
                 class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 disabled:bg-gray-100">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Lahir *</label>
          <input type="date" name="tanggal_lahir" value="<?= e($form['tanggal_lahir']) ?>" <?= $is_locked ? 'disabled' : 'required' ?>
                 class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 disabled:bg-gray-100">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Jenis Kelamin *</label>
          <select name="jenis_kelamin" <?= $is_locked ? 'disabled' : 'required' ?>
                  class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 disabled:bg-gray-100">
            <option value="Laki-laki" <?= $form['jenis_kelamin'] === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
            <option value="Perempuan" <?= $form['jenis_kelamin'] === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Nomor HP / WhatsApp *</label>
          <input type="text" name="no_hp" value="<?= e($form['no_hp']) ?>" <?= $is_locked ? 'disabled' : 'required' ?>
                 placeholder="08xxxxxxxxxx"
                 class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 disabled:bg-gray-100">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Asal Sekolah (SMP/MTs) *</label>
          <input type="text" name="asal_sekolah" value="<?= e($form['asal_sekolah']) ?>" <?= $is_locked ? 'disabled' : 'required' ?>
                 placeholder="Contoh: SMP Negeri 1 Pamulang"
                 class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 disabled:bg-gray-100">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Jurusan / Kompetensi Pilihan *</label>
          <select name="jurusan_id" <?= $is_locked ? 'disabled' : 'required' ?>
                  class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 disabled:bg-gray-100">
            <option value="">-- Pilih Jurusan --</option>
            <?php foreach ($jurusanList as $jur): ?>
              <option value="<?= (int) $jur['id'] ?>" <?= (int) $form['jurusan_id'] === (int) $jur['id'] ? 'selected' : '' ?>>
                <?= e($jur['nama_jurusan']) ?> (<?= e($jur['kode_jurusan']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Nilai Rata-rata Rapor *</label>
          <input type="number" step="0.01" min="0" max="100" name="nilai_rata_rata" value="<?= e($form['nilai_rata_rata']) ?>" <?= $is_locked ? 'disabled' : 'required' ?>
                 placeholder="Contoh: 85.50"
                 class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 disabled:bg-gray-100">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Orang Tua / Wali *</label>
          <input type="text" name="nama_orang_tua" value="<?= e($form['nama_orang_tua']) ?>" <?= $is_locked ? 'disabled' : 'required' ?>
                 placeholder="Contoh: Budi Santoso"
                 class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 disabled:bg-gray-100">
        </div>

        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Lengkap *</label>
          <textarea name="alamat" rows="3" <?= $is_locked ? 'disabled' : 'required' ?>
                    placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota"
                    class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 disabled:bg-gray-100"><?= e($form['alamat']) ?></textarea>
        </div>

        <div class="sm:col-span-2 flex justify-end gap-3 pt-3 border-t border-gray-100">
          <a href="<?= BASE_URL ?>/siswa/dashboard.php"
             class="px-4 py-2.5 rounded-lg border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50">
            Kembali
          </a>
          <?php if (!$is_locked): ?>
            <button type="submit"
                    class="px-6 py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold shadow cursor-pointer">
              <?= $existing ? 'Simpan Perubahan' : 'Kirim Pendaftaran' ?>
            </button>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>