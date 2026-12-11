<?php
declare(strict_types=1);

// The list of in-house applications: read for the portal page, edited from the CMS.

const APPS_TABLE = 'portal_apps';

/** Icons an application can carry, in the order the CMS offers them. */
function app_icons(): array
{
    return [
        'ticket' => ['label' => 'Tiket', 'svg' => '<path d="M3 9a3 3 0 0 1 0 6v3a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1v-3a3 3 0 0 1 0-6V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1Z" /><path d="M14 5v2M14 11v2M14 17v2" />'],
        'box' => ['label' => 'Barang', 'svg' => '<path d="M3 6h18v5H3z" /><path d="M5 11v8h14v-8M10 15h4" />'],
        'people' => ['label' => 'Orang', 'svg' => '<circle cx="9" cy="8" r="3.500" /><path d="M2.500 20c.6-3.600 3.200-5.500 6.500-5.500s5.900 1.900 6.500 5.500M16 4.700a3.500 3.500 0 0 1 0 6.600M18.500 14.900c1.700.8 2.700 2.500 3 5.100" />'],
        'board' => ['label' => 'Papan', 'svg' => '<rect x="3" y="4" width="5" height="16" /><rect x="9.500" y="4" width="5" height="9" /><rect x="16" y="4" width="5" height="12" />'],
        'cpu' => ['label' => 'AI', 'svg' => '<rect x="6" y="6" width="12" height="12" rx="1" /><rect x="9.500" y="9.500" width="5" height="5" /><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4" />'],
        'shield' => ['label' => 'Keamanan', 'svg' => '<path d="M12 3 4.500 6v5.500c0 4.600 3.100 8 7.500 9.500 4.400-1.500 7.500-4.900 7.500-9.500V6Z" /><path d="m9 12 2.200 2.200L15.200 10" />'],
        'globe' => ['label' => 'Web', 'svg' => '<circle cx="12" cy="12" r="9" /><path d="M3 12h18M12 3c2.500 2.700 3.800 5.700 3.800 9s-1.300 6.300-3.800 9c-2.500-2.700-3.800-5.700-3.800-9S9.500 5.700 12 3Z" />'],
        'file' => ['label' => 'Dokumen', 'svg' => '<path d="M6 3h8l4 4v14H6Z" /><path d="M14 3v4h4M9 12h6M9 16h6" />'],
        'book' => ['label' => 'Buku', 'svg' => '<path d="M5 4h13v16H7a2 2 0 0 1-2-2ZM5 18a2 2 0 0 1 2-2h11" />'],
        'chart' => ['label' => 'Grafik', 'svg' => '<path d="M4 20V4M4 20h16M8 16v-4M12 16V8M16 16v-6" />'],
        'calendar' => ['label' => 'Kalender', 'svg' => '<rect x="4" y="5" width="16" height="15" rx="1" /><path d="M4 10h16M8 3v4M16 3v4" />'],
        'chat' => ['label' => 'Obrolan', 'svg' => '<path d="M4 5h16v11H9l-5 4Z" />'],
        'wallet' => ['label' => 'Keuangan', 'svg' => '<path d="M4 7h15a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1ZM4 7V6a1 1 0 0 1 1-1h11v2M16 13h1" />'],
        'code' => ['label' => 'Kode', 'svg' => '<path d="m8 8-4 4 4 4M16 8l4 4-4 4M13.500 5l-3 14" />'],
        'headset' => ['label' => 'Bantuan', 'svg' => '<path d="M4 14v-2a8 8 0 0 1 16 0v2" /><rect x="3" y="13" width="4" height="6" rx="1" /><rect x="17" y="13" width="4" height="6" rx="1" /><path d="M20 19c0 1.700-2 2.500-5 2.500" />'],
        'spark' => ['label' => 'Kilau', 'svg' => '<path d="m12 3 1.800 5.200L19 10l-5.200 1.800L12 17l-1.800-5.200L5 10l5.200-1.800ZM19 16v4M17 18h4" />'],
        'link' => ['label' => 'Tautan', 'svg' => '<path d="M10 14a4 4 0 0 0 5.700 0l3-3a4 4 0 0 0-5.700-5.700l-1 1" /><path d="M14 10a4 4 0 0 0-5.700 0l-3 3a4 4 0 0 0 5.700 5.700l1-1" />'],
        'refresh' => ['label' => 'Sinkron', 'svg' => '<path d="M20 11A8 8 0 0 0 5.500 7.500L4 9M4 4v5h5M4 13a8 8 0 0 0 14.500 3.500L20 15M20 20v-5h-5" />'],
        'bolt' => ['label' => 'Kilat', 'svg' => '<path d="M13 2 5 13.500h6L10 22l8-11.500h-6Z" />'],
        'server' => ['label' => 'Server', 'svg' => '<rect x="3" y="4" width="18" height="7" rx="1.500" /><rect x="3" y="13" width="18" height="7" rx="1.500" /><path d="M7 7.500h.01M7 16.500h.01M11 7.500h6M11 16.500h6" />'],
        'database' => ['label' => 'Database', 'svg' => '<ellipse cx="12" cy="6" rx="8" ry="3" /><path d="M4 6v6c0 1.700 3.600 3 8 3s8-1.300 8-3V6M4 12v6c0 1.700 3.600 3 8 3s8-1.300 8-3v-6" />'],
        'cloud' => ['label' => 'Cloud', 'svg' => '<path d="M7 18a4.500 4.500 0 0 1-.5-9 6 6 0 0 1 11.600 1.500A3.800 3.800 0 0 1 17.500 18Z" />'],
        'wifi' => ['label' => 'Jaringan', 'svg' => '<path d="M2.500 9a14 14 0 0 1 19 0M5.500 12.500a9.500 9.500 0 0 1 13 0M8.500 16a5 5 0 0 1 7 0M12 19.500v.01" />'],
        'monitor' => ['label' => 'Monitor', 'svg' => '<rect x="3" y="4" width="18" height="12" rx="1.500" /><path d="M9 20h6M12 16v4" />'],
        'laptop' => ['label' => 'Laptop', 'svg' => '<path d="M5 6h14v10H5ZM2.500 19h19" />'],
        'printer' => ['label' => 'Printer', 'svg' => '<path d="M7 9V4h10v5M7 17H5a1 1 0 0 1-1-1v-6a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1h-2" /><rect x="7" y="14" width="10" height="6" />'],
        'camera' => ['label' => 'Kamera', 'svg' => '<path d="M4 8h3.500l1.500-2.500h6L16.500 8H20a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1Z" /><circle cx="12" cy="13" r="3.500" />'],
        'video' => ['label' => 'Video', 'svg' => '<rect x="3" y="6" width="12" height="12" rx="1.500" /><path d="m15 10.500 6-3.500v10l-6-3.500" />'],
        'lock' => ['label' => 'Kunci', 'svg' => '<rect x="5" y="11" width="14" height="10" rx="1.500" /><path d="M8 11V7.500a4 4 0 0 1 8 0V11M12 15v2.500" />'],
        'key' => ['label' => 'Akses', 'svg' => '<circle cx="8" cy="15" r="4" /><path d="m11 12 9-9M16 7l3 3M14 9l2 2" />'],
        'user' => ['label' => 'Karyawan', 'svg' => '<circle cx="12" cy="8" r="4" /><path d="M4 20.500c.8-4 3.900-6 8-6s7.200 2 8 6" />'],
        'mail' => ['label' => 'Email', 'svg' => '<rect x="3" y="5" width="18" height="14" rx="1.500" /><path d="m3.500 7 8.500 6 8.500-6" />'],
        'phone' => ['label' => 'Telepon', 'svg' => '<path d="M5 4h4l2 5-2.500 1.500a11 11 0 0 0 5 5L15 13l5 2v4a1 1 0 0 1-1 1A16 16 0 0 1 4 5a1 1 0 0 1 1-1Z" />'],
        'bell' => ['label' => 'Notifikasi', 'svg' => '<path d="M6 16v-5a6 6 0 0 1 12 0v5l1.500 2h-15ZM10 20.500a2 2 0 0 0 4 0" />'],
        'clipboard' => ['label' => 'Formulir', 'svg' => '<rect x="5" y="5" width="14" height="16" rx="1.500" /><path d="M9 3h6v4H9ZM9 12h6M9 16h4" />'],
        'folder' => ['label' => 'Arsip', 'svg' => '<path d="M3 6a1 1 0 0 1 1-1h5l2 2.500h9a1 1 0 0 1 1 1V18a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1Z" />'],
        'layers' => ['label' => 'Modul', 'svg' => '<path d="m12 3 9 5-9 5-9-5ZM3 12.500l9 5 9-5M3 17l9 5 9-5" />'],
        'search' => ['label' => 'Pencarian', 'svg' => '<circle cx="11" cy="11" r="6.500" /><path d="m16 16 4.500 4.500" />'],
        'gear' => ['label' => 'Pengaturan', 'svg' => '<circle cx="12" cy="12" r="3" /><path d="M12 2.500v3M12 18.500v3M2.500 12h3M18.500 12h3M5.300 5.300l2.100 2.100M16.600 16.600l2.100 2.100M5.300 18.700l2.100-2.100M16.600 7.400l2.100-2.100" />'],
        'wrench' => ['label' => 'Perbaikan', 'svg' => '<path d="M14.500 6a4.500 4.500 0 0 0-5.800 5.800L3 17.500 6.500 21l5.700-5.700A4.500 4.500 0 0 0 18 9.500l-3 3-3.500-3.500Z" />'],
        'cart' => ['label' => 'Pembelian', 'svg' => '<path d="M3 4h2.500l2.300 11h10.400l2-8H6.500" /><circle cx="9" cy="19" r="1.500" /><circle cx="17" cy="19" r="1.500" />'],
        'money' => ['label' => 'Keuangan', 'svg' => '<rect x="2.500" y="6" width="19" height="12" rx="1.500" /><circle cx="12" cy="12" r="2.500" /><path d="M6 9.500v5M18 9.500v5" />'],
        'truck' => ['label' => 'Pengiriman', 'svg' => '<path d="M2 6h12v10H2ZM14 9h4l4 4v3h-8Z" /><circle cx="6.500" cy="17.500" r="2" /><circle cx="17.500" cy="17.500" r="2" />'],
        'factory' => ['label' => 'Produksi', 'svg' => '<path d="M3 20V10l6 4v-4l6 4V5h5v15Z" /><path d="M7 17h.01M12 17h.01M17 17h.01" />'],
        'pipe' => ['label' => 'Pipa', 'svg' => '<path d="M3 8h8a5 5 0 0 1 5 5v8M3 14h6a1 1 0 0 1 1 1v6M3 6.500v9M8.500 21h9" />'],
        'flask' => ['label' => 'Laboratorium', 'svg' => '<path d="M9 3h6M10 3v6l-5.500 9.500a1 1 0 0 0 .9 1.500h13.200a1 1 0 0 0 .9-1.500L14 9V3M7.500 15h9" />'],
        'pin' => ['label' => 'Lokasi', 'svg' => '<path d="M12 21s7-6.200 7-11.500a7 7 0 0 0-14 0C5 14.800 12 21 12 21Z" /><circle cx="12" cy="9.500" r="2.500" />'],
        'home' => ['label' => 'Kantor', 'svg' => '<path d="m3 11 9-7.500 9 7.500M5.500 9.500V20h13V9.500M10 20v-6h4v6" />'],
    ];
}

