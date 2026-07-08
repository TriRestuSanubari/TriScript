# 🛒 TriScript

TriScript adalah aplikasi **Mini E-Commerce & Kasir** berbasis **CodeIgniter 4** yang dikembangkan sebagai proyek UAS Mata Kuliah Pemrograman Web.

Aplikasi ini menyediakan fitur pembelian produk secara online, sistem keranjang belanja, checkout, pencatatan transaksi, dashboard admin, hingga pencetakan struk PDF.

---

# 🛠 Tech Stack

| Teknologi | Versi |
|------------|--------|
| PHP | 8.2+ |
| CodeIgniter | 4.7 |
| MySQL | 8.x |
| Bootstrap | 5 |
| JavaScript | ES6 |
| DomPDF | 3.1 |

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
git clone https://github.com/TriRestuSanubari/triscript.git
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

# 📦 Library yang Digunakan

- CodeIgniter 4
- DomPDF
- Bootstrap
- Session Library

---

# 📌 Persyaratan Sistem

- PHP 8.2+
- Composer
- MySQL
- Apache / XAMPP
- Browser Modern

---

# 👨‍💻 Developer

**TriRestuSanubari**

Mini E-Commerce & Kasir berbasis CodeIgniter 4.

Dikembangkan sebagai proyek UAS Pemrograman Web.

---
