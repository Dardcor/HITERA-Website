# PostgreSQL Lokal untuk HITERA

HITERA Laravel memakai **PostgreSQL sebagai database utama sejak awal**
(bukan SQLite), full local di mesin ini, agar nanti mudah dipindah ke
PostgreSQL di VPS tanpa mengubah kode/migrations.

## Konfigurasi yang dipakai

| Item | Nilai |
|---|---|
| Host | `127.0.0.1` (hanya lokal, tidak diekspos ke publik) |
| Port | `5433` (menghindari bentrok dengan PostgreSQL sistem di 5432) |
| Database | `hitera` |
| Database tes | `hitera_test` |
| User | `hitera` |
| Password | lokal, hanya di `.env` (tidak pernah di-commit) |

`.env` Laravel:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5433
DB_DATABASE=hitera
DB_USERNAME=hitera
DB_PASSWORD=<password lokalmu>
```

Di mesin Tiara setup ini **sudah terpasang dan terverifikasi** (2026-12-15):
PostgreSQL **16.16** user-space di `~/workspace/tools/postgresql/`,
cluster di `~/workspace/projects/HITERA-local/postgres-data/`, listen hanya
`127.0.0.1:5433`, auth `scram-sha-256`, database `hitera` + `hitera_test`.
Password lokal ada di `~/workspace/projects/HITERA-local/credentials.env`
(chmod 600, di luar repo) — salin nilainya ke `DB_PASSWORD` di `.env`.
Server tidak autostart saat reboot: jalankan `bin/pg-start.sh` bila perlu.

## Layout lokal (di luar repo)

Data dan script PostgreSQL lokal tinggal di luar repo agar tidak ikut ter-push:

```text
~/workspace/projects/HITERA-local/
├── bin/              # pg-init.sh, pg-start.sh, pg-stop.sh, pg-status.sh,
│                     # pg-backup.sh, pg-restore.sh
├── postgres-data/    # data directory cluster (persisten)
├── socket/           # unix socket
├── logs/             # log server
└── backups/          # hasil pg_dump (format custom)
```

Binary PostgreSQL user-space (bila tidak memakai paket sistem) ditaruh di
`~/workspace/tools/postgresql/`. Script di `HITERA-local/bin` mencari binary
di lokasi itu atau di `PATH`.

## Perintah harian

```bash
~/workspace/projects/HITERA-local/bin/pg-init.sh     # sekali: initdb + buat role/db
~/workspace/projects/HITERA-local/bin/pg-start.sh    # start (127.0.0.1:5433)
~/workspace/projects/HITERA-local/bin/pg-status.sh   # cek status
~/workspace/projects/HITERA-local/bin/pg-stop.sh     # stop
~/workspace/projects/HITERA-local/bin/pg-backup.sh   # pg_dump ke backups/
~/workspace/projects/HITERA-local/bin/pg-restore.sh backups/<file>.dump
```

Setelah PostgreSQL jalan:

```bash
php artisan migrate
php artisan serve
```

## Instalasi binary (bila belum ada)

Pilih salah satu:

1. **Paket sistem** (butuh sudo): `sudo apt install postgresql` lalu sesuaikan
   port cluster ke 5433 dan `listen_addresses = '127.0.0.1'`.
2. **User-space tanpa sudo**: unduh paket `postgresql-<versi>` + dependensinya
   (`apt-get download ...`), ekstrak dengan `dpkg-deb -x` ke
   `~/workspace/tools/postgresql`, lalu jalankan `pg-init.sh`.

Gunakan major version yang sama dengan yang akan dipakai di VPS
(mis. PostgreSQL 16/17) agar dump/restore mulus.

## Pindah ke VPS nanti

1. Pasang PostgreSQL major version yang sama di VPS.
2. Backup dari lokal: `pg-backup.sh` (atau `pg_dump -Fc hitera > hitera.dump`).
3. Salin file dump ke VPS, buat database + user di sana, lalu restore:
   `pg_restore -d hitera hitera.dump`.
4. Ubah `.env` Laravel di VPS (`DB_HOST`, `DB_PORT`, `DB_DATABASE`,
   `DB_USERNAME`, `DB_PASSWORD`), jalankan `php artisan migrate --force`
   untuk memastikan skema mutakhir.
5. Kode, migrations, dan query tidak perlu berubah — semuanya PostgreSQL-first
   (foreign key cascade, `numeric` untuk uang, `timestamptz`, `jsonb`,
   check constraint, index gabungan `user_id`+tanggal/status).
