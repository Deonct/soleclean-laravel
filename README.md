# SoleClean — Platform Booking Layanan Cuci Sepatu (Laravel)

Website booking layanan cuci & perawatan sepatu berbasis **Framework Laravel**, dilengkapi katalog layanan, pemilihan jadwal & teknisi (dengan pencegahan *double booking*), keranjang, upload bukti transfer manual, ulasan pelanggan, serta dashboard analitik pendapatan untuk admin.

---

## Fitur Utama

- **Pelanggan (`Customer`):**
  - Katalog layanan dengan pencarian & filter kategori.
  - Pemilihan teknisi, tanggal, dan slot jam yang tersedia secara dinamis.
  - Keranjang booking & checkout dengan upload bukti transfer manual.
  - Pelacakan status pembayaran dan pengerjaan sepatu.
  - Pemberian rating & ulasan setelah layanan berstatus **Selesai**.
- **Pengelola (`Admin`):**
  - Dashboard analitik pendapatan (total pendapatan, pendapatan bulan ini, grafik 6 bulan terakhir dengan Chart.js, layanan terlaris).
  - Verifikasi / penolakan bukti transfer pelanggan & pembaruan status pengerjaan.
  - CRUD Kategori, Layanan (upload gambar), dan Teknisi (upload foto).

---

## Prasyarat Sistem

Pastikan komputer target sudah terpasang:
- **PHP** >= 8.3 (ekstensi `pdo_sqlite`, `gd`, `mbstring`, `openssl`, `fileinfo` aktif)
- **Composer**
- **Node.js** & **npm**
- **Git**

---

## Cara Instalasi 

1. **Clone repository dari GitHub**
   ```bash
   git clone https://github.com/username/nama-repo.git
   cd nama-repo
   ```

2. **Install dependensi PHP (Laravel)**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi `.env` & generate App Key**
   - Linux / macOS / Git Bash:
     ```bash
     cp .env.example .env
     ```
   - Windows PowerShell:
     ```powershell
     Copy-Item .env.example .env
     ```
   Lalu jalankan:
   ```bash
   php artisan key:generate
   ```

4. **Siapkan database SQLite, jalankan migrasi & seeder**
   - Pastikan file `database/database.sqlite` ada (buat file kosong jika belum ada):
     ```powershell
     # Windows PowerShell
     New-Item -ItemType File -Path database\database.sqlite -Force
     ```
   - Jalankan migrasi dan isi data awal:
     ```bash
     php artisan migrate --seed
     ```

5. **Buat symbolic link untuk penyimpanan gambar (`storage`)**
   ```bash
   php artisan storage:link
   ```

6. **Install dependensi frontend & build aset (Tailwind CSS + Vite)**
   ```bash
   npm install
   npm run build
   ```

7. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000`.

---

## Akun Demo (Hasil Seeder)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@soleclean.test` | `password` |
| **Pelanggan** | `pelanggan@soleclean.test` | `password` |

---

## Menjalankan Pengujian (PHPUnit)

```bash
php artisan test
```
