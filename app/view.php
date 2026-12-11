<?php
declare(strict_types=1);

// Pieces of markup shared by the portal page and the CMS.

function e(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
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
  <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700&family=Geist+Mono:wght@400;500&display=swap" rel="stylesheet">
HTML;
}

function theme_button(): string
{
    return '<button type="button" class="icon-btn" data-theme-toggle aria-label="Ganti tema">'
        . icon('sun', 'icon icon-sun') . icon('moon', 'icon icon-moon') . '</button>';
}

/** The falling-line backdrop of the hero and the login page. */
function hero_backdrop(): string
{
    return <<<'HTML'
<div class="hero-bg" aria-hidden="true">
        <div class="hero-glow"></div>
        <div class="hero-cols">
          <span class="hero-pulse" style="--col:1; animation-duration:8s; animation-delay:.4s"></span>
          <span class="hero-pulse" style="--col:3; animation-duration:11s; animation-delay:2.600s"></span>
          <span class="hero-pulse" style="--col:5; animation-duration:9s; animation-delay:5.100s"></span>
          <span class="hero-pulse" style="--col:8; animation-duration:12s; animation-delay:1.500s"></span>
          <span class="hero-pulse" style="--col:10; animation-duration:10s; animation-delay:7.200s"></span>
        </div>
      </div>
HTML;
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
  <meta name="theme-color" content="#0A0A0B">
  <link href="../assets/img/favicon.png" rel="icon">
  <?= theme_boot() ?>

  <?= fonts() ?>

  <link href="../assets/css/portal.css" rel="stylesheet">
  <link href="../assets/css/cms.css" rel="stylesheet">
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

  <script src="../assets/js/portal.js"></script>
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
