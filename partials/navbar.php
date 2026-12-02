<?php
$role = $_SESSION['role'] ?? null;
$nama = $_SESSION['nama_lengkap'] ?? 'Pengguna';
$current_script = basename($_SERVER['PHP_SELF']);
?>
<nav class="no-print bg-emerald-700 text-white shadow-md border-b border-emerald-800">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-16">
      <!-- Brand / Logo -->
      <a href="<?= BASE_URL ?>/index.php" class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg bg-white text-emerald-700 font-bold flex items-center justify-center shadow-sm">
          PP
        </div>
        <div>
          <span class="font-bold text-lg tracking-tight block leading-none">PPDB Online</span>
          <span class="text-xs text-emerald-100">SMK Letris Pamulang</span>
        </div>
      </a>

      <!-- Menu Navigasi Berdasarkan Role -->
      <?php if ($role === 'siswa'): ?>
        <div class="hidden md:flex items-center gap-2">
          <a href="<?= BASE_URL ?>/siswa/dashboard.php"
             class="px-3 py-2 rounded-lg text-sm font-medium transition <?= $current_script === 'dashboard.php' ? 'bg-white text-emerald-800 shadow-sm' : 'text-emerald-50 hover:bg-emerald-600' ?>">
            Dashboard
          </a>
          <a href="<?= BASE_URL ?>/siswa/form_pendaftaran.php"
             class="px-3 py-2 rounded-lg text-sm font-medium transition <?= $current_script === 'form_pendaftaran.php' ? 'bg-white text-emerald-800 shadow-sm' : 'text-emerald-50 hover:bg-emerald-600' ?>">
            Formulir Pendaftaran
          </a>
          <a href="<?= BASE_URL ?>/siswa/cetak_bukti.php"
             class="px-3 py-2 rounded-lg text-sm font-medium transition <?= $current_script === 'cetak_bukti.php' ? 'bg-white text-emerald-800 shadow-sm' : 'text-emerald-50 hover:bg-emerald-600' ?>">
            Cetak Bukti
          </a>
        </div>
      <?php elseif ($role === 'admin'): ?>
        <div class="hidden md:flex items-center gap-2">
          <a href="<?= BASE_URL ?>/admin/dashboard.php"
             class="px-3 py-2 rounded-lg text-sm font-medium transition <?= $current_script === 'dashboard.php' ? 'bg-white text-emerald-800 shadow-sm' : 'text-emerald-50 hover:bg-emerald-600' ?>">
            Data Pendaftar
          </a>
          <a href="<?= BASE_URL ?>/admin/cetak_rekap.php"
             class="px-3 py-2 rounded-lg text-sm font-medium transition <?= $current_script === 'cetak_rekap.php' ? 'bg-white text-emerald-800 shadow-sm' : 'text-emerald-50 hover:bg-emerald-600' ?>">
            Cetak Rekap
          </a>
        </div>
      <?php endif; ?>

      <!-- Info User & Logout -->
      <?php if ($role): ?>
        <div class="flex items-center gap-3">
          <div class="hidden sm:flex items-center gap-2 bg-emerald-800/70 px-3 py-1.5 rounded-full border border-emerald-600">
            <img src="<?= BASE_URL ?>/assets/img/default-avatar.png"
                 onerror="this.style.display='none'"
                 alt="Profil"
                 class="w-6 h-6 rounded-full object-cover bg-white">
            <span class="text-xs font-medium text-emerald-50"><?= e($nama) ?></span>
            <span class="text-[10px] uppercase px-1.5 py-0.5 rounded bg-white text-emerald-800 font-bold">
              <?= e($role) ?>
            </span>
          </div>
          <a href="<?= BASE_URL ?>/auth/logout.php"
             onclick="return confirm('Yakin ingin keluar dari sistem?')"
             class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-emerald-800 hover:bg-emerald-50 transition shadow-sm">
            Logout
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</nav>

<?php if ($flash): ?>
  <div class="no-print max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-5 w-full">
    <?php
      $alertClass = match ($flash['type']) {
          'success' => 'bg-emerald-50 border-emerald-500 text-emerald-800',
          'warning' => 'bg-amber-50 border-amber-500 text-amber-800',
          default   => 'bg-red-50 border-red-500 text-red-800',
      };
    ?>
    <div class="border-l-4 p-4 rounded-r-lg shadow-sm <?= $alertClass ?>">
      <p class="text-sm font-medium"><?= e($flash['message']) ?></p>
    </div>
  </div>
<?php endif; ?>
