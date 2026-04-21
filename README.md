# 🌿 Kios Sehat — Website UMKM Jamu

> Website sederhana berbasis **PHP + MySQL + Bootstrap** untuk membantu digitalisasi usaha jamu tradisional "Kios Sehat".

Project ini dibuat sebagai **Ujian Tengah Semester (UTS)** dengan fitur CRUD dan dashboard admin.

---

## 📸 Preview Tampilan

### 🌐 Halaman User (Public)

| Halaman | Preview |
|--------|---------|
| 🏠 **Home / Beranda** | <a href="src/docs/image/home_page.png"><img src="src/docs/image/home_page.png" width="400" alt="Home Page"></a> |
| 🛒 **Katalog Produk** | <a href="src/docs/image/produk_katalog.png"><img src="src/docs/image/produk_katalog.png" width="400" alt="Katalog Produk"></a> |
| 🌿 **Tentang Kami** | <a href="src/docs/image/tentang_kami.png"><img src="src/docs/image/tentang_kami.png" width="400" alt="Tentang Kami"></a> |
| 📋 **Form Pemesanan** | <a href="src/docs/image/form_pesan.png"><img src="src/docs/image/form_pesan.png" width="400" alt="Form Pesan"></a> |

---

### 🔐 Halaman Admin (`/admin/`)

| Halaman | Preview |
|--------|---------|
| 🔑 **Login Admin** | <a href="src/docs/image/admin_login.png"><img src="src/docs/image/admin_login.png" width="400" alt="Login Admin"></a> |
| 📊 **Dashboard / Panel Admin** | <a href="src/docs/image/admin_panel.png"><img src="src/docs/image/admin_panel.png" width="400" alt="Admin Panel"></a> |
| 📦 **Manajemen Produk** | <a href="src/docs/image/Manajemen_produk.png"><img src="src/docs/image/Manajemen_produk.png" width="400" alt="Manajemen Produk"></a> |
| ➕ **Tambah Produk** | <a href="src/docs/image/tambah_produk.png"><img src="src/docs/image/tambah_produk.png" width="400" alt="Tambah Produk"></a> |
| ✏️ **Edit Produk** | <a href="src/docs/image/edit_produk.png"><img src="src/docs/image/edit_produk.png" width="400" alt="Edit Produk"></a> |

> 💡 *Klik gambar untuk melihat tampilan penuh.*

---

## ✨ Fitur Utama

### 👤 User (Public)

* Melihat daftar produk jamu
* Melihat detail produk
* Melakukan pemesanan
* Halaman cerita / tentang Kios Sehat
* Tampilan modern dengan Bootstrap 5

### 🔐 Admin

* Login admin (URL terpisah: `/admin/login.php`)
* Kelola produk (**CRUD** — tambah, lihat, edit, hapus)
* Kelola pesanan masuk
* Update status pesanan: `Menunggu` → `diproses` → `selesai`
* Hapus pesanan

---

## 🛠️ Teknologi yang Digunakan

| Teknologi | Keterangan |
|-----------|-----------|
| PHP Native | Backend logic & routing |
| MySQL | Database |
| Bootstrap 5 | Frontend / UI |
| HTML & CSS | Struktur & styling |
| Docker | Opsional, untuk deployment lokal |

---

## 📁 Struktur Folder

```
Project-UTS/
│
├── src/
│   ├── admin/
│   │   ├── login.php
│   │   ├── logout.php
│   │   ├── index.php              ← Dashboard admin
│   │   ├── produk_admin.php       ← Manajemen produk
│   │   ├── tambah_produk.php
│   │   ├── edit_produk.php
│   │   ├── hapus_produk.php
│   │   ├── hapus_pesanan.php
│   │   └── update_status.php
│   ├── css/
│   │   └── style.css
│   ├── img/                       ← Upload gambar produk
│   ├── index.php                  ← Home / Beranda
│   ├── koneksi.php
│   ├── produk.php                 ← Katalog produk
│   ├── pesan.php                  ← Form pemesanan
│   └── tentang.php                ← Tentang Kami
│
├── docs/
│   └── image/                     ← Screenshot halaman
│
├── docker-compose.yml
├── dockerfile
└── README.md
```

---

## ⚙️ Cara Menjalankan Project

Tersedia 2 cara menjalankan project ini:

---

### 🐳 1. Menggunakan Docker *(Recommended)*

**Syarat:** Docker & Docker Compose sudah terinstall.

```bash
docker-compose up -d
```

**Akses:**

| Layanan | URL |
|---------|-----|
| Website | http://localhost:8088 |
| phpMyAdmin | http://localhost:8082 |

**Konfigurasi Database:**

| Parameter | Value |
|-----------|-------|
| Host | `db` |
| User | `user` |
| Password | `userpass` |
| Database | `mydb` |

---

### 💻 2. Menggunakan Laragon / XAMPP

#### Langkah 1 — Pindahkan project

* **Laragon:** `C:/laragon/www/Project-UTS/`
* **XAMPP:** `C:/xampp/htdocs/Project-UTS/`

#### Langkah 2 — Jalankan Apache & MySQL

#### Langkah 3 — Buat database di phpMyAdmin

```sql
CREATE DATABASE db_kios_sehat;
```

#### Langkah 4 — Buat tabel

<details>
<summary>📄 Lihat SQL lengkap</summary>

```sql
-- Tabel Admin
CREATE TABLE admin (
  id_admin INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(100),
  nama_lengkap VARCHAR(100)
);

-- Tabel Produk
CREATE TABLE produk (
  id_produk INT AUTO_INCREMENT PRIMARY KEY,
  nama_produk VARCHAR(100),
  deskripsi TEXT,
  harga INT,
  gambar VARCHAR(100)
);

-- Tabel Pesanan
CREATE TABLE pesanan (
  id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
  nama_pelanggan VARCHAR(100),
  no_wa VARCHAR(20),
  id_produk INT,
  jumlah_pesan INT,
  tanggal_pesan DATETIME,
  status ENUM('pending','diproses','selesai')
);
```

</details>

#### Langkah 5 — Konfigurasi koneksi

Edit file `src/koneksi.php`:

```php
$con = new mysqli("localhost", "root", "", "db_kios_sehat");
```

#### Langkah 6 — Akses di browser

| Halaman | URL |
|---------|-----|
| Website | http://localhost/Project-UTS/src |
| Login Admin | http://localhost/Project-UTS/src/admin/login.php |

---

## 🔐 Setup Akun Admin

Tambahkan akun admin secara manual via phpMyAdmin atau query berikut:

```sql
INSERT INTO admin (username, password, nama_lengkap)
VALUES ('admin', 'admin123', 'Administrator');
```

> ⚠️ **Catatan keamanan:** Untuk production, gunakan `password_hash()` untuk enkripsi password.

---

## 📸 Upload Gambar Produk

* Simpan gambar di folder: `src/img/`
* Nama file gambar ditentukan admin saat menambah/edit produk

---

## 🚀 Rencana Pengembangan

- [ ] Fitur search produk
- [ ] Filter kategori jamu
- [ ] Notifikasi Bootstrap (toast/alert)
- [ ] Preview gambar sebelum upload
- [ ] Validasi ukuran & tipe file
- [ ] Enkripsi password admin dengan `password_hash()`
- [ ] Pagination daftar produk & pesanan
- [ ] Export pesanan ke PDF / Excel

---

## 👨‍💻 Author

**Muhammad Akmal Firmansyah**

---

## 📌 Catatan

Project ini dibuat untuk pembelajaran dan pengembangan skill web development menggunakan PHP native sebagai bagian dari tugas UTS.
