<?php
declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

// The in-house applications come from the CMS (admin/). Quick access is the subset marked for it.
$apps = apps_public();
$quick = array_values(array_filter($apps, static fn(array $app): bool => (bool) $app['show_in_quick']));

security_headers();
?>
<!DOCTYPE html>
<html lang="id" class="theme-dark">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>ICT Pralon - Portal Sistem Internal</title>
  <meta name="description" content="Portal internal Departemen ICT Pralon — Development & Support. Akses Work Order, IMS, Partner Management, Bagspace, dan Snouty.">
  <meta name="keywords" content="ICT Pralon, Work Order, IMS, Partner Management, Bagspace, Snouty, IT Support">
  <meta name="theme-color" content="#0B1018">

  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <?= theme_boot() ?>

  <?= fonts() ?>

  <link href="<?= asset('assets/css/portal.css') ?>" rel="stylesheet">
</head>

<body>

  <?= icon_sprite() ?>

  <a class="skip" href="#main">Langsung ke isi</a>

  <header class="site-header">
    <div class="wrap">
      <a href="#hero" class="brand" aria-label="ICT Pralon, ke awal halaman">
        <span class="brand-logo"><img src="assets/img/icon.png" alt="Pralon"></span>
        <span class="brand-tag">ICT Portal</span>
      </a>

      <nav id="nav" class="nav" aria-label="Utama">
        <a href="#hero">Home</a>
        <a href="#services">Sistem</a>
        <a href="#about">Tentang</a>
        <a href="#faq">FAQ</a>
        <a href="#contact">Kontak</a>
      </nav>

      <div class="header-actions">
        <button type="button" class="icon-btn" data-theme-toggle aria-label="Ganti tema">
          <svg class="icon icon-sun"><use href="#i-sun" /></svg>
          <svg class="icon icon-moon"><use href="#i-moon" /></svg>
        </button>
        <a class="btn btn--primary btn--sm" href="https://ict.pralon.com/work-order" target="_blank" rel="noopener" aria-label="Laporkan kendala lewat Work Order">
          <svg class="icon"><use href="#i-ticket" /></svg>
          <span>Laporkan Kendala</span>
        </a>
        <button type="button" class="icon-btn nav-toggle" data-nav-toggle aria-controls="nav" aria-expanded="false" aria-label="Buka menu">
          <svg class="icon"><use href="#i-menu" /></svg>
        </button>
      </div>
    </div>
  </header>

  <main id="main">

    <!-- Hero -->
    <section id="hero" class="hero">
      <?= hero_backdrop() ?>

      <div class="wrap hero-main">
        <div class="hero-copy">
          <p class="hero-prompt"><span class="lamp is-on"></span><span><b>ict@pralon</b>:~$ portal --open</span></p>
          <h1 class="hero-word">Semua sistem Pralon, <span>satu jaringan.</span></h1>
          <p class="hero-lead">Portal Departemen ICT: pintu masuk ke seluruh sistem yang dibangun dan dirawat tim Development & Support.</p>
          <div class="hero-cta">
            <a class="btn btn--primary" href="#services"><span>Lihat Sistem</span><svg class="icon"><use href="#i-arrow" /></svg></a>
            <a class="btn btn--ghost" href="#contact"><span>Hubungi ICT</span></a>
          </div>
          <ul class="status" data-status="monitor/status.json" aria-label="Status layanan" hidden>
            <li data-status-key="server"><span class="lamp"></span>Server</li>
            <li data-status-key="ai"><span class="lamp"></span>Snouty</li>
            <li data-status-key="bagspace"><span class="lamp"></span>Bagspace</li>
            <li class="status-time" data-status-time></li>
          </ul>
        </div>

        <aside class="quick card" aria-labelledby="quick-title">
          <div class="quick-head">
            <span class="quick-dots"><i></i><i></i><i></i></span>
            <h2 class="cap" id="quick-title">akses-cepat</h2>
            <span class="cap"><b><?= sprintf('%02d', count($quick)) ?></b> sistem</span>
          </div>
