# HITERA — Laravel

Konversi penuh HITERA dari Next.js 14 ke **Laravel 12 (PHP 8.2+)** dengan desain,
logika, dan tampilan yang dipertahankan sama seperti versi sebelumnya
(Blade + Tailwind CSS + Vite, ikon Lucide, PWA).

Data tidak lagi disimpan di `localStorage` browser: semua data user
(transaksi, kesehatan, tugas, notifikasi, settings) disimpan di
**PostgreSQL lokal** — PostgreSQL-first sejak awal agar mudah dipindah ke VPS.
Lihat [docs/POSTGRESQL-LOCAL.md](docs/POSTGRESQL-LOCAL.md) dan
[CONVERSION_NOTES.md](CONVERSION_NOTES.md) untuk detail paritas & deviasi.

## Fitur

- **Keuangan**: saldo/pemasukan/pengeluaran, tambah & hapus transaksi,
  kategori per jenis, history dengan preset Minggu/Bulan/Tahun/Semua + filter.
- **Kesehatan**: air minum (gelas 250 ml), jam tidur, olahraga, catatan —
  satu catatan per hari (upsert), 7 record terakhir, history per rentang tanggal.
- **Tugas**: tambah, prioritas rendah/sedang/tinggi, deadline + jam,
  toggle selesai, filter semua/aktif/selesai, grouping per tanggal, history.
- **Dashboard**: sapaan per jam WIB, kartu saldo + grafik area tren 7 hari,
  ringkasan kesehatan & progress tugas.
- **Notifikasi**: riwayat in-app dengan status unread/read, peringatan deadline,
  toggle + jam pengingat per modul.
- **Pengaturan**: profil (username + nama lengkap), ganti password,
  bahasa 5 (Indonesia, English, Malaysia, Japan, China), tema gelap/terang,
  lokasi (geolocation), kontrol data (export/import JSON + hapus semua data).
- **Auth**: register/login username-atau-email, session Laravel,
  reset password via email (token sekali pakai).
- **PWA**: manifest + service worker, ikon `/logo.png`.

URL sama seperti versi Next.js: `/`, `/login`, `/register`, `/forgot-password`,
`/loading`, `/dashboard`, `/dashboard/keuangan(+/history)`,
`/dashboard/kesehatan(+/history)`, `/dashboard/tugas(+/history)`,
`/dashboard/notifikasi`, `/dashboard/pengaturan/...`.

## Menjalankan secara lokal

Prasyarat: PHP 8.2+, Composer, Node.js 18+, PostgreSQL (lihat
[docs/POSTGRESQL-LOCAL.md](docs/POSTGRESQL-LOCAL.md) untuk setup lokal
di `127.0.0.1:5433`, database `hitera`, user `hitera`).

```bash
composer install
cp .env.example .env        # sesuaikan DB_PASSWORD dengan password lokalmu
php artisan key:generate
php artisan migrate
npm install
npm run build               # atau: npm run dev
php artisan serve
```

Buka http://localhost:8000 — daftar akun baru, atau seed akun demo:

```bash
php artisan db:seed         # demo@hitera.test / password (ganti setelah login)
```

## Migrasi data dari versi lama (localStorage)

Di **Pengaturan → Kontrol Data** ada Export/Import JSON. Format import memakai
kunci localStorage lama:

```json
{
  "hitera_transaksi": [{ "jenis": "pengeluaran", "jumlah": 15000, "kategori": "Transport",
                          "deskripsi": "Bensin", "tanggal": "2026-12-14" }],
  "hitera_kesehatan": [{ "tanggal": "2026-12-14", "air_minum": 7, "jam_tidur": 8,
                          "olahraga_jam": 0, "olahraga_menit": 30, "catatan": "OK" }],
  "hitera_tugas": [{ "judul": "Tugas lama", "prioritas": "sedang", "status": "aktif",
                      "tanggal_target": "2026-12-14" }],
  "hitera_notifikasi_history": [{ "tipe": "tugas", "pesan": "...", "is_read": false }],
  "settings": { "bahasa": "id" },
  "profile": { "username": "dardcor", "full_name": "Dardcor" }
}
```

`user_id` di berkas diabaikan (data masuk ke akun yang login), duplikat dilewati,
dan akun/password lama tidak diimpor — buat akun baru di Laravel lalu import datanya.

## Tes

Tes memakai database PostgreSQL terpisah `hitera_test` (lihat `phpunit.xml`):

```bash
php artisan test
```

## Pindah ke VPS

Samakan major version PostgreSQL di VPS, `pg_dump` dari lokal, restore di VPS,
lalu ubah `.env` Laravel (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`,
`DB_PASSWORD`). Kode dan migrations tidak perlu berubah.
Detail: [docs/POSTGRESQL-LOCAL.md](docs/POSTGRESQL-LOCAL.md).
