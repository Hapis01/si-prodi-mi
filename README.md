# SI Prodi MI - Sistem Informasi Program Studi Manajemen Informatika

[![Laravel](https://img.shields.io/badge/Laravel-12.0-red)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-blue)](https://www.php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-MIT-green)](LICENSE)

Sistem Informasi Program Studi Manajemen Informatika (SI Prodi MI) adalah aplikasi web berbasis Laravel yang menyediakan platform terpadu untuk mengelola data dosen, mahasiswa, mata kuliah, kelas, dan stambuk. Sistem ini dilengkapi dengan antarmuka admin yang user-friendly dengan fitur CRUD lengkap dan landing page yang responsif.

## 🎯 Fitur Utama

- **Landing Page Responsif** - Halaman utama dengan tampilan daftar dosen, mahasiswa, dan mata kuliah
- **Admin Login** - Sistem autentikasi admin dengan session management yang aman
- **Admin Dashboard** - Dashboard dengan statistik dan preview data
- **CRUD Manajemen Data:**
  - Kelola Dosen (Tambah, Edit, Hapus, Lihat)
  - Kelola Mahasiswa (Tambah, Edit, Hapus, Lihat)
  - Kelola Mata Kuliah (Tambah, Edit, Hapus, Lihat)
- **Validasi Form** - Validasi input di sisi server dengan pesan error yang jelas
- **Responsive Design** - Antarmuka yang responsive di semua perangkat (desktop, tablet, mobile)
- **Animasi & UX** - Animasi smooth dengan Bootstrap dan JavaScript vanilla
- **Relasi Database** - Relasi antar tabel yang terstruktur dengan baik

## 🛠️ Tech Stack

| Teknologi | Versi | Deskripsi |
|-----------|-------|-----------|
| **Framework** | Laravel | 12.0.1 |
| **PHP** | 8.2.12+ | Backend language |
| **Database** | MySQL | Penyimpanan data |
| **Frontend** | Bootstrap | CSS framework untuk UI responsif |
| **Template Engine** | Blade | Laravel template engine |
| **Authentication** | Laravel Auth | Sistem autentikasi bawaan Laravel |

## 📋 Persyaratan Sistem

- PHP 8.2 atau lebih tinggi
- MySQL 5.7 atau MariaDB 10.3 atau lebih tinggi
- Composer (untuk mengelola dependency PHP)
- Node.js & npm (untuk asset management)
- Web server (Apache, Nginx, atau built-in PHP server)

## 🚀 Panduan Instalasi Cepat

### 1. Clone Repository
```bash
git clone https://github.com/hafisbatubara/si-prodi-mi.git
cd si-prodi-mi
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=si_prodi_mi
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Jalankan Migrations & Seeder
```bash
php artisan migrate
php artisan db:seed
```

### 6. Buat Admin User (Opsional)
```bash
php artisan tinker
Admin::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => bcrypt('password')])
exit
```

### 7. Jalankan Server
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://127.0.0.1:8000`

Untuk panduan instalasi detail, lihat [INSTALLATION.md](INSTALLATION.md)

## 📁 Struktur Folder

```
si-prodi-mi/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AdminController.php      # Controller admin dashboard
│   │       ├── AuthController.php       # Controller login/logout
│   │       ├── DosenController.php      # CRUD dosen
│   │       ├── MahasiswaController.php  # CRUD mahasiswa
│   │       ├── MataKuliahController.php # CRUD mata kuliah
│   │       └── LandingController.php    # Controller landing page
│   └── Models/
│       ├── Admin.php                    # Model admin user
│       ├── Dosen.php                    # Model dosen
│       ├── Mahasiswa.php                # Model mahasiswa
│       ├── MataKuliah.php               # Model mata kuliah
│       ├── Kelas.php                    # Model kelas
│       └── Stambuk.php                  # Model stambuk
├── config/
│   └── auth.php                         # Konfigurasi autentikasi
├── database/
│   ├── migrations/                      # Database migration files
│   └── seeders/                         # Database seeder files
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php           # Main layout
│   │   ├── auth/
│   │   │   └── login.blade.php         # Login page
│   │   ├── admin/
│   │   │   ├── dashboard.blade.php     # Admin dashboard
│   │   │   ├── dosens/                 # Dosen CRUD views
│   │   │   ├── mahasiswas/             # Mahasiswa CRUD views
│   │   │   └── mata_kuliahs/           # Mata kuliah CRUD views
│   │   ├── partials/                   # Partial views (tables)
│   │   └── landing.blade.php           # Landing page
│   ├── css/
│   │   └── app.css                     # Custom CSS
│   └── js/
│       └── app.js                      # Custom JavaScript
├── routes/
│   └── web.php                          # Web routes
├── public/
│   └── assets/
│       └── images/
│           └── logo1.png               # Logo aplikasi
├── .env.example                         # Environment template
├── composer.json                        # PHP dependencies
├── package.json                         # Node.js dependencies
└── README.md                            # File ini
```

## 🔐 Autentikasi & Otorisasi