<?php if ($quick): ?>
          <ul>
<?php foreach ($quick as $index => $app): ?>
            <li><a class="quick-link" href="<?= e($app['url']) ?>" target="_blank" rel="noopener">
              <span class="quick-num"><?= sprintf('%02d', $index + 1) ?></span>
              <span class="quick-name"><b><?= e($app['name']) ?></b><small><?= e(app_host($app['url'])) ?></small></span>
              <?= icon('out') ?>

            </a></li>
<?php endforeach ?>
          </ul>
<?php else: ?>
          <p class="quick-empty">Belum ada sistem di akses cepat.</p>
<?php endif ?>
        </aside>
      </div>

      <div class="wrap">
        <div class="hero-foot">
          <span>ICT Pralon · Development & Support</span>
          <span>Internal use only</span>
        </div>
      </div>
    </section>

    <!-- Systems -->
    <section id="services" class="section">
      <div class="wrap">
        <div class="sec-head reveal">
          <div>
            <p class="cap"><b>01</b> — Sistem & Aplikasi</p>
            <h2 class="sec-title">Semua sistem, <span>satu pintu.</span></h2>
          </div>
          <p class="sec-lead">Sistem inti yang dikelola ICT Pralon dan dapat diakses langsung oleh seluruh karyawan.</p>
        </div>

<?php if ($apps): ?>
        <div class="systems">
<?php foreach ($apps as $index => $app): ?>
          <a class="system card reveal" style="--d:<?= ($index % 3) * 0.06 ?>s" href="<?= e($app['url']) ?>" target="_blank" rel="noopener">
            <div class="system-top">
              <span class="system-icon"><?= icon(isset(app_icons()[$app['icon']]) ? $app['icon'] : 'globe') ?></span>
              <span class="cap">SYS-<?= sprintf('%02d', $index + 1) ?></span>
            </div>
            <h3><?= e($app['name']) ?></h3>
            <small class="system-host"><?= e(app_host($app['url'])) ?></small>
            <p><?= e($app['description']) ?></p>
            <div class="system-foot">
              <span><?= e(app_action($app)) ?></span>
              <?= icon('out') ?>

            </div>
          </a>
<?php endforeach ?>
        </div>
<?php else: ?>
        <p class="systems-empty">Belum ada sistem yang ditampilkan.</p>
