# 📦 Panduan Instalasi SI Prodi MI

Dokumentasi lengkap untuk menginstall dan menjalankan SI Prodi MI di komputer lokal Anda.

## 📋 Daftar Isi

1. [Persyaratan Sistem](#persyaratan-sistem)
2. [Instalasi Step by Step](#instalasi-step-by-step)
3. [Konfigurasi Database](#konfigurasi-database)
4. [Membuat Admin User](#membuat-admin-user)
5. [Troubleshooting](#troubleshooting)
6. [Deployment](#deployment)

---

## 🖥️ Persyaratan Sistem

### Minimum Requirements

| Komponen | Versi | Catatan |
|----------|-------|---------|
| **PHP** | 8.2+ | Dengan extension: json, tokenizer, PDO, mbstring, xml, ctype, fileinfo |
| **MySQL** | 5.7+ | Atau MariaDB 10.3+ |
| **Composer** | 2.0+ | Untuk PHP dependency management |
| **Node.js** | 16.0+ | Untuk npm (optional) |
| **Git** | 2.0+ | Untuk clone repository |

### Extensions PHP yang Dibutuhkan

```bash
# Windows (XAMPP default sudah include)
# Pastikan di php.ini (php 8.2):
extension=pdo_mysql
extension=mbstring
extension=openssl
extension=json
extension=tokenizer
extension=xml
extension=ctype
extension=fileinfo
```

### Tools yang Direkomendasikan

- **Code Editor**: VS Code, PHPStorm, atau Sublime Text
- **Database Client**: MySQL Workbench, Sequel Pro, atau HeidiSQL
- **API Testing**: Postman, Insomnia (opsional)

---

## 🚀 Instalasi Step by Step

### Step 1: Persiapan

#### Windows (XAMPP)
```powershell
# Pastikan XAMPP sudah terinstall dan MySQL berjalan
# Buka PHP Command Line atau PowerShell
cd C:\xampp\htdocs
```

#### Linux/Mac
```bash
# Clone atau download ke folder project
cd ~/projects
```

### Step 2: Clone Repository

```bash
git clone https://github.com/hafisbatubara/si-prodi-mi.git
cd si-prodi-mi
```

Atau jika menggunakan ZIP file:
```bash
# Extract ZIP file
unzip si-prodi-mi.zip
cd si-prodi-mi
```

### Step 3: Install PHP Dependencies

```bash
# Install dependencies dengan Composer
composer install

# Jika Composer tidak found:
# Windows: Download dari https://getcomposer.org/download/
# Linux/Mac: brew install composer
```

**Output yang diharapkan:**
```
Loading composer repositories with package information
Updating dependencies
...
Installing dependencies from lock file
...
Successfully installed all dependencies!
```

### Step 4: Setup Environment File

```bash
# Copy .env.example ke .env
cp .env.example .env

# Windows PowerShell
Copy-Item .env.example .env
```

### Step 5: Generate Application Key

```bash
php artisan key:generate
```

**Output yang diharapkan:**
```
Application key set successfully.
```

Ini akan membuat `APP_KEY` di file `.env`

### Step 6: Konfigurasi Database

Edit file `.env` dengan text editor:

```env
APP_NAME=SI_Prodi_MI
APP_ENV=local
APP_DEBUG=true

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=si_prodi_mi
DB_USERNAME=root
DB_PASSWORD=

# Jika menggunakan password MySQL
DB_PASSWORD=your_mysql_password
```

**Untuk Windows XAMPP (default):**
```env
DB_HOST=localhost
DB_USERNAME=root
DB_PASSWORD=
```

**Untuk Linux/Mac dengan password:**
```env
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Step 7: Buat Database

Sebelum menjalankan migrations, buat database terlebih dahulu.

#### Windows (XAMPP)
```bash
# Gunakan MySQL dari XAMPP
cd C:\xampp\mysql\bin

# Login ke MySQL
mysql -u root

# Di MySQL console
CREATE DATABASE si_prodi_mi;
EXIT;
```

#### Atau gunakan phpmyadmin
1. Buka http://localhost/phpmyadmin
2. Klik "Database" atau "New"
3. Ketik `si_prodi_mi` dan buat database

#### Linux/Mac
```bash
mysql -u root -p

# Di MySQL console
CREATE DATABASE si_prodi_mi;
EXIT;
```

### Step 8: Jalankan Migrations

```bash
php artisan migrate
```

**Output yang diharapkan:**
```
Migration table created successfully.
Migrating: 0001_01_01_000000_create_users_table
Migrated:  0001_01_01_000000_create_users_table (xx.xxms)
...
```

Perintah ini akan membuat semua table di database:
- `admins`
- `dosens`
- `mahasiswas`
- `mata_kuliahs`
- `kelas`
- `stambuks`
- dan table-table lainnya

### Step 9: (Opsional) Jalankan Seeders

```bash
php artisan db:seed
```

Ini akan menambahkan data dummy ke database untuk testing.

### Step 10: Install Node Dependencies (Opsional)

Jika ingin menggunakan asset bundler:

```bash
npm install
npm run build
```

---

## 🔐 Konfigurasi Database

### Detail Tabel yang Dibuat

#### Tabel `admins`
```sql
CREATE TABLE admins (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

#### Tabel `dosens`
```sql
CREATE TABLE dosens (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(255) NOT NULL,
    nip VARCHAR(255) NOT NULL UNIQUE,
    email VARCHAR(255),
    no_hp VARCHAR(50),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

#### Tabel `kelas`
```sql
CREATE TABLE kelas (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    nama_kelas VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

#### Tabel `stambuks`
```sql
CREATE TABLE stambuks (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    tahun_masuk INT NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

#### Tabel `mahasiswas`
```sql
CREATE TABLE mahasiswas (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(255) NOT NULL,
    nim VARCHAR(255) NOT NULL UNIQUE,
    email VARCHAR(255),
    kelas_id BIGINT UNSIGNED,
    stambuk_id BIGINT UNSIGNED,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE,
    FOREIGN KEY (stambuk_id) REFERENCES stambuks(id) ON DELETE CASCADE
);
```

#### Tabel `mata_kuliahs`
```sql
CREATE TABLE mata_kuliahs (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    kode_mk VARCHAR(255) NOT NULL UNIQUE,
    nama_mk VARCHAR(255) NOT NULL,
    sks INT NOT NULL,
    dosen_id BIGINT UNSIGNED,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (dosen_id) REFERENCES dosens(id) ON DELETE SET NULL
);
```

---

## 👤 Membuat Admin User

### Metode 1: Menggunakan Tinker

```bash
# Masuk ke Laravel Tinker shell
php artisan tinker

# Buat admin user
Admin::create([
    'name' => 'Administrator',
    'email' => 'admin@example.com',
    'password' => bcrypt('password123')
])

# Keluar dari Tinker
exit
```

### Metode 2: Menggunakan Seed

Buat file `database/seeders/AdminSeeder.php`:

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
        ]);
    }
}
```

Kemudian jalankan:
```bash
php artisan db:seed --class=AdminSeeder
```

### Metode 3: Menggunakan SQL Query

```sql
INSERT INTO admins (name, email, password, created_at, updated_at) 
VALUES (
    'Administrator',
    'admin@example.com',
    '$2y$12$...(bcrypt hash)...',
    NOW(),
    NOW()
);
```

### ✅ Verifikasi Admin User

```bash
php artisan tinker
Admin::all()

# Output:
# => Illuminate\Database\Eloquent\Collection {#3355
#      all: [
#        App\Models\Admin {#3356
#          id: 1,
#          name: "Administrator",
#          email: "admin@example.com",
#          password: "$2y$12$...",
#          created_at: "2025-11-30 10:30:00",
#          updated_at: "2025-11-30 10:30:00",
#        },
#      ],
#    }
```

---

## 🚀 Jalankan Aplikasi

### Opsi 1: Built-in PHP Server (Recommended untuk Development)

```bash
php artisan serve
```

**Output:**
```
INFO  Server running on [http://127.0.0.1:8000]
```

Buka browser dan akses: **http://localhost:8000**

### Opsi 2: XAMPP Apache

1. Pastikan Apache running di XAMPP Control Panel
2. Copy folder `si-prodi-mi` ke `C:\xampp\htdocs\`
3. Akses di browser: **http://localhost/si-prodi-mi/public**

Tambahkan Virtual Host di `httpd-vhosts.conf`:
```apache
<VirtualHost *:80>
    ServerName si-prodi-mi.local
    DocumentRoot "C:\xampp\htdocs\si-prodi-mi\public"
    <Directory "C:\xampp\htdocs\si-prodi-mi\public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Tambah di `hosts` file:
```
127.0.0.1 si-prodi-mi.local
```

### Opsi 3: Nginx

```nginx
server {
    listen 80;
    server_name si-prodi-mi.local;
    root /var/www/si-prodi-mi/public;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## 🆘 Troubleshooting

### Error: "SQLSTATE[HY000]: General error: 1030 Got error"

**Solusi:**
- Pastikan MySQL service running
- Restart MySQL service
- Periksa konfigurasi database di `.env`

### Error: "No application encryption key has been defined"

**Solusi:**
```bash
php artisan key:generate
```

### Error: "SQLSTATE[1045]: Access denied for user 'root'@'localhost'"

**Solusi:**
- Verifikasi username dan password di `.env`
- Reset MySQL password jika lupa
- Untuk XAMPP: default password MySQL adalah kosong (empty)

### Error: "Base table or view not found"

**Solusi:**
```bash
# Jalankan migrations
php artisan migrate

# Jika migrations sudah ada, reset dan jalankan ulang
php artisan migrate:reset
php artisan migrate
```

### Port 8000 Already in Use

**Solusi:**
```bash
# Jalankan di port berbeda
php artisan serve --port=8001

# Atau kill process yang menggunakan port 8000
# Windows
netstat -ano | findstr :8000
taskkill /PID <PID> /F

# Linux/Mac
lsof -i :8000
kill -9 <PID>
```

### Assets tidak dimuat (CSS/JS)

**Solusi:**
```bash
# Clear cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Build assets
npm run build
```

---

## 📤 Deployment

### Deployment ke Server (Production)

#### 1. Setup Server

Pastikan server memiliki:
- PHP 8.2+
- MySQL 5.7+
- Composer
- Git

#### 2. Clone Repository

```bash
cd /var/www
git clone https://github.com/hafisbatubara/si-prodi-mi.git
cd si-prodi-mi
```

#### 3. Install Dependencies

```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

#### 4. Setup Environment

```bash
cp .env.example .env

# Edit .env dengan konfigurasi production
nano .env
```

Atur:
```env
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:xxxxx

DB_HOST=your_db_host
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

MAIL_FROM_ADDRESS=your_email
```

#### 5. Generate Key & Run Migrations

```bash
php artisan key:generate
php artisan migrate --force
```

#### 6. Set Permissions

```bash
chmod -R 755 storage bootstrap/cache
chmod -R 777 storage bootstrap/cache
```

#### 7. Setup Web Server

Gunakan Apache atau Nginx (lihat config di atas)

#### 8. Enable SSL (HTTPS)

```bash
# Install Let's Encrypt SSL
sudo certbot certonly --apache -d your-domain.com

# Update web server config untuk HTTPS
```

#### 9. Setup Cron Job (untuk queue & scheduler)

```bash
# Edit crontab
crontab -e

# Add line:
* * * * * cd /var/www/si-prodi-mi && php artisan schedule:run >> /dev/null 2>&1
```

---

## ✅ Verifikasi Instalasi

Jalankan commands berikut untuk memastikan semuanya berjalan dengan baik:

```bash
# Check PHP version
php -v

# Check database connection
php artisan tinker
DB::connection()->getPDO()

# Check migrations
php artisan migrate:status

# List all routes
php artisan route:list
```

---

## 🎉 Selesai!

Instalasi sudah berhasil. Akses aplikasi dan login dengan:
- **Email**: admin@example.com
- **Password**: password123

Untuk cara penggunaan sistem, lihat [FEATURES.md](FEATURES.md)

---

**Questions?** Email: hapisbatubara@gmail.com
