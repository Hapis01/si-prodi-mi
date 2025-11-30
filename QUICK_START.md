# 🚀 Quick Start Guide

Panduan singkat untuk mulai menggunakan SI Prodi MI dalam 5 menit!

## ⚡ 5 Menit Setup

### Persyaratan
- PHP 8.2+
- MySQL 5.7+
- Composer
- Git

### Step 1: Clone & Setup

```bash
# Clone repository
git clone https://github.com/hafisbatubara/si-prodi-mi.git
cd si-prodi-mi

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate
```

### Step 2: Database Setup

Edit `.env`:
```env
DB_DATABASE=si_prodi_mi
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrations:
```bash
php artisan migrate
```

### Step 3: Create Admin User

```bash
php artisan tinker
Admin::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => bcrypt('password')])
exit
```

### Step 4: Run Application

```bash
php artisan serve
```

Buka browser: **http://localhost:8000**

---

## 📍 Akses Aplikasi

**Landing Page**: http://localhost:8000  
**Login Page**: http://localhost:8000/login  
**Admin Dashboard**: http://localhost:8000/admin

**Credentials**:
- Email: `admin@example.com`
- Password: `password`

---

## 📁 Project Structure

```
si-prodi-mi/
├── app/Http/Controllers/     # Business logic
├── app/Models/               # Database models
├── routes/web.php            # All routes
├── resources/views/          # HTML templates
├── database/migrations/      # Database schema
└── public/assets/images/     # Static images
```

---

## 🔑 Key Files

| File | Purpose |
|------|---------|
| `routes/web.php` | All routes definition |
| `app/Http/Controllers/*` | Request handlers |
| `app/Models/*` | Database models |
| `resources/views/*` | Blade templates |
| `config/auth.php` | Authentication config |

---

## 📚 Full Documentation

- 📖 [README.md](README.md) - Project overview
- 🔧 [INSTALLATION.md](INSTALLATION.md) - Detailed setup
- 🏗️ [ARCHITECTURE.md](ARCHITECTURE.md) - System design
- 🛣️ [ROUTES.md](ROUTES.md) - API endpoints
- ✨ [FEATURES.md](FEATURES.md) - Features explanation
- 🤝 [CONTRIBUTING.md](CONTRIBUTING.md) - Contribution guide

---

## 🆘 Troubleshooting

### Port 8000 sudah dipakai

```bash
php artisan serve --port=8001
```

### Database connection error

```bash
# Periksa .env sudah benar
# Pastikan MySQL running
# Jalankan: php artisan migrate
```

### Permission denied on storage

```bash
chmod -R 777 storage bootstrap/cache
```

---

## 🎯 Next Steps

1. **Eksplorasi Landing Page** - Lihat layout publik
2. **Login sebagai Admin** - Gunakan credentials di atas
3. **Kelola Data** - CRUD dosen, mahasiswa, mata kuliah
4. **Baca Dokumentasi** - Pahami arsitektur sistem
5. **Contribute** - Kembangkan fitur baru!

---

## 📞 Support

- 📧 Email: hapisbatubara@gmail.com
- 📚 Docs: [ARCHITECTURE.md](ARCHITECTURE.md)
- 🐛 Issues: GitHub Issues
- 💬 Discussion: GitHub Discussions

---

**Ready to go? Let's build! 🚀**

**Last Updated**: November 2025