<?php endif ?>      </div>
    </section>

    <!-- About -->
    <section id="about" class="section section--tint">
      <div class="wrap">
        <div class="split">
          <div class="split-lead reveal">
            <p class="cap"><b>02</b> — Siapa Kami</p>
            <h2 class="sec-title">Development & Support — menghubungkan <span>setiap sistem Pralon.</span></h2>
            <p>ICT Pralon memastikan setiap proses kerja — dari pelaporan kendala, pengelolaan barang, data mitra bisnis, hingga kolaborasi tim — berjalan di satu ekosistem yang saling terhubung.</p>
            <a class="btn btn--ghost" href="#services"><span>Lihat Sistem Kami</span><svg class="icon"><use href="#i-arrow" /></svg></a>
          </div>

          <ul class="split-body checks reveal" style="--d:.1s">
            <li><span class="cap">01</span><span>Satu pintu untuk seluruh kebutuhan IT, dari tiket hingga inventaris.</span></li>
            <li><span class="cap">02</span><span>Tim Development merancang dan mengembangkan sistem sesuai kebutuhan setiap divisi.</span></li>
            <li><span class="cap">03</span><span>Tim Support menangani kendala teknis dan operasional harian, termasuk pengelolaan barang consumable dan data mitra bisnis.</span></li>
          </ul>
        </div>

        <div class="pillars reveal" id="features">
          <div class="sec-head">
            <div>
              <p class="cap">Fitur Utama</p>
              <h3 class="sec-title">Tiga pilar kerja.</h3>
            </div>
            <p class="sec-lead">Tiga pilar yang menjadi fondasi kerja ICT Pralon dalam mendukung seluruh divisi perusahaan.</p>
          </div>

          <div class="cells">
            <article class="cell">
              <svg class="icon"><use href="#i-code" /></svg>
              <h3>Development</h3>
              <p>Membangun dan mengembangkan sistem internal sesuai kebutuhan bisnis Pralon, dari perencanaan hingga rilis.</p>
            </article>
            <article class="cell">
              <svg class="icon"><use href="#i-headset" /></svg>
              <h3>Support</h3>
              <p>Menangani tiket IT, permintaan barang consumable, dan operasional harian seluruh divisi.</p>
            </article>
            <article class="cell">
              <svg class="icon"><use href="#i-spark" /></svg>
              <h3>Inovasi AI</h3>
              <p>Menghadirkan Snouty, asisten AI internal yang membantu mempercepat pekerjaan tim Pralon.</p>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- Why one ecosystem -->
    <section id="more-features" class="section">
      <div class="wrap">
        <div class="split">
          <div class="split-lead reveal">
            <p class="cap"><b>03</b> — Ekosistem</p>
            <h2 class="sec-title">Kenapa ICT Pralon menjadi <span>satu ekosistem.</span></h2>
            <p>Setiap sistem yang kami bangun saling terhubung, sehingga data dan proses kerja tidak tercecer di berbagai tempat terpisah.</p>
          </div>

          <div class="split-body cells cells--2 reveal" style="--d:.1s">
            <article class="cell">
              <svg class="icon"><use href="#i-link" /></svg>
              <h3>Terintegrasi</h3>
              <p>Semua sistem berada di satu domain ict.pralon.com, memudahkan akses tanpa banyak login berbeda.</p>
            </article>
            <article class="cell">
              <svg class="icon"><use href="#i-refresh" /></svg>
              <h3>Selalu Diperbarui</h3>
              <p>Tim Development terus mengembangkan fitur baru sesuai kebutuhan yang berkembang.</p>
            </article>
            <article class="cell">
              <svg class="icon"><use href="#i-bolt" /></svg>
              <h3>Respons Cepat</h3>
              <p>Tim Support siap menindaklanjuti tiket dan permintaan secepat mungkin.</p>
            </article>
            <article class="cell">
              <svg class="icon"><use href="#i-cpu" /></svg>
              <h3>Didukung AI</h3>
              <p>Snouty membantu mempercepat pekerjaan rutin dengan bantuan asisten AI.</p>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="section section--tint">
      <div class="wrap">
        <div class="split">
          <div class="split-lead reveal">
            <p class="cap"><b>04</b> — FAQ</p>
            <h2 class="sec-title">Pertanyaan yang sering <span>diajukan.</span></h2>
          </div>

          <div class="split-body faq reveal" style="--d:.1s">
            <details open>
              <summary><span class="cap">01</span>Bagaimana cara melaporkan kendala IT?<i class="faq-mark" aria-hidden="true"></i></summary>
              <p>Laporkan melalui Work Order di ict.pralon.com/work-order. Tim Support akan menindaklanjuti tiket sesuai antrean.</p>
            </details>
            <details>
              <summary><span class="cap">02</span>Bagaimana cara mengajukan permintaan ATK atau barang consumable?<i class="faq-mark" aria-hidden="true"></i></summary>
              <p>Ajukan melalui IMS di ict.pralon.com/ims, mencakup kebutuhan seperti tinta, materai, dan alat tulis kantor.</p>
            </details>
            <details>
              <summary><span class="cap">03</span>Apa fungsi Partner Management?<i class="faq-mark" aria-hidden="true"></i></summary>
              <p>Digunakan untuk mengelola data mitra bisnis Pralon, baik customer maupun vendor, dalam satu sistem.</p>
            </details>
            <details>
              <summary><span class="cap">04</span>Apa itu Bagspace?<i class="faq-mark" aria-hidden="true"></i></summary>
              <p>Bagspace adalah ruang kolaborasi tim untuk manajemen proyek dan video conference, diakses di bagspace.pralon.co.id.</p>
            </details>
            <details>
              <summary><span class="cap">05</span>Apa itu Snouty?<i class="faq-mark" aria-hidden="true"></i></summary>
              <p>Snouty adalah AI pipe assistant, asisten berbasis AI untuk membantu pekerjaan tim Pralon, diakses di ai.pralon.co.id.</p>
            </details>
            <details>
              <summary><span class="cap">06</span>Siapa yang mengembangkan sistem-sistem ini?<i class="faq-mark" aria-hidden="true"></i></summary>
              <p>Seluruh sistem dibangun dan dikembangkan oleh tim Development ICT Pralon, sementara operasional harian ditangani oleh tim Support.</p>
            </details>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" class="section">
      <div class="wrap">
        <div class="sec-head reveal">
          <div>
            <p class="cap"><b>05</b> — Kata Pengguna</p>
            <h2 class="sec-title">Dipakai <span>setiap hari.</span></h2>
          </div>
          <p class="sec-lead">Testimoni dari karyawan Pralon yang menggunakan sistem ICT sehari-hari.</p>
        </div>

        <div class="quotes">
          <figure class="quote card reveal">
            <blockquote>Sejak ada Work Order, laporan kendala IT jadi jelas statusnya. Nggak perlu lagi chat sana-sini nunggu dibalas.</blockquote>
            <figcaption>
              <span class="quote-avatar" aria-hidden="true">BS</span>
              <span class="quote-who"><b>Budi Santoso</b><small>Staff Marketing</small></span>
            </figcaption>
          </figure>

          <figure class="quote card reveal" style="--d:.06s">
            <blockquote>Minta ATK sekarang tinggal buka IMS, prosesnya jauh lebih rapi dibanding dulu pakai form manual.</blockquote>
            <figcaption>
              <span class="quote-avatar" aria-hidden="true">RW</span>
              <span class="quote-who"><b>Rina Wijaya</b><small>Staff Finance</small></span>
            </figcaption>
          </figure>

          <figure class="quote card reveal" style="--d:.12s">
            <blockquote>Partner Management memudahkan kami mengecek data vendor tanpa harus tanya ke banyak divisi.</blockquote>
            <figcaption>
              <span class="quote-avatar" aria-hidden="true">AP</span>
              <span class="quote-who"><b>Andra Pratama</b><small>Staff Procurement</small></span>
            </figcaption>
          </figure>

          <figure class="quote card reveal">
            <blockquote>Bagspace sangat membantu koordinasi proyek lintas tim, sekalian dipakai untuk meeting online.</blockquote>
            <figcaption>
              <span class="quote-avatar" aria-hidden="true">MP</span>
              <span class="quote-who"><b>Melati Putri</b><small>Project Coordinator</small></span>
            </figcaption>
          </figure>

          <figure class="quote card reveal" style="--d:.06s">
            <blockquote>Snouty lumayan membantu buat cek hal-hal teknis dengan cepat tanpa harus nunggu balasan tim IT.</blockquote>
            <figcaption>
              <span class="quote-avatar" aria-hidden="true">YH</span>
              <span class="quote-who"><b>Yusuf Hakim</b><small>Staff Operasional</small></span>
            </figcaption>
          </figure>
        </div>
      </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="section section--tint">
      <div class="wrap">
        <div class="split">
          <div class="split-lead reveal" style="align-items:stretch">
            <p class="cap"><b>06</b> — Kontak</p>
            <h2 class="sec-title">Hubungi <span>ICT.</span></h2>
            <p>Butuh bantuan? Berikut cara menghubungi tim ICT Pralon.</p>

            <dl class="info">
              <div><dt class="cap">Lokasi</dt><dd>Kantor Pusat PT Pralon</dd></div>
              <div><dt class="cap">Ekstensi ICT</dt><dd>Ext. 123</dd></div>
              <div><dt class="cap">Email</dt><dd><a href="mailto:ict@pralon.co.id">ict@pralon.co.id</a></dd></div>
              <div><dt class="cap">Jam layanan</dt><dd>Senin – Jumat, 08.00 – 17.00 WIB</dd></div>
            </dl>

            <div class="note" style="margin-top:0">
              <b>Di luar jam layanan</b>
              <span>Untuk kendala mendesak di luar jam layanan, tetap ajukan tiket melalui Work Order dan akan ditindaklanjuti pada hari kerja berikutnya.</span>
            </div>
          </div>

          <form class="split-body form reveal" style="--d:.1s" action="forms/contact.php" method="post" data-ajax data-sent="Pesan Anda telah terkirim. Terima kasih!">
            <div class="form-row">
              <div class="field">
                <label for="contact-name">Nama</label>
                <input class="input" id="contact-name" type="text" name="name" placeholder="Nama Anda" autocomplete="name" required>
              </div>
              <div class="field">
                <label for="contact-email">Email</label>
                <input class="input" id="contact-email" type="email" name="email" placeholder="nama@pralon.co.id" autocomplete="email" required>
              </div>
            </div>
            <div class="field">
              <label for="contact-subject">Subjek</label>
              <input class="input" id="contact-subject" type="text" name="subject" placeholder="Subjek" required>
            </div>
            <div class="field">
              <label for="contact-message">Pesan</label>
              <textarea class="input" id="contact-message" name="message" rows="5" placeholder="Tulis pesan Anda" required></textarea>
            </div>
            <button type="submit" class="btn btn--primary"><span>Kirim Pesan</span><svg class="icon"><use href="#i-arrow" /></svg></button>
            <p class="form-status" role="status" aria-live="polite"></p>
          </form>
        </div>
      </div>
    </section>

  </main>

  <footer class="site-footer">
    <div class="wrap">
      <div class="footer-top">
        <div class="footer-about">
          <a href="#hero" class="footer-word">ICT <b>Pralon</b></a>
          <p>Kantor Pusat PT Pralon<br>Ekstensi <span>123</span><br>Email <span>ict@pralon.co.id</span></p>
        </div>

        <div class="footer-col">
          <h2 class="cap">Tautan</h2>
          <ul>
            <li><a href="#hero">Home</a></li>
            <li><a href="#about">Tentang Kami</a></li>
            <li><a href="#services">Sistem & Aplikasi</a></li>
            <li><a href="#faq">FAQ</a></li>
            <li><a href="#contact">Kontak</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h2 class="cap">Sistem Kami</h2>
          <ul>
