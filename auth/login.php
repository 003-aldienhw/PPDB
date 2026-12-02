<?php
require_once __DIR__ . '/../config/auth_guard.php';
redirect_if_authenticated();

$error = '';
$email_old = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $email_old = $email;

    if ($email === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare('SELECT id, nama_lengkap, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']      = $user['id'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['email']        = $user['email'];
            $_SESSION['role']         = $user['role'];

            set_flash('success', 'Selamat datang kembali, ' . $user['nama_lengkap'] . '!');
            if ($user['role'] === 'admin') {
                header('Location: ' . BASE_URL . '/admin/dashboard.php');
            } else {
                header('Location: ' . BASE_URL . '/siswa/dashboard.php');
            }
            exit;
        } else {
            $error = 'Email atau password salah. Silakan periksa kembali.';
        }
    }
}

$page_title = 'Login Sistem PPDB';
require_once __DIR__ . '/../partials/header.php';
?>

<main class="flex-1 flex items-center justify-center px-4 py-10">
  <div class="w-full max-w-md bg-white rounded-2xl shadow-lg border border-emerald-100 overflow-hidden">
    <div class="bg-emerald-700 px-6 py-6 text-white text-center">
      <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-white text-emerald-700 font-bold text-xl flex items-center justify-center shadow">
        PP
      </div>
      <h1 class="text-xl font-bold">Login Sistem PPDB</h1>
      <p class="text-xs text-emerald-100 mt-1">SMK Letris Pamulang &bull; Portal Pendaftaran Online</p>
    </div>

    <div class="p-6 sm:p-8">
      <?php if ($flash): ?>
        <div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs">
          <?= e($flash['message']) ?>
        </div>
      <?php endif; ?>

      <?php if ($error !== ''): ?>
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
          <?= e($error) ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="" class="space-y-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Email</label>
          <input type="email" name="email" value="<?= e($email_old) ?>" required
                 placeholder="Masukkan email terdaftar"
                 class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Password</label>
          <input type="password" name="password" required
                 placeholder="Masukkan password"
                 class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
        </div>

        <button type="submit"
                class="w-full py-2.5 px-4 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm shadow transition cursor-pointer">
          Masuk ke Sistem
        </button>
      </form>

      <div class="mt-6 pt-5 border-t border-gray-100 text-center space-y-2">
        <p class="text-xs text-gray-600">
          Belum punya akun calon siswa?
          <a href="<?= BASE_URL ?>/auth/register.php" class="text-emerald-700 font-semibold hover:underline">
            Registrasi Sekarang
          </a>
        </p>
        <p class="text-[11px] text-gray-400">
          Demo Admin: admin@ppdb.sch.id / password123
        </p>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
