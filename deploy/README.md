# Deployment portal ICT

Portal dilayani di **https://ict.pralon.com/** dari host `192.168.1.9`, memakai pola yang sama
dengan Work Order, IMS, Partner Management, dan DigitalBook di host itu: container sendiri, lalu
nginx host memproksi ke sana.

## Bentuknya

| bagian | isi |
| --- | --- |
| container | `ict-portal-php` (dari `docker/php/Dockerfile`, `php:8.2-fpm-alpine`) dan `ict-portal-nginx` (`nginx:1.25-alpine`) |
| jaringan | `shared_network` (eksternal, dipakai bersama aplikasi lain di host itu) |
| port | `127.0.0.1:8089` → nginx host memproksi `/` dan `/admin/` ke sana (8084–8088 dan 8090 sudah dipakai aplikasi lain) |
| nginx host | `/etc/nginx/pralon-locations.conf`, dipakai server publik (`ict.pralon.com`) dan internal (`192.168.1.9`) |
| database | MySQL `192.168.1.136`, `work_order`: tabel `users` untuk login CMS, tabel `portal_apps` untuk daftar aplikasi |
| berkas | direktori proyek di-mount **read-only** ke container |

## Yang dijangkau browser

Hanya isi `public/`:

```
public/index.php     portal
public/admin/        CMS (login NIK)
public/assets/       CSS, JS, gambar
public/forms/        penerima form kontak
```

`app/` (kode dan pengaturan), `database/`, `deploy/`, `docker/`, dan `.git` ada di luar web root,
jadi tidak bisa diminta lewat URL apa pun.

## Pertama kali

Urutannya penting: sejak `git pull` sampai nginx host dimuat ulang, alamat `/` tidak punya halaman
(berkas `index.html` lama sudah tidak ada). Kerjakan langkah 1–4 sekali jalan.

1. Ambil kode dan buat pengaturan:

   ```bash
   cd /var/www/html/maincore        # direktori clone yang sekarang
   sudo git pull
   sudo cp app/config.example.php app/config.local.php
   sudo nano app/config.local.php   # host 192.168.1.136, user, password, daftar NIK admin
   ```

2. Jalankan container:

   ```bash
   sudo bash deploy/deploy.sh --no-pull
   ```

   Skripnya berhenti dengan status bukan nol bila portal tidak menjawab 200, atau bila
   `app/config.local.php`, `database/`, atau `.git` ternyata bisa diminta.

3. Arahkan nginx host: di `/etc/nginx/pralon-locations.conf`, ganti blok terakhir
   (`# ── Maincore / root`, `location / { try_files ... }`) dengan isi
   `deploy/nginx-host.conf.example`. Baris `root /var/www/html/maincore;` di `pralon.conf` dibiarkan:
   `/monitor/status.json` (ditulis `/usr/local/bin/monitor.sh`) masih dibaca dari sana.

   ```bash
   sudo nginx -t && sudo systemctl reload nginx
   ```

4. Cek dari luar:

   ```bash
   curl -sI https://ict.pralon.com/               # 200
   curl -sI https://ict.pralon.com/.git/HEAD      # 403
   curl -sI  https://ict.pralon.com/admin/        # 403: lewat alamat publik CMS selalu ditolak
   curl -skI https://192.168.1.9/admin/           # 302 ke login, hanya dari jaringan kantor
   ```

5. Buka `https://192.168.1.9/admin/` dari jaringan kantor (sertifikatnya self-signed, jadi browser
   memberi peringatan sekali), masuk dengan NIK, lalu tekan **Siapkan sekarang** untuk membuat tabel
   `portal_apps`. Sebelum itu portal menampilkan daftar bawaan.

## Kenapa CMS hanya lewat 192.168.1.9

Semua permintaan yang masuk lewat `ict.pralon.com` tiba di nginx dari gateway `192.168.1.1`, baik
yang berasal dari kantor maupun dari internet, jadi nginx tidak bisa membedakannya. Karena itu
gateway ditolak di `/admin/`, dan CMS hanya terbuka untuk komputer yang menghubungi host ini
langsung di jaringan kantor.

## Berkas di server yang bukan bagian dari repo

Di `/var/www/html/maincore` ada `monitor/status.json`, `api/ping.php`, dan `favicon.ico` yang tidak
ikut git. `git pull` tidak menyentuhnya. `monitor/status.json` tetap dilayani nginx host;
`api/ping.php` dan `favicon.ico` tidak lagi terjangkau setelah `/` diproksi ke container.

## Rilis berikutnya

```bash
cd /var/www/html/maincore
sudo bash deploy/deploy.sh
```

## User database

Pengaturan bisa memakai user MySQL mana pun yang boleh membaca `users` dan mengelola
`portal_apps`. Lebih aman user khusus daripada user dengan hak penuh:

```sql
CREATE USER 'portal'@'%' IDENTIFIED BY '...';
GRANT SELECT (id, name, nik, password, flg_aktif) ON work_order.users TO 'portal'@'%';
GRANT SELECT, INSERT, UPDATE, DELETE ON work_order.portal_apps TO 'portal'@'%';
```

`GRANT` pada `portal_apps` baru bisa dijalankan setelah tabelnya ada. Tabel dibuat oleh tombol
**Siapkan sekarang** (perlu hak `CREATE`), atau dengan menjalankan `database/portal_apps.sql`
sekali memakai user yang berhak, lalu masuk ke CMS dan tekan tombol itu untuk mengisi daftar awal.

## Di komputer sendiri

```bash
php -S 127.0.0.1:8000 -t public
```

## Yang tidak ikut git

`app/config.local.php` (kredensial database, contohnya di `app/config.example.php`) dan
`deploy/server.local` (akses SSH ke host, hanya ada di komputer pengembang).
