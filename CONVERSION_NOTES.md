# Catatan Konversi HITERA: Next.js → Laravel

Tanggal: 2026-12-15. Target lokal: `~/workspace/projects/HITERA-Laravel`.
Sumber dibaca sebagai teks saja (tidak di-install/build/dijalankan) dan tidak diubah.
**Belum ada push ke GitHub** — branch `new`/`backup`/`main` tidak disentuh dari sini.

## Arsitektur

- Laravel 12, PHP 8.2+ (terverifikasi PHP 8.4.23 user-space), Blade + Tailwind CSS 3
  via Vite, ikon Lucide JS (`data-lucide`), vanilla JS untuk modal/toast/tema/stepper.
- Database **PostgreSQL-first**: `DB_CONNECTION=pgsql`, `127.0.0.1:5433`,
  database `hitera`, user `hitera` (lihat `docs/POSTGRESQL-LOCAL.md`).
  Migrations memakai foreign key cascade, index gabungan `user_id`+tanggal/status,
  enum + check constraint PostgreSQL, `numeric(15,2)` untuk uang, `date`/`timestamptz`,
  `jsonb` untuk settings/metadata, `unique(user_id, tanggal)` untuk kesehatan harian.
  Skema: `users`, `user_settings`, `transaksi`, `data_kesehatan`, `tugas`,
  `notifikasi`, `sessions`, `cache`/`cache_locks`, `jobs`/`job_batches`/`failed_jobs`,
  `password_reset_tokens`.
- Auth session Laravel (hashing bcrypt), policy ownership per user untuk
  transaksi/kesehatan/tugas, form request validation.
- Grafik area saldo Recharts diganti SVG server-rendered (gradien biru, tanpa sumbu/
  tooltip, titik hanya di ujung) dengan data tren 7 hari yang sama.
- PWA: `public/manifest.json` + service worker custom `public/sw.js`
  (network-first halaman, cache-first aset; data dashboard tidak di-cache).
- 5 bahasa (id/en/ms/ja/zh) digenerate dari `translations.ts` sumber ke
  `lang/*/hitera.php` (165 kunci; en 164, fallback ke id seperti sumber).
- Import/export JSON format kunci localStorage lama di Pengaturan → Kontrol Data.

## Parity checklist (URL & fitur)

- [x] `/` landing (nav, hero, 3 fitur, 3 keunggulan, footer, teks & class sama)
- [x] `/login`, `/register`, `/forgot-password`, `/loading` (2 detik → dashboard)
- [x] `/dashboard` sapaan jam WIB, kartu saldo+grafik, kesehatan, progress tugas,
      tugas utama maks 5, distribusi arus kas
- [x] `/dashboard/keuangan` navigator tanggal, kartu saldo/pemasukan/pengeluaran,
      tambah (modal, toggle jenis, kategori per jenis) & hapus transaksi
- [x] `/dashboard/keuangan/history` preset Semua/Minggu/Bulan/Tahun, filter
      tanggal+jenis, grouping per tanggal + total harian
- [x] `/dashboard/kesehatan` navigator tanggal, grid metrik, form stepper
      air/tidur/olahraga/catatan, upsert per hari, 7 record terakhir
- [x] `/dashboard/kesehatan/history` preset + filter tanggal, kartu metrik per hari
- [x] `/dashboard/tugas` tab semua/aktif/selesai, grouping tanggal_target,
      tambah (prioritas, deadline+jam), toggle selesai, hapus, overdue merah
- [x] `/dashboard/tugas/history` preset + filter status (termasuk Ditunda), read-only
- [x] `/dashboard/notifikasi` riwayat, unread biru-dim vs read opacity,
      ikon per tipe, tandai terbaca setelah dibuka, titik merah di topbar
- [x] `/dashboard/pengaturan` menu 7 baris + versi + modal logout
- [x] `.../profil` username + nama lengkap, ganti password
- [x] `.../bahasa` 5 bahasa + bendera flagcdn, klik langsung ganti
- [x] `.../lokasi` toggle geolocation + koordinat/status
- [x] `.../notifikasi` 3 kartu toggle + jam (08:00/09:00/07:00), simpan langsung
- [x] `.../kontrol-data` zona bahaya + modal konfirmasi + export/import JSON
- [x] Sidebar collapse 256/80px, topbar desktop/mobile (mobile hilang di beranda),
      mobile nav 5 item, tema gelap/terang, toast, modal bottom-sheet mobile,
      format Rupiah `Rp 1.500.000`, tanggal WIB, manifest/service worker

## Deviasi (disengaja, demi keamanan/kebenaran)

1. **Password tidak lagi dikirim ke Discord webhook.** Sumber mengirim email +
   password plaintext ke webhook publik saat login/register. Di Laravel webhook
   (opsional, server-side, env `DISCORD_WEBHOOK_URL`) hanya menerima ringkasan
   aktivitas non-sensitif. Password lama harus dianggap berpotensi terekspos;
   hash SHA-256 lama tidak dimigrasi — user membuat akun baru lalu import data.
2. **Forgot-password & ganti password benar-benar berfungsi** (sumber dummy):
   reset via token email sekali pakai (halaman `/reset-password/{token}` baru),
   layar "Email Terkirim" dipertahankan dan ditampilkan tanpa membocorkan
   keberadaan akun. Ganti password min 8 + konfirmasi, pesan sama seperti sumber.
