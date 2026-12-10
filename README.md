# Sistem Inventaris - Gudang Bahan Baku F&B

Aplikasi web manajemen inventaris gudang bahan baku Food & Beverage (F&B) berbasis **Laravel** dan **MySQL** dengan kontrol stok **FEFO (First Expired, First Out)**, persetujuan transaksi, manajemen batch & rak penyimpanan, stock opname, notifikasi otomatis, pelaporan, serta jejak audit lengkap.

---

## Identitas Pembuat

- **Nama:** Yohanes C Saragih
- **NIM:** 2405102036
- **Kelas:** MI-5F

---

## Daftar 16 Modul Fitur Utama

| No | Modul | Ringkasan Fitur |
|----|-------|-----------------|
| 01 | **Login & Autentikasi** | Login menggunakan email atau username, lupa kata sandi, pembatasan sesi idle, proteksi akun nonaktif, dan pencatatan waktu login/logout. |
| 02 | **Dashboard** | Kartu ringkasan berwarna, filter periode (bulan ini, 7 hari terakhir, rentang tanggal), grafik arus masuk/keluar (**Chart.js**), serta panel peringatan stok minimum & batch kedaluwarsa. |
| 03 | **Manajemen Pengguna** | CRUD pengguna, pengaturan role (`Admin`, `Petugas Gudang`, `Staff`), aktif/nonaktif akun, serta pencatatan audit log. |
| 04 | **Master Data Bahan Baku** | CRUD, pencarian, dan filter bahan baku (SKU, kategori, satuan, lokasi default, masa simpan, batas stok minimum). Kolom `current_stock` bersifat *read-only*. |
| 05 | **Kategori Bahan Baku** | Hierarki kategori induk & subkategori dengan validasi pencegahan hapus jika masih dipakai bahan baku atau memiliki subkategori. |
| 06 | **Satuan Bahan Baku** | Manajemen satuan pengukuran (`kg`, `gr`, `L`, `ml`, `pcs`, `box`) beserta tipe satuan dan proteksi hapus bila sedang digunakan. |
| 07 | **Data Supplier** | Manajemen pemasok bahan baku beserta PIC, kontak, alamat, nomor izin edar/sertifikasi (BPOM/NKV/PIRT), dan status aktif. |
| 08 | **Data Lokasi / Gudang** | Manajemen gudang, kode rak, zona suhu (`Dry`, `Chiller`, `Freezer`), kapasitas, dan pemakaian saat ini. |
| 09 | **Transaksi Barang Masuk** | Pencatatan penerimaan bahan baku multi-item dari supplier aktif, validasi kapasitas rak, penomoran otomatis, pembuatan `item_batches`, pembaruan kartu stok, dan cetak bukti penerimaan. |
| 10 | **Transaksi Barang Keluar** | Pengajuan permintaan bahan baku beserta tujuan penggunaan, alur persetujuan/penolakan (`pending`, `approved`, `rejected`), dan pemotongan stok batch otomatis secara **FEFO**. |
| 11 | **Manajemen Stok & Mutasi** | Pemantauan stok terkini (Aman / Menipis / Habis), daftar batch & tanggal kedaluwarsa, kartu stok lengkap, serta fitur mutasi antar lokasi/rak. |
| 12 | **Stock Opname** | Pembuatan sesi opname per lokasi dengan snapshot stok sistem, input stok fisik, perhitungan selisih otomatis, dan persetujuan penyesuaian stok. |
| 13 | **Laporan** | Laporan Stok, Mutasi/Kartu Stok, Batch Mendekati Kedaluwarsa, Barang Masuk, dan Barang Keluar lengkap dengan pratinjau, cetak (`window.print()`), dan ekspor CSV/Excel. |
| 14 | **Notifikasi** | Notifikasi internal otomatis untuk stok di bawah minimum, batch mendekati kedaluwarsa, serta status transaksi/opname beserta badge topbar. |
| 15 | **Pengaturan Sistem** | Pengaturan profil organisasi, batas hari peringatan kedaluwarsa, aktif/nonaktif alert stok minimum, timeout sesi, dan backup database JSON. |
| 16 | **Audit Log** | Pencatatan otomatis setiap aktivitas login, logout, dan perubahan data (nilai lama vs nilai baru, pelaku, IP address, waktu) dengan filter & ekspor CSV. |

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.2+, Laravel 12, Laravel Breeze (Blade)
- **Database:** MySQL
- **Frontend & UI:** Tailwind CSS, Alpine.js, Plus Jakarta Sans, Lucide Icons, Chart.js
- **Build Tool:** Vite

---

## Panduan Instalasi Lokal

1. **Masuk ke direktori aplikasi:**
   ```bash
   cd app
   ```
2. **Instal dependensi PHP & Node.js:**
   ```bash
   composer install
   npm install
   ```
3. **Salin konfigurasi environment & buat application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Konfigurasi database MySQL pada file `app/.env`:**
   Pastikan database MySQL sudah dibuat (mis. `db_inventory_fnb`) dan sesuaikan kredensial:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_inventory_fnb
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. **Jalankan migrasi dan seeder data awal:**
   ```bash
   php artisan migrate --seed
   ```
6. **Build aset frontend & jalankan server lokal:**
   ```bash
   npm run build
   php artisan serve
   ```
   Buka aplikasi di browser melalui `http://127.0.0.1:8000`.

---

## Akun Demo

Seluruh akun demo menggunakan kata sandi: `password`

| Role | Email | Username | Hak Akses Utama |
|------|-------|----------|-----------------|
| **Admin** | `admin@fnb.test` | `admin` | Akses penuh seluruh 16 modul, termasuk Manajemen User, Pengaturan Sistem, dan Audit Log. |
| **Petugas Gudang** | `gudang@fnb.test` | `gudang` | Master Data, Barang Masuk, Persetujuan Barang Keluar (FEFO), Mutasi Stok, Stock Opname, Laporan. |
| **Staff** | `staff@fnb.test` | `staff` | Dashboard, melihat Master Data & Stok, serta mengajukan permintaan Barang Keluar. |
