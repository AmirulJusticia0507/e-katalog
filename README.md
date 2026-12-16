# E-Katalog Peralatan

Aplikasi inventaris/katalog peralatan sederhana untuk kebutuhan kantor. Admin dapat menambah, mengubah, dan menghapus peralatan; viewer hanya dapat melihat daftar. Daftar peralatan di halaman utama diambil dari endpoint JSON internal (`GET /api/equipment`) sehingga tampilannya memiliki status loading, kosong, dan gagal (dengan tombol coba lagi).

Dibangun dengan **Laravel 13**, **Tailwind CSS 4** (Vite), **Alpine.js**, dan **MySQL**.

## Fitur

- Login/logout dengan dua peran: `admin` dan `viewer`.
- Pembatasan hak akses di sisi backend (middleware `auth` dan `role:admin`), bukan hanya menyembunyikan tombol.
- CRUD peralatan: `code` (unik), `name`, `category`, dan `status` (`aktif`/`nonaktif`).
- Validasi kode duplikat saat tambah dan validasi kode unik saat ubah (kode sendiri tidak dianggap duplikat).
- `GET /api/equipment` mengembalikan JSON dan menolak tamu dengan `401`.
- Halaman daftar mengambil data lewat `fetch` ke API: ada indikator loading, state kosong, state error + tombol coba lagi, dan modal konfirmasi sebelum menghapus.
- Tampilan responsif untuk desktop dan ponsel (tabel berubah menjadi kartu di layar kecil).
- Aset CSS/JS di-build secara lokal dengan Vite (tanpa CDN).

## Kebutuhan

- PHP 8.3+ dengan ekstensi standar Laravel (`pdo_mysql`, `mbstring`, `openssl`, dll.)
- Composer 2
- Node.js 20+ dan npm
- MySQL 8 / MariaDB (contoh di bawah memakai Laragon, database `e_katalog`)

## Instalasi

```sh
# 1. Dependensi PHP
composer install

# 2. Salin konfigurasi lingkungan
copy .env.example .env        # Windows
# cp .env.example .env        # macOS/Linux

# 3. Buat application key
php artisan key:generate

# 4. Sesuaikan koneksi database di .env (lihat bagian berikut)

# 5. Dependensi frontend dan build aset
npm install
npm run build
```

### Menyiapkan database

1. Buat database kosong bernama `e_katalog` (mis. lewat phpMyAdmin Laragon atau `CREATE DATABASE e_katalog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`).
2. Sesuaikan bagian ini di `.env`:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=e_katalog
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Catatan: jika MySQL Laragon menolak koneksi TCP, gunakan `DB_HOST=localhost` (socket/named pipe) alih-alih `127.0.0.1`.

3. Jalankan migrasi beserta data awal:

   ```sh
   php artisan migrate --seed
   ```

   Perintah ini membuat tabel, dua akun uji, lima kategori, dan empat contoh peralatan. Untuk memulai dari nol: `php artisan migrate:fresh --seed`.

### Menjalankan aplikasi

```sh
php artisan serve --host=127.0.0.1 --port=8000
```

Buka <http://127.0.0.1:8000>. Jika aset belum ada atau setelah mengubah CSS/JS, jalankan `npm run build` (atau `npm run dev` saat pengembangan).

## Akun uji

Dibuat oleh `database/seeders/UserSeeder.php`:

| Peran  | Email                 | Password   | Hak akses                          |
| ------ | --------------------- | ---------- | ---------------------------------- |
| Admin  | `admin@ekatalog.test` | `password` | Lihat, tambah, ubah, hapus         |
| Viewer | `viewer@ekatalog.test`| `password` | Lihat daftar saja (ubah = `403`)   |

Password hanya untuk lingkungan lokal/demo, bukan kredensial produksi.

## Mencoba API

`GET /api/equipment` memakai sesi login (middleware `web` + `auth`), bukan token. Tamu mendapat `401`; viewer dan admin mendapat JSON yang sama.

Cara paling cepat: login di browser, lalu buka <http://127.0.0.1:8000/api/equipment>.

Contoh dengan `curl` (cookie disimpan agar sesi terbawa):

```sh
# 1. Ambil cookie sesi + token CSRF dari halaman login
curl -c cookies.txt http://127.0.0.1:8000/login -o login.html

# 2. Kirim form login (token diambil dari input _token pada login.html)
curl -b cookies.txt -c cookies.txt -X POST http://127.0.0.1:8000/login \
  --data-urlencode "_token=<token-dari-login.html>" \
  --data-urlencode "email=admin@ekatalog.test" \
  --data-urlencode "password=password" -i

# 3. Panggil API dengan sesi yang sama
curl -b cookies.txt -H "Accept: application/json" http://127.0.0.1:8000/api/equipment
```

Contoh respons:

```json
{
  "data": [
    {
      "id": 1,
      "code": "PC-001",
      "name": "Laptop Administrasi",
      "category_id": 1,
      "category": "Komputer",
      "status": "aktif",
      "updated_at": "2026-12-16T06:45:00+00:00"
    }
  ],
  "meta": { "total": 1 }
}
```

Tanpa sesi:

```sh
curl -i http://127.0.0.1:8000/api/equipment
# HTTP/1.1 401 Unauthorized  (Accept: application/json)
```

## Tes otomatis

```sh
php artisan test
```

Hasil terakhir: **11 tes lulus, 56 assertion** (`tests/Feature/EquipmentFeatureTest.php`), mencakup:

- viewer tidak bisa menambah/mengubah/menghapus lewat backend (`403`, data tidak berubah);
- tamu ditolak API (`401`) dan admin mendapat JSON valid;
- CRUD admin berhasil, kode duplikat ditolak, kode sendiri boleh dipertahankan saat update;
- validasi field wajib, status hanya `aktif`/`nonaktif`, dan kategori harus ada;
- penghapusan data dan respons JSON untuk permintaan `fetch`.

Menjalankan hanya berkas tersebut: `php artisan test tests/Feature/EquipmentFeatureTest.php`.

## Struktur singkat

```
app/Http/Controllers/           # halaman & API peralatan, autentikasi
app/Http/Middleware/            # RoleMiddleware (admin/viewer)
app/Http/Requests/              # validasi tambah/ubah peralatan
app/Models/                     # User, Category, Equipment
database/migrations/            # skema users, categories, equipment
database/seeders/               # akun uji, kategori, contoh peralatan
resources/views/                # layout, login, daftar, form
resources/js/app.js             # fetch API, state UI, modal hapus
routes/web.php                  # seluruh route, termasuk GET /api/equipment
tests/Feature/                  # tes fitur peralatan
```

## Batasan

- Aplikasi dijalankan lokal (tidak ada konfigurasi hosting/CI).
- API hanya satu endpoint baca (`GET /api/equipment`) dan memakai sesi, belum memakai token API.
- Kategori belum memiliki halaman CRUD; data kategori berasal dari seeder.
- Data contoh bawaan seeder hanya untuk demonstrasi.

## Lisensi

Proyek E-Katalog menggunakan lisensi MIT. Lihat file [LICENSE](LICENSE). Lisensi dependency pihak ketiga tetap mengikuti ketentuan masing-masing proyek.
