<?php
require_once __DIR__ . '/../config/auth_guard.php';
redirect_if_authenticated();

$errors = [];
$old = [
    'nama_lengkap' => '',
    'email' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $password     = $_POST['password'] ?? '';
    $konfirmasi   = $_POST['konfirmasi_password'] ?? '';

    $old['nama_lengkap'] = $nama_lengkap;
    $old['email']        = $email;

    // 1. Validasi input wajib & format
    if ($nama_lengkap === '') {
        $errors[] = 'Nama lengkap wajib diisi.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }
    if ($password !== $konfirmasi) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    }

    // 2. Cek duplikasi email di database
    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email sudah terdaftar. Silakan gunakan email lain atau langsung login.';
        }
    }

    // 3. Enkripsi password & simpan sebagai role 'siswa'
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $insert = $pdo->prepare(
            'INSERT INTO users (nama_lengkap, email, password_hash, role) VALUES (?, ?, ?, ?)'
        );
        $insert->execute([$nama_lengkap, $email, $hash, 'siswa']);

        set_flash('success', 'Registrasi berhasil! Silakan login menggunakan akun yang baru dibuat.');
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
}

$page_title = 'Registrasi Akun Calon Siswa';
require_once __DIR__ . '/../partials/header.php';
?>

<main class="flex-1 flex items-center justify-center px-4 py-10">
  <div class="w-full max-w-md bg-white rounded-2xl shadow-lg border border-emerald-100 overflow-hidden">
    <div class="bg-emerald-700 px-6 py-6 text-white text-center">
      <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-white text-emerald-700 font-bold text-xl flex items-center justify-center shadow">
        PP
      </div>
      <h1 class="text-xl font-bold">Registrasi Akun PPDB</h1>
      <p class="text-xs text-emerald-100 mt-1">Buat akun calon peserta didik baru untuk mengisi formulir</p>
    </div>

    <div class="p-6 sm:p-8">
      <?php if (!empty($errors)): ?>
        <div class="mb-5 p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
          <?php foreach ($errors as $err): ?>
            <p>&bull; <?= e($err) ?></p>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="" class="space-y-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap Calon Siswa</label>
          <input type="text" name="nama_lengkap" value="<?= e($old['nama_lengkap']) ?>" required
                 placeholder="Contoh: Ahmad Fauzan"
                 class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Email</label>
          <input type="email" name="email" value="<?= e($old['email']) ?>" required
                 placeholder="nama@email.com"
                 class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Password</label>
          <input type="password" name="password" required minlength="6"
                 placeholder="Minimal 6 karakter"
                 class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Konfirmasi Password</label>
          <input type="password" name="konfirmasi_password" required minlength="6"
                 placeholder="Ulangi password"
                 class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
        </div>

        <button type="submit"
                class="w-full py-2.5 px-4 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm shadow transition cursor-pointer">
          Daftar Akun
        </button>
      </form>

      <p class="mt-6 text-center text-xs text-gray-600">
        Sudah memiliki akun?
        <a href="<?= BASE_URL ?>/auth/login.php" class="text-emerald-700 font-semibold hover:underline">
          Login di sini
        </a>
      </p>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