Sistem menggunakan Laravel Authentication dengan guard custom `admin`:

- **Guard**: `auth:admin` - Proteksi routes admin
- **Model**: `App\Models\Admin` - Model user admin
- **Provider**: `admins` - Eloquent provider di `config/auth.php`
- **Session**: Secure session dengan CSRF protection

Admin routes memerlukan login untuk mengakses dashboard dan CRUD:
```php
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('admin/dosens', DosenController::class, ['as' => 'admin']);
    // ... resource routes lainnya
});
```

## 📊 Database Schema

### Tabel `admins`
```sql
id              | integer, primary key
name            | string
email           | string, unique
password        | string
timestamps      | created_at, updated_at
```

### Tabel `dosens`
```sql
id              | integer, primary key
nama            | string
nip             | string, unique
email           | string, nullable
no_hp           | string, nullable
timestamps      | created_at, updated_at
```

### Tabel `mahasiswas`
```sql
id              | integer, primary key
nama            | string
nim             | string, unique
email           | string, nullable
kelas_id        | foreign key → kelas.id
stambuk_id      | foreign key → stambuk.id
timestamps      | created_at, updated_at
```

### Tabel `mata_kuliahs`
```sql
id              | integer, primary key
kode_mk         | string, unique
nama_mk         | string
sks             | integer
dosen_id        | foreign key → dosens.id
timestamps      | created_at, updated_at
```

### Tabel `kelas`
```sql
id              | integer, primary key
nama_kelas      | string
timestamps      | created_at, updated_at
```

### Tabel `stambuks`
```sql
id              | integer, primary key
tahun_masuk     | integer
timestamps      | created_at, updated_at
```

## 🛣️ Routes & Endpoints

### Public Routes
| Method | Route | Controller | Deskripsi |
|--------|-------|-----------|-----------|
| GET | `/` | LandingController@index | Landing page |
| GET | `/login` | AuthController@showLogin | Halaman login |
| POST | `/login` | AuthController@login | Process login |
| POST | `/logout` | AuthController@logout | Process logout |

### Admin Routes (Protected by `auth:admin`)
| Method | Route | Controller | Deskripsi |
|--------|-------|-----------|-----------|
| GET | `/admin` | AdminController@dashboard | Admin dashboard |
| GET | `/admin/dosens` | DosenController@index | List dosen |
| GET | `/admin/dosens/create` | DosenController@create | Form tambah dosen |
| POST | `/admin/dosens` | DosenController@store | Save dosen |
| GET | `/admin/dosens/{id}/edit` | DosenController@edit | Form edit dosen |
| PUT | `/admin/dosens/{id}` | DosenController@update | Update dosen |
| DELETE | `/admin/dosens/{id}` | DosenController@destroy | Delete dosen |

Sama dengan pattern di atas untuk `mahasiswas` dan `mata-kuliahs`.

Untuk detail lengkap, lihat [ROUTES.md](ROUTES.md)

## 🎨 UI/UX Features

- **Responsive Layout** - Bootstrap 5 grid system untuk layout responsif
- **Smooth Animations** - CSS transitions dan JavaScript untuk animasi kartu
- **Form Validation** - Client & server-side validation dengan pesan error
- **Status Messages** - Flash messages untuk feedback operasi (success/error)
- **Dark Mode Ready** - CSS custom properties untuk mudah dikustomisasi
- **Accessibility** - Semantic HTML dan aria labels untuk aksesibilitas

## 📖 Dokumentasi Lengkap

- [INSTALLATION.md](INSTALLATION.md) - Panduan instalasi lengkap
- [ARCHITECTURE.md](ARCHITECTURE.md) - Arsitektur sistem dan flow
- [FEATURES.md](FEATURES.md) - Penjelasan fitur-fitur
- [ROUTES.md](ROUTES.md) - Daftar lengkap routes dan endpoints
- [CONTRIBUTING.md](CONTRIBUTING.md) - Panduan kontribusi

## 🤝 Kontribusi

Kami menerima kontribusi dari semua kalangan! Silakan baca [CONTRIBUTING.md](CONTRIBUTING.md) untuk detail cara berkontribusi.

### Step Kontribusi:
1. Fork repository
2. Buat branch feature (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 Lisensi

Proyek ini dilisensikan di bawah MIT License - lihat file [LICENSE](LICENSE) untuk detail.

## 👤 Author

**Hafiz Batubara**
- Email: hapisbatubara@gmail.com
- GitHub: [@hafisbatubara](https://github.com/hafisbatubara)

## 🙏 Ucapan Terima Kasih

- Laravel Framework - Web framework yang powerful
- Bootstrap - CSS framework yang responsif
- Semua kontributor dan pengguna yang telah memberikan feedback

## 📞 Support & Contact

Jika Anda memiliki pertanyaan atau masalah, silakan:
- 📧 Email: hapisbatubara@gmail.com
- 🐛 Buat Issue di GitHub
- 💬 Buka Discussion untuk diskusi umum

---

**Last Updated**: November 2025  
**Version**: 1.0.0
