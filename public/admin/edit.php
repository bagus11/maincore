<?php
declare(strict_types=1);

require __DIR__ . '/../../app/bootstrap.php';

$user = require_admin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$errors = [];
$failure = null;
$app = ['name' => '', 'description' => '', 'url' => '', 'action_label' => '', 'icon' => 'globe', 'show_in_quick' => 1, 'is_active' => 1];

try {
    if (!apps_table_exists()) redirect('index.php');

    if ($id !== null) {
        $found = app_find($id);
        if (!$found) {
            flash('Aplikasi itu sudah tidak ada.', 'error');
            redirect('index.php');
        }
        $app = $found;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_check();
        [$app, $errors] = app_validate($_POST);
        if ($id !== null) $app['id'] = $id;
        [$shot_type, $shot_error] = app_shot_check($_FILES['shot'] ?? null);
        if ($shot_error) $errors['shot'] = $shot_error;
        if (!$errors) {
            $saved = app_save($app, $id, $user['nik']);
            $stored = true;
            if ($shot_type) $stored = app_shot_store($saved, $_FILES['shot'], $shot_type);
            elseif (!empty($_POST['shot_remove'])) app_shot_remove($saved);

            if ($stored) flash($app['name'] . ($id === null ? ' ditambahkan.' : ' disimpan.'));
            else flash($app['name'] . ' tersimpan, tetapi gambarnya tidak bisa disimpan di server.', 'error');
            redirect('index.php');
        }
    }
} catch (PDOException $error) {
    error_log('ICT portal CMS: ' . $error->getMessage());
    $failure = 'Tidak bisa terhubung ke database. Perubahan belum tersimpan.';
}

$title = $id === null ? 'Tambah aplikasi' : 'Ubah aplikasi';
$field_error = static function (string $key) use ($errors): string {
    return isset($errors[$key]) ? '<p class="field-error" id="err-' . $key . '">' . e($errors[$key]) . '</p>' : '';
};
$invalid = static function (string $key) use ($errors): string {
    return isset($errors[$key]) ? ' aria-invalid="true" aria-describedby="err-' . $key . '"' : '';
};

cms_head($title, $user);
?>

  <main class="wrap cms">
    <div class="sec-head cms-head">
      <div>
        <p class="cap"><a href="index.php">CMS · Sistem & Aplikasi</a></p>
        <h1 class="sec-title"><?= $id === null ? 'Tambah <span>aplikasi.</span>' : 'Ubah <span>' . e($app['name']) . '.</span>' ?></h1>
      </div>
    </div>

<?php if ($failure): ?>
    <?= note($failure, 'error') ?>

<?php elseif ($errors): ?>
    <?= note('Belum tersimpan. Periksa isian yang ditandai.', 'error') ?>

<?php endif ?>
    <form class="form cms-form" method="post" enctype="multipart/form-data" novalidate>
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

      <div class="form-row">
        <div class="field">
          <label for="app-name">Nama aplikasi</label>
          <input class="input" id="app-name" name="name" type="text" maxlength="80" placeholder="Work Order" value="<?= e($app['name']) ?>" required<?= $invalid('name') ?>>
          <?= $field_error('name') ?>

        </div>
        <div class="field">
          <label for="app-url">Alamat</label>
          <input class="input" id="app-url" name="url" type="url" maxlength="255" placeholder="https://ict.pralon.com/work-order" value="<?= e($app['url']) ?>" required<?= $invalid('url') ?>>
          <?= $field_error('url') ?>

        </div>
      </div>

      <div class="field">
        <label for="app-description">Deskripsi</label>
        <textarea class="input" id="app-description" name="description" rows="2" maxlength="255" placeholder="Satu kalimat tentang kegunaan aplikasi ini."<?= $invalid('description') ?>><?= e($app['description']) ?></textarea>
        <?= $field_error('description') ?>

      </div>

      <div class="field">
        <label for="app-action">Label tombol <span>opsional</span></label>
        <input class="input" id="app-action" name="action_label" type="text" maxlength="60" placeholder="Kosongkan untuk “Buka” + nama aplikasi" value="<?= e($app['action_label']) ?>"<?= $invalid('action_label') ?>>
        <?= $field_error('action_label') ?>

      </div>

      <fieldset class="field"<?= $invalid('icon') ?>>
        <legend>Ikon</legend>
        <div class="icon-picker">
<?php foreach (app_icons() as $key => $item): ?>
          <label title="<?= e($item['label']) ?>">
            <input type="radio" name="icon" value="<?= e($key) ?>"<?= $app['icon'] === $key ? ' checked' : '' ?>>
            <span><?= icon($key) ?><span class="sr-only"><?= e($item['label']) ?></span></span>
          </label>
<?php endforeach ?>
        </div>
        <?= $field_error('icon') ?>

      </fieldset>

      <div class="field">
        <label for="app-shot">Gambar tampilan <span>opsional</span></label>
        <div class="shot-field">
<?php $shot = app_shot($app); ?>
<?php if ($shot): ?>
          <img class="shot-now" src="../<?= e($shot) ?>" alt="Gambar tampilan saat ini">
<?php endif ?>
          <div class="shot-pick">
            <input id="app-shot" name="shot" type="file" accept="image/jpeg,image/png,image/webp"<?= $invalid('shot') ?>>
            <p class="field-hint">Tangkapan layar aplikasi, jadi latar panelnya di portal. JPG, PNG, atau WebP, paling besar 2 MB.</p>
<?php if ($shot): ?>
            <label class="shot-remove"><input type="checkbox" name="shot_remove" value="1"> Hapus gambar ini</label>
<?php endif ?>
          </div>
        </div>
        <?= $field_error('shot') ?>

      </div>

      <div class="checks-row">
        <label class="check">
          <input type="checkbox" name="is_active" value="1"<?= $app['is_active'] ? ' checked' : '' ?>>
          <i></i>
          <span><b>Tampil di portal</b><small>Muncul di bagian Sistem & Aplikasi.</small></span>
        </label>
        <label class="check">
          <input type="checkbox" name="show_in_quick" value="1"<?= $app['show_in_quick'] ? ' checked' : '' ?>>
          <i></i>
          <span><b>Footer</b><small>Ikut di daftar Sistem Kami di footer.</small></span>
        </label>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn--primary"><span>Simpan</span><?= icon('arrow') ?></button>
        <a class="btn btn--ghost" href="index.php"><span>Batal</span></a>
      </div>
    </form>
  </main>
<?php
cms_foot();
