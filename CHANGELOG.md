# 📝 Changelog

Semua catatan perubahan penting untuk SI Prodi MI akan didokumentasikan di file ini.

Format berdasarkan [Keep a Changelog](https://keepachangelog.com/en/1.0.0/)
dan project ini mengikuti [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [1.0.0] - 2025-11-26

### Rilis Pertama - MVP Complete

Rilis pertama SI Prodi MI dengan fitur lengkap untuk mengelola data Program Studi Manajemen Informatika.

### ✨ Added

#### Core Features
- **Landing Page** - Halaman publik menampilkan daftar dosen, mahasiswa, dan mata kuliah
- **Admin Authentication** - Login system dengan email & password menggunakan Laravel Auth guard `admin`
- **Admin Dashboard** - Dashboard dengan statistik (count) dan preview data dengan action links
- **CRUD Dosen** - Kelola data dosen (Create, Read, Update, Delete)
- **CRUD Mahasiswa** - Kelola data mahasiswa dengan relasi kelas dan stambuk
- **CRUD Mata Kuliah** - Kelola mata kuliah dengan relasi ke dosen pengajar

#### Technical Features
- Authentication dengan `auth:admin` guard di `config/auth.php`
- Password hashing dengan bcrypt + legacy password support (MD5, SHA1) dengan auto-rehash
- Session management dengan session regeneration setelah login
- CSRF protection di semua form
- Server-side validation dengan pesan error yang jelas
- Eloquent ORM dengan model relationships (hasMany, belongsTo)
- Database migrations untuk semua tabel
- Resource routing untuk CRUD operations

#### UI/UX Features
- Bootstrap 5 responsive design
- Smooth card animations menggunakan CSS transitions
- Counter animation untuk statistik di dashboard
- Flash messages untuk feedback user
- Responsive navbar dengan conditional links (login/logout)
- Logo branding di navbar
- Semantic HTML & accessibility

#### Documentation
- Comprehensive README dengan project overview
- INSTALLATION.md dengan step-by-step setup guide
- ARCHITECTURE.md dengan system design & flow
- ROUTES.md dengan dokumentasi lengkap semua endpoints
- FEATURES.md dengan penjelasan setiap fitur
- CONTRIBUTING.md dengan panduan kontribusi
- QUICK_START.md untuk setup cepat
- LICENSE file (MIT)

### 🗄️ Database Schema

Struktur tabel yang dibuat:
- `admins` - Admin users
- `dosens` - Data dosen
- `mahasiswas` - Data mahasiswa
- `mata_kuliahs` - Data mata kuliah
- `kelas` - Daftar kelas
- `stambuks` - Daftar stambuk (tahun masuk)

### 🔄 Models & Relationships

- `Dosen` model dengan relationship `hasMany(MataKuliah)`
- `Mahasiswa` model dengan relationships `belongsTo(Kelas)` & `belongsTo(Stambuk)`
- `MataKuliah` model dengan relationship `belongsTo(Dosen)`
- `Kelas` & `Stambuk` models
- `Admin` model dengan Authenticatable trait

### 🛣️ Routes

**Public Routes**:
- `GET /` - Landing page
- `GET /login` - Login form
- `POST /login` - Process login
- `POST /logout` - Process logout

**Protected Admin Routes** (auth:admin):
- `GET /admin` - Dashboard
- RESTful resource routes untuk dosens, mahasiswas, mata-kuliahs

### 🎮 Controllers

- `AuthController` - Login/logout logic
- `LandingController` - Landing page dengan fetch semua data
- `AdminController` - Dashboard dengan statistik
- `DosenController` - CRUD dosen operations
- `MahasiswaController` - CRUD mahasiswa operations
- `MataKuliahController` - CRUD mata kuliah operations

### 📄 Blade Views

- `layouts/app.blade.php` - Main layout dengan navbar, footer, animations
- `auth/login.blade.php` - Login form
- `landing.blade.php` - Landing page dengan tabel dosen, mahasiswa, mata kuliah
- `admin/dashboard.blade.php` - Dashboard dengan cards dan preview tables
- `admin/dosens/*` - Create, edit, index views untuk dosen
- `admin/mahasiswas/*` - Create, edit, index views untuk mahasiswa
- `admin/mata_kuliahs/*` - Create, edit, index views untuk mata kuliah
- `partials/dosen_table.blade.php` - Dosen table component
- `partials/mahasiswa_table.blade.php` - Mahasiswa table component
- `partials/mata_kuliah_table.blade.php` - Mata kuliah table component

### 🔒 Security

- CSRF token protection pada semua forms
- Password hashing dengan bcrypt
- Session regeneration setelah login
- Session invalidation setelah logout
- Input validation dengan Laravel validate()
- Database constraints (unique, foreign keys)
- Auth guard protection untuk admin routes

### 🎨 UI Components

- Responsive navbar dengan logo
- Bootstrap 5 grid layout
- Card components dengan animations
- Form inputs dengan Bootstrap styling
- Alert/success messages
- Tables dengan hover effects
- Buttons dengan primary/secondary styling

---

## [Upcoming] - Future Releases

### Planned Features (v1.1.0)

- [ ] Pagination untuk list pages
- [ ] Search & filter functionality
- [ ] Export to PDF/Excel
- [ ] Bulk operations (import)
- [ ] User roles & permissions (Admin, Operator, Viewer)
- [ ] Activity logging & audit trail
- [ ] Notification system
- [ ] API endpoints (JSON responses)
- [ ] Dark mode support
- [ ] Email notifications
- [ ] Two-factor authentication (2FA)

### Improvements (v1.1.0)

- [ ] Add unit tests
- [ ] Add feature tests
- [ ] Improve form validation messages
- [ ] Add image upload untuk photo profile
- [ ] Add soft delete untuk data
- [ ] Add timestamps tracking
- [ ] Improve error handling
- [ ] Add rate limiting untuk API

### Documentation (v1.1.0)

- [ ] API documentation (Swagger/OpenAPI)
- [ ] Video tutorials
- [ ] Database schema diagram
- [ ] Postman collection
- [ ] Video walkthrough features

---

## Version History

### v1.0.0 - 2025-11-26
- Initial release dengan fitur MVP lengkap

---

## Breaking Changes

Belum ada breaking changes pada v1.0.0.

---

## Known Issues

Tidak ada known issues pada saat release v1.0.0.

Jika Anda menemukan issues, silakan laporkan di [GitHub Issues](https://github.com/hafisbatubara/si-prodi-mi/issues).

---

## Contributors

### v1.0.0
- **Hafiz Batubara** - Author & Lead Developer
  - Email: hapisbatubara@gmail.com
  - GitHub: [@hafisbatubara](https://github.com/hafisbatubara)

---

## How to Upgrade

### From v1.0.0 to v1.1.0 (Upcoming)

```bash
# Pull latest code
git pull origin main

# Update dependencies
composer update
npm install

# Run migrations (jika ada)
php artisan migrate

# Clear cache
php artisan cache:clear
php artisan view:clear
```

---

## Support & Feedback

Jika Anda memiliki feedback atau suggestion untuk versi berikutnya:
- 📧 Email: hapisbatubara@gmail.com
- 📝 Create issue di GitHub
- 💬 Start discussion di GitHub

---

## Acknowledgments

- Laravel Framework & Community
- Bootstrap CSS Framework
- All contributors dan users yang memberikan feedback

---

**Last Updated**: 2025-11-26

---

## Format Guide

Untuk kontributor yang ingin add entries ke changelog:

```markdown
### Added
- New feature description

### Changed
- Modified feature description

### Deprecated
- Soon to be removed feature

### Removed
- Removed feature

### Fixed
- Bug fix description

### Security
- Security vulnerability fixes
```

---

**Ready to contribute? Check [CONTRIBUTING.md](CONTRIBUTING.md)!**
