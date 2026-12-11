<?php
declare(strict_types=1);

require __DIR__ . '/../../app/bootstrap.php';

$user = require_admin();

$ready = false;
$apps = [];
$failure = null;

try {
    $ready = apps_table_exists();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_check();
        $action = (string) ($_POST['action'] ?? '');
        $id = (int) ($_POST['id'] ?? 0);
        $app = $ready && $id ? app_find($id) : null;

        if ($action === 'install' && !$ready) {
            apps_install($user['nik']);
            flash('CMS siap. Daftar awal sudah diisi dari isi portal saat ini.');
        } elseif ($app && $action === 'up') {
            app_move($id, -1);
        } elseif ($app && $action === 'down') {
            app_move($id, 1);
        } elseif ($app && $action === 'toggle_active') {
            app_toggle($id, 'is_active', $user['nik']);
            flash($app['name'] . ($app['is_active'] ? ' disembunyikan dari portal.' : ' ditampilkan di portal.'));
        } elseif ($app && $action === 'toggle_quick') {
            app_toggle($id, 'show_in_quick', $user['nik']);
            flash($app['name'] . ($app['show_in_quick'] ? ' dikeluarkan dari akses cepat.' : ' masuk ke akses cepat.'));
        } elseif ($app && $action === 'delete') {
            app_delete($id);
            flash($app['name'] . ' dihapus.');
        }
        redirect('index.php');
    }

    if ($ready) $apps = apps_all();
} catch (PDOException $error) {
    error_log('ICT portal CMS: ' . $error->getMessage());
    $failure = 'Tidak bisa terhubung ke database. Daftar tidak bisa dimuat atau diubah sekarang.';
}

$flash = take_flash();
$shown = count(array_filter($apps, static fn(array $app): bool => (bool) $app['is_active']));
$last = count($apps) - 1;

cms_head('Sistem & Aplikasi', $user);
?>

  <main class="wrap cms">
    <div class="sec-head cms-head">
      <div>
        <p class="cap"><b>CMS</b> — Sistem & Aplikasi</p>
        <h1 class="sec-title">Kelola <span>aplikasi.</span></h1>
      </div>
<?php if ($ready && !$failure): ?>
      <a class="btn btn--primary" href="edit.php"><span>Tambah aplikasi</span><?= icon('plus') ?></a>
<?php endif ?>
    </div>

<?php if ($failure): ?>
    <?= note($failure, 'error') ?>

<?php elseif ($flash): ?>
    <?= note($flash['text'], $flash['kind']) ?>

<?php endif ?>
<?php if (!$failure && !$ready): ?>
    <section class="card cms-setup">
      <p class="cap">Langkah pertama</p>
      <h2>Siapkan CMS</h2>
      <p>Daftar aplikasi belum punya tempat di database. Tombol di bawah membuat tabel <code>portal_apps</code> di database <code><?= e(config()['db']['name']) ?></code> dan mengisinya dengan <?= count(apps_defaults()) ?> aplikasi yang sekarang tampil di portal. Tabel lain tidak disentuh.</p>
      <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <button type="submit" name="action" value="install" class="btn btn--primary"><span>Siapkan sekarang</span><?= icon('arrow') ?></button>
      </form>
    </section>
<?php elseif (!$failure): ?>
    <p class="cms-count cap"><b><?= sprintf('%02d', count($apps)) ?></b> aplikasi · <b><?= sprintf('%02d', $shown) ?></b> tampil di portal</p>

<?php if (!$apps): ?>
    <section class="card cms-setup">
      <h2>Belum ada aplikasi</h2>
      <p>Portal sekarang tidak menampilkan sistem apa pun. Tambahkan yang pertama.</p>
      <a class="btn btn--primary" href="edit.php"><span>Tambah aplikasi</span><?= icon('plus') ?></a>
    </section>
<?php else: ?>
    <ol class="card cms-list">
<?php foreach ($apps as $index => $app): ?>
      <li class="cms-row<?= $app['is_active'] ? '' : ' is-off' ?>">
        <span class="cap cms-num"><?= sprintf('%02d', $index + 1) ?></span>
        <span class="system-icon"><?= icon(isset(app_icons()[$app['icon']]) ? $app['icon'] : 'globe') ?></span>
        <div class="cms-name">
          <b><?= e($app['name']) ?></b>
          <small><?= e(app_host($app['url'])) ?></small>
        </div>

        <form method="post" class="cms-row-actions">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="id" value="<?= (int) $app['id'] ?>">
          <button type="submit" name="action" value="toggle_active" class="chip<?= $app['is_active'] ? ' is-on' : '' ?>" aria-pressed="<?= $app['is_active'] ? 'true' : 'false' ?>" title="Tampil atau sembunyi di portal"><i></i><?= $app['is_active'] ? 'Tampil' : 'Sembunyi' ?></button>
          <button type="submit" name="action" value="toggle_quick" class="chip<?= $app['show_in_quick'] ? ' is-on' : '' ?>" aria-pressed="<?= $app['show_in_quick'] ? 'true' : 'false' ?>" title="Masuk daftar akses cepat dan footer"><i></i>Akses cepat</button>
          <span class="cms-buttons">
            <button type="submit" name="action" value="up" class="icon-btn" aria-label="Naikkan <?= e($app['name']) ?>" title="Naikkan"<?= $index === 0 ? ' disabled' : '' ?>><?= icon('up') ?></button>
            <button type="submit" name="action" value="down" class="icon-btn" aria-label="Turunkan <?= e($app['name']) ?>" title="Turunkan"<?= $index === $last ? ' disabled' : '' ?>><?= icon('down') ?></button>
            <a class="icon-btn" href="edit.php?id=<?= (int) $app['id'] ?>" aria-label="Ubah <?= e($app['name']) ?>" title="Ubah"><?= icon('edit') ?></a>
            <button type="submit" name="action" value="delete" class="icon-btn icon-btn--danger" aria-label="Hapus <?= e($app['name']) ?>" title="Hapus" data-confirm="Hapus <?= e($app['name']) ?> dari portal? Ini tidak bisa dibatalkan."><?= icon('trash') ?></button>
          </span>
        </form>
      </li>
<?php endforeach ?>
    </ol>

    <p class="cms-hint">Urutan di sini sama dengan urutan di portal. <b>Tampil</b> menentukan muncul tidaknya kartu di bagian Sistem & Aplikasi; <b>Akses cepat</b> menambahkannya ke daftar di bagian atas portal dan di footer.</p>
<?php endif ?>
<?php endif ?>
  </main>

  <script nonce="<?= e(csp_nonce()) ?>">
    document.querySelectorAll('[data-confirm]').forEach(function (button) {
      button.addEventListener('click', function (event) {
        if (!window.confirm(button.getAttribute('data-confirm'))) event.preventDefault()
      })
    })
  </script>
<?php
cms_foot();