/** The list the portal started with. Shown while the table does not exist, and seeded into it. */
function apps_defaults(): array
{
    $rows = [
        ['Work Order', 'Sistem tiketing IT support untuk melaporkan dan memantau penyelesaian kendala teknis.', 'https://ict.pralon.com/work-order', '', 'ticket', 1],
        ['IMS', 'Manajemen barang consumable seperti tinta, materai, dan alat tulis kantor (ATK).', 'https://ict.pralon.com/ims', '', 'box', 1],
        ['Partner Management', 'Pengelolaan data mitra bisnis Pralon, terbagi menjadi customer dan vendor.', 'https://ict.pralon.com/partner-management', '', 'people', 1],
        ['Bagspace', 'Ruang kolaborasi tim untuk manajemen proyek dan video conference.', 'https://bagspace.pralon.co.id', '', 'board', 1],
        ['Snouty', 'AI pipe assistant untuk membantu kebutuhan kerja tim Pralon sehari-hari.', 'https://ai.pralon.co.id', '', 'cpu', 1],
        ['Keamanan & Infrastruktur', 'Menjaga jaringan, server, dan keamanan sistem agar seluruh operasional berjalan stabil.', 'https://ict.pralon.com/work-order', 'Laporkan Kendala', 'shield', 0],
    ];
    $apps = [];
    foreach ($rows as $index => [$name, $description, $url, $label, $icon, $quick]) {
        $apps[] = [
            'id' => 0,
            'name' => $name,
            'description' => $description,
            'url' => $url,
            'action_label' => $label,
            'icon' => $icon,
            'show_in_quick' => $quick,
            'is_active' => 1,
            'sort_order' => $index + 1,
        ];
    }
    return $apps;
}

