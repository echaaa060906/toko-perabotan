# 🪑 CRUD Perabotan - Laravel 12

Aplikasi web sederhana berbasis **Laravel 12** untuk mengelola data perabotan (CRUD: Create, Read, Update, Delete).

---

## 📌 Fitur Utama

* ✅ Menampilkan data perabotan
* ✅ Tambah data perabotan
* ✅ Edit data perabotan
* ✅ Hapus data perabotan
* ✅ Detail data perabotan

---

## 🧱 Struktur Data

Tabel: `perabotans`

| Field          | Keterangan     |
| -------------- | -------------- |
| nama_perabotan | Nama barang    |
| jenis          | Jenis/kategori |
| stok           | Jumlah stok    |
| harga          | Harga          |

---

## ⚙️ Teknologi yang Digunakan

* Laravel 12
* PHP
* MySQL
* Blade Template

---

## 🚀 Cara Menjalankan Project

### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/toko-perabotan.git
cd toko-perabotan
```

### 2. Install Dependency

```bash
composer install
```

### 3. Copy File Environment

```bash
cp .env.example .env
```

### 4. Generate Key

```bash
php artisan key:generate
```

### 5. Setting Database di `.env`

```env
DB_DATABASE=db_perabotan
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Migrasi Database

```bash
php artisan migrate
```

### 7. Jalankan Server

```bash
php artisan serve
```

Buka di browser:

```
http://localhost:8000/perabotan
```

---

## 📁 Struktur Folder Penting

```
app/Models/Perabotan.php
app/Http/Controllers/PerabotanController.php
resources/views/perabotan/
routes/web.php
```

---

## 🧠 Catatan

* Menggunakan **1 Model & 1 Controller**
* Menggunakan **Route::resource**
* Menggunakan Blade untuk tampilan

---

## 👨‍💻 Developer

Dibuat oleh:
**Echa Septiacha**

---

## 📜 Lisensi

Project ini bebas digunakan untuk pembelajaran.
