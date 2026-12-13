# Mini Katalog Produk UMKM

Aplikasi web katalog produk UMKM yang dibangun menggunakan Laravel 12. Aplikasi ini memungkinkan pengunjung melihat, mencari, memfilter, dan mengurutkan produk UMKM. Admin dapat mengelola data produk, kategori, tag, foto produk, serta pesan dari pengunjung.

## 1. Teknologi yang Digunakan

- **Framework:** Laravel 12
- **Bahasa Pemrograman:** PHP
- **Database:** SQLite
- **Frontend:** Blade, HTML, CSS
- **Containerization:** Docker dan Docker Compose
- **Web Server:** Apache
- **API:** REST API berbasis JSON
- **Queue:** Database Queue
- **Cache:** Laravel Cache

## 2. Fitur Aplikasi

### Pengunjung
- Melihat katalog produk UMKM.
- Melihat detail produk.
- Melihat foto dan galeri produk.
- Mencari produk berdasarkan nama.
- Memfilter produk berdasarkan kategori.
- Mengurutkan produk berdasarkan nama dan harga.
- Melihat daftar produk dengan pagination.
- Mengirim pesan melalui formulir kontak.

### Admin
- Login ke halaman administrator.
- Melihat dashboard dan ringkasan data.
- Mengelola produk (Create, Read, Update, Delete).
- Mengelola foto utama dan galeri produk.
- Mengelola produk beserta kategori dan tag yang terkait.
- Melihat pesan masuk.
- Membuka detail pesan.
- Menandai pesan sebagai sudah dibaca.
- Menghapus pesan.

### REST API
- Mengambil daftar produk.
- Mengambil detail produk.
- Menggunakan format respons JSON.
- Mendukung pagination.
- Menggunakan rate limiting.
- Menggunakan cache untuk data API.

### Cache dan Queue
- Cache daftar produk API selama 10 menit.
- Cache detail produk API selama 10 menit.
- Invalidasi cache ketika data produk atau gambar mengalami perubahan.
- Pemrosesan notifikasi pesan kontak menggunakan database queue.
- Pencatatan hasil pemrosesan job pada log.
- Pengujian job gagal dan penyimpanan pada tabel failed_jobs.

## 3. Struktur Database

Tabel utama yang digunakan:

| Tabel | Keterangan |
|---|---|
| users | Data pengguna dan administrator |
| categories | Data kategori produk |
| items | Data produk UMKM |
| tags | Data tag produk |
| item_tag | Relasi many-to-many produk dan tag |
| item_images | Data foto galeri produk |
| contacts | Data pesan dari pengunjung |
| jobs | Antrean pekerjaan |
| failed_jobs | Pekerjaan yang gagal diproses |
| cache | Penyimpanan cache |
| sessions | Data sesi pengguna |

### Entity Relationship Diagram (ERD)

Berikut merupakan diagram relasi antarentitas pada aplikasi Mini Katalog Produk UMKM.

![ERD Mini Katalog UMKM](docs/erd-mini-katalog.png)

## 4. Persyaratan Sistem

Untuk menjalankan aplikasi secara lokal:
- PHP yang kompatibel dengan Laravel 12.
- Composer.
- SQLite.
- Web browser.

Untuk menjalankan menggunakan Docker:
- Docker Desktop.
- Docker Compose.

## 5. Instalasi Lokal

1. Clone atau salin proyek ke komputer.
2. Masuk ke direktori proyek:

   ```bash
   cd mini-katalog
   ```

3. Instal dependensi:

   ```bash
   composer install
   ```

4. Salin file konfigurasi:

   ```bash
   cp .env.example .env
   ```

   Pada Windows PowerShell, dapat menggunakan:

   ```powershell
   Copy-Item .env.example .env
   ```

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Atur konfigurasi database SQLite pada `.env`:

   ```env
   DB_CONNECTION=sqlite
   DB_DATABASE=database/database.sqlite
   ```

   Pastikan file database SQLite tersedia sebelum menjalankan migrasi.

7. Jalankan migrasi dan seeder:

   ```bash
   php artisan migrate --seed
   ```

   **Catatan:** Jika database sudah berisi data, jangan menjalankan migrasi ulang atau menghapus database tanpa membuat backup terlebih dahulu.

8. Buat symbolic link untuk penyimpanan gambar:

   ```bash
   php artisan storage:link
   ```

9. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

10. Buka aplikasi melalui:

    `http://127.0.0.1:8000`

## 6. Menjalankan dengan Docker Compose

Proyek ini menyediakan Dockerfile dan docker-compose.yml untuk menjalankan aplikasi menggunakan container.

1. Pastikan Docker Desktop sudah berjalan.
2. Buka terminal pada direktori proyek.
3. Pastikan file `.env` tersedia dan konfigurasi database sudah sesuai.
4. Jalankan perintah:

   ```bash
   docker compose up -d --build
   ```

5. Periksa container:

   ```bash
   docker compose ps
   ```

6. Buka aplikasi melalui browser:

   `http://localhost:8000`

### Perintah Docker yang Berguna

Melihat log container:

```bash
docker compose logs app
```

Masuk ke container:

```bash
docker compose exec app bash
```

Menjalankan migrasi:

```bash
docker compose exec app php artisan migrate
```

Membersihkan cache aplikasi:

```bash
docker compose exec app php artisan optimize:clear
```

Menghentikan container:

```bash
docker compose down
```

**Catatan:** Database dan folder storage dipasang melalui volume Docker agar data tetap tersimpan pada direktori proyek. Jangan menghapus file database atau folder storage ketika melakukan build ulang.

## 7. REST API

API menggunakan prefix `/api`.

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/items` | Mengambil daftar produk |
| GET | `/api/items/{id}` | Mengambil detail produk |

Contoh pengujian:

```text
http://localhost:8000/api/items
```

```text
http://localhost:8000/api/items/1
```

API mengembalikan respons dalam format JSON dan menggunakan rate limiting sebesar 60 permintaan per menit berdasarkan alamat IP.

## 8. Queue dan Failed Jobs

Aplikasi menggunakan database queue untuk memproses pekerjaan secara asynchronous.

Konfigurasi pada `.env`:

```env
QUEUE_CONNECTION=database
```

Menjalankan queue worker:

```bash
php artisan queue:work --tries=1
```

Menjalankan queue worker melalui Docker:

```bash
docker compose exec app php artisan queue:work --tries=1
```

Melihat daftar pekerjaan gagal:

```bash
php artisan queue:failed
```

Pekerjaan notifikasi pesan kontak dicatat pada log aplikasi setelah berhasil diproses.

## 9. Pengujian

Pengujian aplikasi dilakukan menggunakan PHPUnit melalui Laravel.

Jalankan:

```bash
php artisan test
```

Pengujian yang telah dibuat mencakup:
1. Pengunjung dapat membuka katalog.
2. Pengunjung dapat mencari produk.
3. Pengunjung dapat memfilter produk berdasarkan kategori.
4. Pengunjung dapat mengurutkan produk.
5. Pengunjung dapat membuka halaman kontak.
6. Formulir kontak menolak data kosong.
7. API dapat menampilkan daftar produk.
8. Pengunjung tidak dapat mengakses dashboard admin.

Hasil pengujian terakhir:

- 10 tests passed.
- 21 assertions.

## 10. Lisensi

Proyek ini dikembangkan untuk memenuhi tugas Ujian Akhir Semester (UAS) Praktikum Pemrograman Web Lanjut.

Framework Laravel menggunakan lisensi MIT.