/** "https://ict.pralon.com/work-order/" reads as "ict.pralon.com/work-order". */
function app_host(string $url): string
{
    $parts = parse_url($url);
    if (empty($parts['host'])) return $url;
    $host = preg_replace('/^www\./', '', $parts['host']);
    return $host . rtrim($parts['path'] ?? '', '/');
}

function app_action(array $app): string
{
    return $app['action_label'] !== '' ? $app['action_label'] : 'Buka ' . $app['name'];
}

function apps_table_exists(): bool
{
    $found = db()->prepare('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?');
    $found->execute([APPS_TABLE]);
    return (int) $found->fetchColumn() > 0;
}

/**
 * What the portal page shows: the active applications in order. When the database cannot be
 * reached or the table is not there yet, the page still opens with the built-in list.
 */
function apps_public(): array
{
    try {
        return db()->query('SELECT * FROM ' . APPS_TABLE . ' WHERE is_active = 1 ORDER BY sort_order, id')->fetchAll();
    } catch (Throwable $error) {
        error_log('ICT portal: built-in app list used: ' . $error->getMessage());
        return apps_defaults();
    }
}

function apps_all(): array
{
    return db()->query('SELECT * FROM ' . APPS_TABLE . ' ORDER BY sort_order, id')->fetchAll();
}