<?php foreach ($quick as $app): ?>
            <li><a href="<?= e($app['url']) ?>" target="_blank" rel="noopener"><?= e($app['name']) ?></a></li>
<?php endforeach ?>
          </ul>
        </div>

        <div class="footer-col footer-news">
          <h2 class="cap">Info & Pengumuman ICT</h2>
          <p>Berlangganan untuk mendapatkan info pembaruan sistem dan pengumuman terbaru dari ICT Pralon.</p>
          <form class="subscribe" action="forms/newsletter.php" method="post" data-ajax data-sent="Permintaan berlangganan Anda telah terkirim. Terima kasih!">
            <div class="field">
              <label class="sr-only" for="news-email">Email</label>
              <input class="input" id="news-email" type="email" name="email" placeholder="nama@pralon.co.id" autocomplete="email" required>
            </div>
            <button type="submit" class="btn btn--ghost btn--sm">Berlangganan</button>
          </form>
          <p class="form-status" role="status" aria-live="polite"></p>
        </div>
      </div>

      <div class="footer-bottom">
        <span>© ICT Pralon<b> · Seluruh hak dilindungi</b> · <a class="foot-link" href="admin/">CMS</a></span>
        <a class="to-top" href="#hero">Ke atas <svg class="icon"><use href="#i-arrow" /></svg></a>
      </div>
    </div>
  </footer>

  <script src="<?= asset('assets/js/portal.js') ?>"></script>

</body>

</html>
