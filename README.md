RasaKita - Sistem Pemesanan dan Manajemen Restoran

RasaKita adalah aplikasi website pemesanan makanan dan manajemen operasional restoran berbasis Laravel, Tailwind CSS, dan PostgreSQL (Supabase). Aplikasi ini dirancang untuk mengintegrasikan alur pemesanan pelanggan, verifikasi transaksi kasir, serta pengelolaan menu, stok, kategori, dan laporan oleh administrator dalam satu sistem terpadu.

*Tautan Deployment*
- URL Aplikasi: https://rasakita.vercel.app/

*Akun Pengujian (Multi-Role)*

Gunakan kredensial berikut untuk menguji hak akses masing-masing peran pada aplikasi:

| Peran (Role)   | Email | Kata Sandi | Hak Akses Utama |
| Administrator  | admin@rasakita.com | password | Mengelola daftar menu dan stok, mengatur kategori beranda, memantau laporan transaksi pelanggan, serta mengelola data dan peran pengguna |
| Kasir          | kasir@rasakita.com | kasir22 | Mengonfirmasi pesanan masuk, memperbarui status pesanan dan pembayaran, melakukan pembaruan stok, serta mencetak struk dan laporan transaksi |
| Pelanggan      | aini@gmail.com | aini13 | Menjelajahi katalog menu dan kategori, mengelola keranjang belanja, melakukan checkout pesanan, serta mencetak bukti struk pembayaran |

Berikut urutan langkah yang tepat agar orang lain bisa meng-install dan menjalankan project **RasaKita** dari awal di komputer mereka:

1. Pastikan Prasyarat Terpasang
- **PHP `^8.3`**, **Composer**, **Node.js & NPM**, **Git**, dan server web/database (**Laragon / XAMPP** untuk MySQL, atau **SQLite**).

2. Clone Repository & Masuk ke Folder
bash
git clone https://github.com/chanaini229-eng/PROJECTAKHIR-SistemManajemenRestorandanKasir-5.git rasakita
cd rasakita

3. Install Library PHP & Frontend
bash
composer install
npm install

4. Buat File `.env` & Generate App Key
Salin `.env.example` menjadi `.env`:
**Windows (PowerShell/CMD):**
`powershell
  copy .env.example .env
  ```
**macOS / Linux:**
  ```bash
  cp .env.example .env
  ```
Lalu buat kunci enkripsi Laravel:
bash
php artisan key:generate

5. Atur Koneksi Database di `.env`
Buka file `.env`:
- **Jika pakai MySQL (Laragon/XAMPP):** buat database baru dulu (misalnya `rasakita` di phpMyAdmin/HeidiSQL), lalu ubah bagian database di `.env`:
  ```env
  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_PORT=3306
  DB_DATABASE=rasakita
  DB_USERNAME=root
  DB_PASSWORD=
  ```
- **Jika pakai SQLite (default di `.env.example`):** biarkan `DB_CONNECTION=sqlite` dan pastikan file `database/database.sqlite` sudah dibuat.

6. Jalankan Migrasi & Seeder (`migrate` & `db:seed`)
```bash
php artisan migrate
php artisan db:seed
```
*(Bisa juga digabung menjadi satu perintah: `php artisan migrate --seed`)*

Urutannya wajib **`migrate` dulu baru `db:seed`**, karena `db:seed` ([DatabaseSeeder.php](file:///c:/laragon/www/rasakita/database/seeders/DatabaseSeeder.php)) mengisi data ke tabel yang baru dibuat oleh `migrate`, termasuk akun bawaan (semuanya dengan password `password`):
- **Admin:** `admin@rasakita.com`
- **Kasir:** `kasir@rasakita.com`
- **Pelanggan:** `pelanggan@rasakita.com` & `siti@rasakita.com`

7. Buat Storage Link & Build Asset Frontend
bash
php artisan storage:link
npm run build

*(Saat development aktif, `npm run build` bisa diganti `npm run dev`.)*

8. Jalankan Server Aplikasi
bash
php artisan serve

Setelah itu buka browser ke **`http://127.0.0.1:8000`** (atau langsung pakai URL virtual host Laragon jika ditaruh di folder `laragon/www`).