function app_find(int $id): ?array
{
    $found = db()->prepare('SELECT * FROM ' . APPS_TABLE . ' WHERE id = ?');
    $found->execute([$id]);
    return $found->fetch() ?: null;
}

/** Creates the table and fills it with the list the portal started with. */
function apps_install(int $nik): void
{
    db()->exec(file_get_contents(APP_DIR . '/../database/portal_apps.sql'));
    if ((int) db()->query('SELECT COUNT(*) FROM ' . APPS_TABLE)->fetchColumn() > 0) return;
    foreach (apps_defaults() as $app) app_save($app, null, $nik);
}

/** Checks what the form sent. Returns the cleaned values and a message per field that is wrong. */
function app_validate(array $input): array
{
    // Bytes that are not valid UTF-8 are dropped first, so the pattern below always has text to work on.
    $text = static fn(string $key): string => trim((string) preg_replace('/\s+/u', ' ', mb_scrub((string) ($input[$key] ?? ''), 'UTF-8')));
    $app = [
        'name' => $text('name'),
        'description' => $text('description'),
        'url' => trim((string) ($input['url'] ?? '')),
        'action_label' => $text('action_label'),
        'icon' => (string) ($input['icon'] ?? ''),
        'show_in_quick' => empty($input['show_in_quick']) ? 0 : 1,
        'is_active' => empty($input['is_active']) ? 0 : 1,
    ];

    $errors = [];
    if ($app['name'] === '') $errors['name'] = 'Isi nama aplikasi.';
    elseif (mb_strlen($app['name']) > 80) $errors['name'] = 'Nama paling panjang 80 karakter.';

    if (mb_strlen($app['description']) > 255) $errors['description'] = 'Deskripsi paling panjang 255 karakter.';
    if (mb_strlen($app['action_label']) > 60) $errors['action_label'] = 'Label tombol paling panjang 60 karakter.';

    $scheme = strtolower((string) parse_url($app['url'], PHP_URL_SCHEME));
    if ($app['url'] === '') $errors['url'] = 'Isi alamat aplikasi.';
    elseif (strlen($app['url']) > 255) $errors['url'] = 'Alamat paling panjang 255 karakter.';
    elseif (!in_array($scheme, ['http', 'https'], true) || !filter_var($app['url'], FILTER_VALIDATE_URL)) {
        $errors['url'] = 'Alamat harus lengkap, diawali http:// atau https://.';
    }

    if (!isset(app_icons()[$app['icon']])) $errors['icon'] = 'Pilih salah satu ikon.';

    return [$app, $errors];
}

