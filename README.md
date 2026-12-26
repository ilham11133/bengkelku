# MechDesk (MD)

<p align="left">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/MySQL-8.x-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/UI-Sneat%20%2F%20Bootstrap%205-696CFF?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap 5">
</p>

**MechDesk** adalah sistem manajemen operasional bengkel berbasis web yang dirancang untuk menyatukan pengelolaan **Work Order**, **antrean servis**, **riwayat kendaraan**, **inventaris sparepart & PO**, serta **kontrol akses berbasis peran (RBAC)** dalam satu dashboard yang rapi dan terukur.

---

## Fitur Utama

* **Operasional & Work Order**
  * Pembuatan, pembaruan, dan penghapusan Work Order dengan kode unik (`WO-YYYYMMDD-XXXX`).
  * Papan antrean real-time dengan sinkronisasi status (`antri` / `pending`, `dikerjakan` / `in_progress`, `selesai` / `done`, `dibayar` / `paid`).
  * Pengelolaan item sparepart di dalam WO dengan penguncian otomatis saat status sudah selesai/dibayar, plus kalkulasi ulang `parts_total`, `grand_total`, dan komisi mekanik.
  * Ekspor laporan servis & keuangan ke Excel (`Maatwebsite Excel`).
* **Pelanggan, Kendaraan & Riwayat Servis**
  * CRUD data customer, kendaraan (normalisasi plat nomor), dan jenis jasa servis.
  * Pencarian riwayat servis berdasarkan plat nomor serta isolasi akses kepemilikan untuk akun customer.
* **Inventaris & Restock PO**
  * CRUD supplier dan sparepart dengan deteksi stok kritis (`stock <= min_stock`).
  * Transaksi Restock PO berbasis `DB::transaction` yang otomatis menambah stok dan mencatat detail pembelian.
  * Ekspor stok sparepart ke Excel.
* **Autentikasi & RBAC (`RoleMiddleware`)**
  * Isolasi menu, rute, dan aksi berdasarkan peran: `admin`, `mekanik`, dan `customer`.

---

## Arsitektur & Tech Stack

* **Backend:** Laravel 13, PHP 8.3, Eloquent ORM, DB Transactions & Row Locking (`lockForUpdate`)
* **Database:** MySQL
* **Frontend:** Blade Templates, Sneat Admin Layout, Bootstrap 5, Boxicons
* **Reporting:** `maatwebsite/excel`

---

## Struktur Modul & Rute

| Modul | Peran Utama | Cakupan |
| :--- | :--- | :--- |
| Auth & Dashboard | `admin`, `mekanik` | Login/logout, ringkasan status WO, omzet terbayar (admin), komisi mekanik |
| Operasional | `admin`, `mekanik` (baca/riwayat untuk `customer`) | Customers, Vehicles, Service Types, Work Orders, Queue, Service History |
| Inventaris | `admin` | Suppliers, Spareparts (termasuk export stok), Restock PO |

---

## Instalasi Lokal

```bash
# 1. Clone repository
git clone [https://github.com/ilham11133/mechdesk.git](https://github.com/ilham11133/mechdesk.git)
cd mechdesk

# 2. Install dependensi PHP
composer install

# 3. Siapkan environment
cp .env.example .env
php artisan key:generate

# 4. Atur kredensial database di .env lalu jalankan migrasi & seeder
php artisan migrate
php artisan db:seed

# 5. Bersihkan cache & cek rute
php artisan optimize:clear
php artisan route:list