3. **Notifikasi benar-benar dibuat** (sumber tidak pernah membuat notifikasi):
   dibuat saat CRUD keuangan/kesehatan/tugas & deadline jatuh tempo/overdue,
   hanya bila toggle per modul (atau master) aktif — default mati seperti sumber,
   jadi tidak muncul sampai user mengaktifkannya.
4. **History keuangan menampilkan data yang benar.** Sumber membaca kunci
   localStorage yang salah (`hitera_keuangan_transaksi`) sehingga selalu kosong.
5. **Data kesehatan terfilter per user.** Sumber tidak memfilter `user_id`
   sehingga data bocor antar akun lokal.
6. **Label kesehatan yang hilang di kamus** (`water_short`, `sleep_short`,
   `exercise_short`, `notes_label`) kini memakai label yang dimaksud
   (`water`/`sleep`/`exercise`/`notes`), bukan menampilkan kunci mentah.
7. **Export/import JSON ditambahkan** (sumber tidak punya); import mengabaikan
   `user_id`, melewati duplikat, tidak mengimpor akun/password.
8. **Hapus semua data** juga menghapus notifikasi & me-reset settings
   (sumber menyisakannya); akun/profil tetap dipertahankan seperti sumber.
9. Perilaku sumber yang dipertahankan apa adanya: navigator tanggal keuangan
   tidak memfilter daftar/total (semua waktu); judul topbar halaman notifikasi
   = "Beranda"; status tugas `ditunda` ada di skema/history tanpa setter UI;
   `waktu_deadline` disimpan tanpa ditampilkan; deadline hari ini tampil
   overdue; teks landing masih menyebut localStorage/Next.js 14 demi paritas
   visual (perlu keputusan user bila mau diperbarui); CSS yatim `src/css/**`
   (ungu glassmorphism) tidak dimuat karena tidak dipakai aplikasi sumber.

## Cara menjalankan

Lihat README.md. Ringkas: start PostgreSQL lokal
(`~/workspace/projects/HITERA-local/bin/pg-start.sh`), `composer install`,
`cp .env.example .env` + isi `DB_PASSWORD` dari
`~/workspace/projects/HITERA-local/credentials.env`, `php artisan key:generate`,
`php artisan migrate`, `npm install && npm run build`, `php artisan serve`.
Akun demo opsional: `php artisan db:seed` → `demo@hitera.test` / `password`
(ganti setelah login).

## Hasil verifikasi (2026-12-15, mesin ini)

- PHP 8.4.23 + Composer 2.11.4 user-space; `composer install` sukses
  (Laravel 12, package discover OK). Sintaks 73 file PHP: lolos `php -l`.
- `php artisan route:list`: 40 route, semua URL target terdaftar.
- `php artisan view:cache`: semua Blade ter-compile.
- `npm install && npm run build`: sukses (Vite 6, CSS 32,8 kB, JS 27,9 kB);
  ikon Lucide termasuk alias lama (CheckSquare/Edit3/CheckCircle2) ter-resolve.
- PostgreSQL 16.16 lokal terpasang user-space, listen hanya `127.0.0.1:5433`,
  db `hitera` + `hitera_test` (detail & script di `HITERA-local/bin/pg-*.sh`).
- `php artisan migrate` di `hitera`: 9 migration sukses termasuk check constraint.
- `php artisan test` (PostgreSQL `hitera_test`): **22 passed, 110 assertions**
  (auth, keuangan, kesehatan, tugas, pengaturan, notifikasi, import/export).
- Smoke test HTTP (`artisan serve` + curl): `/`, `/login`, `/register`,
  `/forgot-password`, `/loading`, `/manifest.json`, `/sw.js` → 200;
  login demo → 302 ke `/dashboard`; semua halaman dashboard/pengaturan → 200.

**Belum terverifikasi:** perbandingan visual berdampingan (tidak ada browser
headless di mesin ini; sumber juga tidak boleh dijalankan), perilaku JS di
browser nyata (modal/toast/stepper/geolocation/service worker), pengiriman
email reset sungguhan (mailer default `log`), dan tampilan di lebar
tablet/mobile serta tema terang. Jadi klaimnya: struktur, class, teks, dan
logika disalin sedekat mungkin dan teruji fungsional, tetapi belum terbukti
"sama persis" secara visual piksel-per-piksel.

## Kesiapan push ke branch `new`

Siap di-push oleh parent setelah review. Isi target: ~135 file
(app, bootstrap, config, database, docs, lang, public, resources, routes,
tests, composer.json/lock, package.json/lock, vite/tailwind/postcss config,
`.env.example`, `.gitignore`, `phpunit.xml`, README, CONVERSION_NOTES).
Jangan ikutkan: `.env` (ada lokal, gitignored), `vendor/`, `node_modules/`,
`public/build/`, data/backup PostgreSQL, kredensial.

File lama Next.js yang perlu dihapus dari branch `new` saat push:
`src/**`, `next.config.mjs`, `tsconfig.json`, `tailwind.config.ts`,
`postcss.config.mjs`, `.eslintrc.json`, `public/workbox-f1770938.js`
(`package.json`/`package-lock.json`/`README.md`/`.env.example`/`.gitignore`/
`public/manifest.json`/`public/sw.js` ditimpa versi Laravel).

Aset biner yang harus dipertahankan dari branch sumber:
**`public/logo.png`** (dipakai favicon, logo sidebar/auth/loading, ikon PWA).
Font Geist di `src/app/fonts/` tidak diperlukan (versi Laravel memakai Inter,
sama seperti tampilan aktif sumber).