/** Adds an application at the end of the list, or changes the one with this id. */
function app_save(array $app, ?int $id, int $nik): int
{
    $values = [$app['name'], $app['description'], $app['url'], $app['action_label'], $app['icon'], (int) $app['show_in_quick'], (int) $app['is_active'], $nik];
    if ($id === null) {
        $order = (int) db()->query('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM ' . APPS_TABLE)->fetchColumn();
        $insert = db()->prepare('INSERT INTO ' . APPS_TABLE . ' (name, description, url, action_label, icon, show_in_quick, is_active, updated_by, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $insert->execute([...$values, $order]);
        return (int) db()->lastInsertId();
    }
    $update = db()->prepare('UPDATE ' . APPS_TABLE . ' SET name = ?, description = ?, url = ?, action_label = ?, icon = ?, show_in_quick = ?, is_active = ?, updated_by = ? WHERE id = ?');
    $update->execute([...$values, $id]);
    return $id;
}

function app_delete(int $id): void
{
    db()->prepare('DELETE FROM ' . APPS_TABLE . ' WHERE id = ?')->execute([$id]);
    app_shot_remove($id);
}

// A picture of the application's own screen, shown behind its panel on the portal. One file per
// application in public/shots, named after the row's id; the name never comes from the upload.
const SHOTS_DIR = __DIR__ . '/../public/shots';
const SHOT_TYPES = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
const SHOT_MAX_BYTES = 2 * 1024 * 1024;

/** Address of the application's picture, from the web root, or null when it has none. */
function app_shot(array $app): ?string
{
    if (empty($app['id'])) return null;
    foreach (SHOT_TYPES as $extension) {
        $file = SHOTS_DIR . '/' . (int) $app['id'] . '.' . $extension;
        if (is_file($file)) return 'shots/' . (int) $app['id'] . '.' . $extension . '?v=' . filemtime($file);
    }
    return null;
}

/** Looks at an uploaded picture. Returns [extension or null when nothing was sent, error or null]. */
function app_shot_check(?array $upload): array
{
    $too_big = 'Gambar paling besar 2 MB.';
    if (!$upload || !isset($upload['error']) || is_array($upload['error']) || $upload['error'] === UPLOAD_ERR_NO_FILE) return [null, null];
    if ($upload['error'] === UPLOAD_ERR_INI_SIZE || $upload['error'] === UPLOAD_ERR_FORM_SIZE) return [null, $too_big];
    if ($upload['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($upload['tmp_name'])) return [null, 'Gambar gagal diunggah. Coba lagi.'];
    if ($upload['size'] > SHOT_MAX_BYTES) return [null, $too_big];

    $info = @getimagesize($upload['tmp_name']);
    if (!$info || !isset(SHOT_TYPES[$info[2]])) return [null, 'Gambar harus berupa JPG, PNG, atau WebP.'];
    if ($info[0] < 320 || $info[1] < 200) return [null, 'Gambar terlalu kecil. Paling kecil 320 × 200 piksel.'];
    if ($info[0] > 6000 || $info[1] > 6000) return [null, 'Gambar terlalu besar. Paling besar 6000 piksel per sisi.'];

    return [SHOT_TYPES[$info[2]], null];
}

function app_shot_store(int $id, array $upload, string $extension): bool
{
    $target = SHOTS_DIR . '/' . $id . '.' . $extension;
    if (!is_dir(SHOTS_DIR) || !is_writable(SHOTS_DIR) || !move_uploaded_file($upload['tmp_name'], $target . '.new')) return false;
    app_shot_remove($id);
    rename($target . '.new', $target);
    @chmod($target, 0644);
    return true;
}

function app_shot_remove(int $id): void
{
    foreach (SHOT_TYPES as $extension) {
        $file = SHOTS_DIR . '/' . $id . '.' . $extension;
        if (is_file($file)) @unlink($file);
    }
}

/** Flips "is_active" or "show_in_quick". */
function app_toggle(int $id, string $field, int $nik): void
{
    if (!in_array($field, ['is_active', 'show_in_quick'], true)) return;
    db()->prepare('UPDATE ' . APPS_TABLE . " SET $field = 1 - $field, updated_by = ? WHERE id = ?")->execute([$nik, $id]);
}

/** Moves an application one place up (-1) or down (+1), then renumbers the whole list 1..n. */
function app_move(int $id, int $step): void
{
    $ids = array_map('intval', array_column(apps_all(), 'id'));
    $from = array_search($id, $ids, true);
    $to = $from === false ? -1 : $from + $step;
    if ($from === false || $to < 0 || $to >= count($ids)) return;
    [$ids[$from], $ids[$to]] = [$ids[$to], $ids[$from]];

    $pdo = db();
    $pdo->beginTransaction();
    $set = $pdo->prepare('UPDATE ' . APPS_TABLE . ' SET sort_order = ? WHERE id = ?');
    foreach ($ids as $index => $appId) $set->execute([$index + 1, $appId]);
    $pdo->commit();
}
