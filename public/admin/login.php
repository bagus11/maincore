<?php
declare(strict_types=1);

require __DIR__ . '/../../app/bootstrap.php';

if (current_user()) redirect('index.php');

$nik = '';
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nik = trim((string) ($_POST['nik'] ?? ''));
    $error = attempt_login($nik, (string) ($_POST['password'] ?? ''));
    if ($error === null) redirect('index.php');
}
$flash = take_flash();

cms_head('Masuk');
?>

  <main class="hero cms-login">
    <?= hero_backdrop() ?>

    <div class="wrap hero-main">
      <div class="hero-copy">
        <p class="hero-prompt"><span class="lamp is-on"></span><span><b>ict@pralon</b>:~$ cms --login</span></p>
        <p class="hero-word" aria-hidden="true">Kelola daftar <span>sistem portal.</span></p>
      </div>

      <div class="login-panel">
        <div class="login-title">
          <h1>Masuk</h1>
          <p>Kelola daftar sistem & aplikasi yang tampil di portal.</p>
        </div>

<?php if ($error): ?>
        <?= note($error, 'error') ?>

<?php elseif ($flash): ?>
        <?= note($flash['text'], $flash['kind']) ?>

<?php endif ?>
        <form class="form" method="post" action="login.php" novalidate>
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <div class="field">
            <label for="login-nik">NIK</label>
            <input class="input" id="login-nik" name="nik" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="9" autocomplete="username" placeholder="100140" value="<?= e($nik) ?>" required<?= $nik === '' ? ' autofocus' : '' ?>>
          </div>
          <div class="field">
            <label for="login-password">Password</label>
            <div class="password">
              <input class="input" id="login-password" name="password" type="password" autocomplete="current-password" required<?= $nik !== '' ? ' autofocus' : '' ?>>
              <button type="button" class="password-eye" data-show-password aria-label="Tampilkan password"><?= icon('eye') ?></button>
            </div>
          </div>
          <button type="submit" class="btn btn--primary"><span>Masuk</span><span class="btn-key" aria-hidden="true">Enter ↵</span></button>
        </form>

        <div class="login-help">
          <p>Pakai NIK dan password akun Work Order.</p>
          <p>Lupa password atau akun terkunci? <strong>Hubungi tim ICT.</strong></p>
        </div>
      </div>
    </div>

    <div class="wrap">
      <div class="hero-foot">
        <span>© ICT Pralon · Internal use only</span>
        <a href="../">Kembali ke portal</a>
      </div>
    </div>
  </main>

  <script nonce="<?= e(csp_nonce()) ?>">
    document.querySelector('[data-show-password]').addEventListener('click', function () {
      var input = document.getElementById('login-password')
      var show = input.type === 'password'
      input.type = show ? 'text' : 'password'
      this.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password')
    })
  </script>
<?php
cms_foot();
