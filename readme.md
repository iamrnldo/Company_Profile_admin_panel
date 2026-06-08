# Company Profile - PT CAKRAWALA INDONESIA MANDIRI

Sistem website company profile berbasis PHP native dengan panel admin.

---

## Tech Stack

- **Backend:** PHP 8.1.10 (Native)
- **Database:** MySQL 8.0
- **Frontend:** HTML, CSS, JS (vanilla)
- **Server:** PHP Built-in Server / Laragon

---

## Struktur Folder

```
company_profile/
├── admin/
│   ├── assets/
│   ├── includes/
│   ├── pages/
│   ├── process/
│   ├── index.php       # Dashboard admin
│   ├── login.php       # Halaman login admin
│   └── logout.php
├── config/
│   └── database.php    # Konfigurasi DB & helper functions
├── database/
│   └── company_profile.sql
├── portal/
│   ├── assets/
│   ├── api.php
│   └── index.php       # Halaman publik
├── uploads/            # Folder upload file/gambar
└── seed.php            # (hapus setelah dipakai)
```

---

## Cara Menjalankan

### 1. Jalankan MySQL Laragon

Buka Laragon → Start **MySQL** saja (Apache tidak perlu).

### 2. Import Database

Buka **HeidiSQL** dari Laragon, lalu:
1. Buat database baru: `company_profile`
2. Import file: `database/company_profile.sql`

### 3. Konfigurasi Database

Edit file `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // default Laragon kosong
define('DB_NAME', 'company_profile');
define('BASE_URL', 'http://localhost:3000');
```

### 4. Jalankan PHP Server

Buka terminal di folder project:

```bash
cd /d/Joki_Result/nando/company_profile
```

Jalankan server:

```bash
/c/laragon/bin/php/php-8.1.10-Win32-vs16-x64/php.exe -S localhost:3000
```

Atau jika PHP sudah di PATH:

```bash
php -S localhost:3000
```

Ganti port sesuai kebutuhan (`3000`, `8000`, `8080`, dll).

---

## Akses Aplikasi

| Halaman | URL |
|---------|-----|
| Portal Publik | http://localhost:3000/portal/index.php |
| Admin Dashboard | http://localhost:3000/admin/index.php |
| Admin Login | http://localhost:3000/admin/login.php |

---

## Akun Admin Default

| Field | Value |
|-------|-------|
| Email | `admin@company.com` |
| Password | `admin123` |

> Jika lupa password, jalankan `seed.php` lalu hapus setelah selesai.

### Reset Password via seed.php

1. Buka: `http://localhost:3000/seed.php`
2. Pastikan password berhasil diupdate
3. **Hapus `seed.php`** dari folder project!

---

## Catatan Penting

- Folder `uploads/` harus memiliki izin **write**
- `BASE_URL` di `config/database.php` harus sesuai port yang dipakai
- Jangan lupa hapus `seed.php` setelah digunakan
- MySQL Laragon harus tetap berjalan selama development
