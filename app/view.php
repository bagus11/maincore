<?php
declare(strict_types=1);

// Pieces of markup shared by the portal page and the CMS.

function e(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Address of a CSS or JS file with its last-change time attached, so browsers drop the old copy after a release. */
function asset(string $path, string $prefix = ''): string
{
    $time = @filemtime(APP_DIR . '/../public/' . $path);
    return e($prefix . $path . ($time ? '?v=' . $time : ''));
}

function icon(string $name, string $class = 'icon'): string
{
    return '<svg class="' . e($class) . '" aria-hidden="true"><use href="#i-' . e($name) . '" /></svg>';
}

/** Icons that belong to the interface itself, not offered in the CMS icon picker. */
function ui_icons(): array
{
    return [
        'arrow' => '<path d="M5 12h14M13 6l6 6-6 6" />',
        'out' => '<path d="M7 17 17 7M8 7h9v9" />',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16" />',
        'sun' => '<circle cx="12" cy="12" r="4" /><path d="M12 2v2M12 20v2M4.900 4.900l1.400 1.400M17.700 17.700l1.400 1.400M2 12h2M20 12h2M4.900 19.100l1.400-1.400M17.700 6.300l1.400-1.400" />',
        'moon' => '<path d="M20 14.500A8 8 0 0 1 9.500 4a8 8 0 1 0 10.500 10.500Z" />',
        'plus' => '<path d="M12 5v14M5 12h14" />',
        'up' => '<path d="M12 19V5M6 11l6-6 6 6" />',
        'down' => '<path d="M12 5v14M6 13l6 6 6-6" />',
        'edit' => '<path d="M4 20h4L19 9l-4-4L4 16ZM13.500 6.500l4 4" />',
        'trash' => '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5M14 11v5" />',
        'logout' => '<path d="M9 4H5v16h4M14 8l4 4-4 4M18 12H9" />',
        'eye' => '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" /><circle cx="12" cy="12" r="3" />',
        'note' => '<circle cx="12" cy="12" r="10" /><path d="M12 7v6M12 16.500v.01" />',
    ];
}

/** Every icon, drawn once at the top of the page and reused with icon(). */
function icon_sprite(): string
{
    $html = '<svg width="0" height="0" style="position:absolute" aria-hidden="true">';
    $all = ui_icons();
    foreach (app_icons() as $key => $item) $all[$key] = $item['svg'];
    foreach ($all as $key => $svg) {
        $html .= "\n    " . '<symbol id="i-' . e($key) . '" viewBox="0 0 24 24">' . $svg . '</symbol>';
    }
    return $html . "\n  </svg>";
}

/** One random value per page view: only inline scripts that carry it are allowed to run. */
function csp_nonce(): string
{
    static $nonce = null;
    return $nonce ??= base64_encode(random_bytes(18));
}

/**
 * Headers every page sends. The portal shares its address with the other in-house applications,
 * so a page may only load its own files and the fonts, may not be framed, and posts only to itself.
 */
function security_headers(bool $private = false): void
{
    header('Content-Type: text/html; charset=utf-8');
    header("Content-Security-Policy: default-src 'none'; script-src 'self' 'nonce-" . csp_nonce() . "'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; img-src 'self' data:; connect-src 'self'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    if ($private) header('Cache-Control: no-store');
}

/** Runs before the first paint so the page opens in the saved theme. */
function theme_boot(): string
{
    return '<script nonce="' . e(csp_nonce()) . '">' . <<<'HTML'
    (function () {
      var dark = true
      try {
        var saved = window.localStorage.getItem('ictpralon:theme')
        if (saved === 'light') dark = false
        else if (saved !== 'dark') dark = window.matchMedia('(prefers-color-scheme: dark)').matches
      } catch (e) {
        dark = true
      }
      var root = document.documentElement
      root.classList.add('js')
      root.classList.toggle('theme-dark', dark)
      root.classList.toggle('theme-light', !dark)
    })()
  </script>
HTML;
}

function fonts(): string
{
    return <<<'HTML'
<link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
HTML;
}

function theme_button(): string
{
    return '<button type="button" class="icon-btn" data-theme-toggle aria-label="Ganti tema">'
        . icon('sun', 'icon icon-sun') . icon('moon', 'icon icon-moon') . '</button>';
}

/** The backdrop of the hero and the login page: a dotted grid, circuit traces, packets moving on them. */
function hero_backdrop(): string
{
    $traces = [
        'M-20 150H250l60 60h300l60-60h550',
        'M-20 430H170l60 60h290l60-60h240l60-60h340',
        'M430-20v130l60 60v200l-60 60v290',
        'M950-20v210l-60 60v260l60 60v150',
        'M-20 610H330l60-60h370l60 60h400',
    ];
    $nodes = [[250, 150], [670, 150], [230, 490], [820, 430], [490, 170], [430, 430], [950, 190], [890, 510], [390, 550], [820, 610]];

    $html = '<div class="hero-bg" aria-hidden="true">' . "\n        " . '<div class="hero-glow"></div>' . "\n        " . '<div class="hero-grid"></div>'
        . "\n        " . '<svg class="hero-net" viewBox="0 0 1200 700" preserveAspectRatio="xMidYMid slice">';
    foreach ($traces as $d) $html .= "\n          " . '<path class="trace" d="' . $d . '" />';
    foreach ($nodes as [$x, $y]) $html .= "\n          " . '<rect class="node" x="' . ($x - 4) . '" y="' . ($y - 4) . '" width="8" height="8" rx="2" />';
    foreach ($traces as $i => $d) {
        $html .= "\n          " . '<circle class="packet" r="2.5"><animateMotion dur="' . (9 + $i * 2) . 's" begin="' . ($i * 1.7) . 's" repeatCount="indefinite" path="' . $d . '" /></circle>';
    }
    return $html . "\n        </svg>\n      </div>\n";
}

/** Opens a CMS page: head, icons, header bar. $user is null on the login page. */
function cms_head(string $title, ?array $user = null): void
{
    security_headers(true);
    ?>
<!DOCTYPE html>
<html lang="id" class="theme-dark">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($title) ?> - CMS ICT Pralon</title>
  <meta name="theme-color" content="#0B1018">
  <link href="../assets/img/favicon.png" rel="icon">
  <?= theme_boot() ?>

  <?= fonts() ?>

  <link href="<?= asset('assets/css/portal.css', '../') ?>" rel="stylesheet">
  <link href="<?= asset('assets/css/cms.css', '../') ?>" rel="stylesheet">
</head>

<body>
  <?= icon_sprite() ?>

  <header class="site-header">
    <div class="wrap">
      <a href="<?= $user ? 'index.php' : '../' ?>" class="brand" aria-label="ICT Pralon">
        <span class="brand-logo"><img src="../assets/img/icon.png" alt="Pralon"></span>
        <span class="brand-tag">CMS Portal</span>
      </a>

      <div class="header-actions cms-actions">
<?php if ($user): ?>
        <span class="cms-who"><b><?= e($user['name']) ?></b><small>NIK <?= e($user['nik']) ?></small></span>
<?php endif ?>
        <a class="btn btn--ghost btn--sm" href="../" target="_blank" rel="noopener"><span>Lihat portal</span><?= icon('out') ?></a>
        <?= theme_button() ?>

<?php if ($user): ?>
        <form method="post" action="logout.php">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <button type="submit" class="icon-btn" aria-label="Keluar" title="Keluar"><?= icon('logout') ?></button>
        </form>
<?php endif ?>
      </div>
    </div>
  </header>
<?php
}

function cms_foot(): void
{
    ?>

  <script src="<?= asset('assets/js/portal.js', '../') ?>"></script>
</body>

</html>
<?php
}

/** A one-line message box: 'ok' for done, 'error' for refused, '' for plain notes. */
function note(string $text, string $kind = ''): string
{
    $class = 'note cms-note' . ($kind ? ' cms-note--' . $kind : '');
    $role = $kind === 'error' ? 'alert' : 'status';
    return '<div class="' . $class . '" role="' . $role . '">' . icon('note') . '<span>' . e($text) . '</span></div>';
}
