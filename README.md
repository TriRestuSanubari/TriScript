# 🛒 TriScript

TriScript adalah aplikasi **Mini E-Commerce & Kasir** berbasis **CodeIgniter 4** yang dikembangkan sebagai proyek UAS Mata Kuliah Pemrograman Web.

Aplikasi ini menyediakan fitur pembelian produk secara online, sistem keranjang belanja, checkout, pencatatan transaksi, dashboard admin, hingga pencetakan struk PDF.

---

# 📸 Tampilan Aplikasi

> Tambahkan screenshot aplikasi di folder `/screenshots`

```
screenshots/
│── home.png
│── products.png
│── cart.png
│── checkout.png
│── dashboard.png
```

---

# ✨ Fitur

## 👤 User

- Login
- Register
- Logout
- Melihat Produk
- Detail Produk
- Pencarian Produk
- Filter Kategori
- Menambahkan Produk ke Keranjang
- Update Jumlah Barang
- Hapus Barang dari Keranjang
- Checkout
- Perhitungan Total Belanja
- Pembayaran Tunai
- Perhitungan Kembalian
- Riwayat Transaksi
- Detail Transaksi
- Download Struk PDF

---

## 👨‍💼 Admin

- Dashboard
- Statistik Penjualan
- Grafik Penjualan
- CRUD Produk
- Kelola Stok Produk
- Kelola Kategori Produk
- Laporan Transaksi

---

# 🛠 Tech Stack

| Teknologi | Versi |
|------------|--------|
| PHP | 8.2+ |
| CodeIgniter | 4.7 |
| MySQL | 8.x |
| Bootstrap | 5 |
| JavaScript | ES6 |
| DomPDF | 3.x |

---

# 📂 Struktur Folder

```
app/
│
├── Controllers/
│     ├── Admin/
│     ├── Auth.php
│     ├── Cart.php
│     ├── Checkout.php
│     ├── Home.php
│     ├── Product.php
│     └── Transactions.php
│
├── Models/
│
├── Libraries/
│     └── CartManager.php
│
├── Views/
│
├── Database/
│     ├── Migrations/
│     └── Seeds/
│
public/

writable/
```

---

# 🚀 Cara Install

## 1. Clone Repository

```bash
git clone https://github.com/USERNAME/triscript.git
```

Masuk ke folder project

```bash
cd triscript
```

---

## 2. Install Dependency

```bash
composer install
```

---

## 3. Copy File Environment

```bash
cp env .env
```

atau

```
Copy env menjadi .env
```

---

## 4. Atur Database

Buka file

```
.env
```

ubah menjadi

```ini
database.default.hostname = localhost
database.default.database = triscript
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```

---

## 5. Buat Database

Buat database

```
triscript
```

menggunakan phpMyAdmin atau MySQL.

---

## 6. Jalankan Migration

```bash
php spark migrate
```

---

## 7. Jalankan Seeder

```bash
php spark db:seed TriScriptSeeder
```

Seeder akan membuat:

- User
- Admin
- Produk
- Kategori

---

## 8. Jalankan Server

```bash
php spark serve
```

atau menggunakan XAMPP

```
http://localhost/triscript/public
```

---

# 🔑 Akun Demo

## Admin

```
Email    : admin@triscript.com
Password : admin123
```

## User

```
Email    : user@triscript.com
Password : password
```

> Sesuaikan apabila akun pada Seeder berbeda.

---

# 🛒 Alur Pembelian

```
Login
      ↓
Melihat Produk
      ↓
Tambah ke Keranjang
      ↓
Checkout
      ↓
Input Data Pembeli
      ↓
Pembayaran Tunai
      ↓
Hitung Kembalian
      ↓
Simpan Transaksi
      ↓
Download Struk PDF
```

---

# 📦 Library yang Digunakan

- CodeIgniter 4
- DomPDF
- Bootstrap
- Session Library

---

# 📄 Fitur CartManager

Library `CartManager` digunakan untuk mengelola keranjang belanja.

Fungsi yang tersedia:

- Menambah barang
- Menghapus barang
- Update jumlah
- Menghitung subtotal
- Menghitung total
- Mengosongkan keranjang

---

# 📊 Dashboard Admin

Dashboard menyediakan informasi seperti:

- Total Produk
- Total Transaksi
- Pendapatan Hari Ini
- Grafik Penjualan
- Riwayat Transaksi Terbaru

---

# 📑 Generate PDF

Setelah transaksi berhasil, pengguna dapat mengunduh struk transaksi dalam format PDF menggunakan DomPDF.

---

# 💾 Database

Tabel utama:

- users
- products
- categories
- transactions
- transaction_details

---

# 📌 Persyaratan Sistem

- PHP 8.2+
- Composer
- MySQL
- Apache / XAMPP
- Browser Modern

---

# 👨‍💻 Developer

**TriScript**

Mini E-Commerce & Kasir berbasis CodeIgniter 4.

Dikembangkan sebagai proyek UAS Pemrograman Web.

---

# 📜 License

Project ini dibuat untuk keperluan pembelajaran dan pengembangan akademik.