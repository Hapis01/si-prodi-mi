# 🏗️ Arsitektur Sistem SI Prodi MI

Dokumentasi lengkap arsitektur dan flow aplikasi SI Prodi MI.

## 📋 Daftar Isi

1. [Architectural Overview](#architectural-overview)
2. [MVC Pattern](#mvc-pattern)
3. [Authentication Flow](#authentication-flow)
4. [Database Schema & Relationships](#database-schema--relationships)
5. [Request Flow](#request-flow)
6. [Module Descriptions](#module-descriptions)

---

## 🔶 Architectural Overview

SI Prodi MI menggunakan **Laravel MVC Architecture** dengan konsep separation of concerns:

```
┌─────────────────────────────────────────────────────────────┐
│                    CLIENT (Browser)                         │
└────────────────────────┬────────────────────────────────────┘
                         │ HTTP Request/Response
                         ▼
┌─────────────────────────────────────────────────────────────┐
│                    ROUTING LAYER                            │
│                  (routes/web.php)                           │
│  ├─ Public Routes (Landing, Login)                          │
│  └─ Protected Routes (Admin, CRUD)                          │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│              MIDDLEWARE LAYER                               │
│  ├─ auth:admin (Autentikasi)                               │
│  ├─ csrf (CSRF Protection)                                  │
│  └─ Custom Middleware                                       │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│            CONTROLLER LAYER                                 │
│  ├─ AuthController                                          │
│  ├─ LandingController                                       │
│  ├─ AdminController                                         │
│  ├─ DosenController                                         │
│  ├─ MahasiswaController                                     │
│  └─ MataKuliahController                                    │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│            MODEL LAYER (Eloquent ORM)                       │
│  ├─ Admin                                                   │
│  ├─ Dosen (relationships)                                   │
│  ├─ Mahasiswa (relationships)                               │
│  ├─ MataKuliah (relationships)                              │
│  ├─ Kelas (relationships)                                   │
│  └─ Stambuk (relationships)                                 │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│            DATABASE LAYER (MySQL)                           │
│  ├─ admins                                                  │
│  ├─ dosens                                                  │
│  ├─ mahasiswas                                              │
│  ├─ mata_kuliahs                                            │
│  ├─ kelas                                                   │
│  └─ stambuks                                                │
└─────────────────────────────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│            VIEW LAYER (Blade Templates)                     │
│  ├─ layouts/app.blade.php (Main Layout)                     │
│  ├─ auth/login.blade.php (Login Page)                       │
│  ├─ landing.blade.php (Landing Page)                        │
│  ├─ admin/dashboard.blade.php (Admin Dashboard)             │
│  ├─ admin/[resources]/ (CRUD Pages)                         │
│  └─ partials/ (Reusable Components)                         │
└─────────────────────────────────────────────────────────────┘
```

---

## 📐 MVC Pattern

### Model Layer

Models mendefinisikan struktur data dan relationships:

```php
// Model dengan relationships
namespace App\Models;

class Dosen extends Model
{
    protected $fillable = ['nama', 'nip', 'email', 'no_hp'];
    
    // Relationship: Satu Dosen bisa mengajar banyak Mata Kuliah
    public function mataKuliah()
    {
        return $this->hasMany(MataKuliah::class, 'dosen_id');
    }
}
```

**Model yang Ada:**
- `Admin` - User admin dengan Authenticatable
- `Dosen` - Data dosen
- `Mahasiswa` - Data mahasiswa
- `MataKuliah` - Data mata kuliah
- `Kelas` - Data kelas
- `Stambuk` - Data stambuk (tahun masuk)

### View Layer

Views menggunakan Blade templating engine:

```blade
{{-- layouts/app.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
</head>
<body>
    @include('partials.navbar')
    
    @yield('content')
    
    @include('partials.footer')
</body>
</html>
```

**View yang Ada:**
- **Layouts**: `app.blade.php` (main layout)
- **Auth Views**: `login.blade.php`
- **Landing Page**: `landing.blade.php`
- **Admin Views**:
  - `admin/dashboard.blade.php`
  - `admin/dosens/index.blade.php`, `create.blade.php`, `edit.blade.php`
  - `admin/mahasiswas/...` (similar structure)
  - `admin/mata_kuliahs/...` (similar structure)
- **Partials**: `dosen_table.blade.php`, `mahasiswa_table.blade.php`, etc.

### Controller Layer

Controllers handle business logic:

```php
// Example: DosenController
namespace App\Http\Controllers;

class DosenController extends Controller
{
    // Display all dosens
    public function index()
    {
        $dosens = Dosen::orderBy('nama')->get();
        return view('admin.dosens.index', compact('dosens'));
    }
    
    // Show create form
    public function create()
    {
        return view('admin.dosens.create');
    }
    
    // Store new dosen
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:255|unique:dosens,nip',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'nullable|string|max:50',
        ]);
        
        Dosen::create($data);
        return redirect()->route('admin.dosens.index')
                       ->with('success', 'Dosen berhasil ditambahkan');
    }
    
    // Similar methods: edit(), update(), destroy()
}
```

**Controllers yang Ada:**
- `AuthController` - Login, logout
- `LandingController` - Landing page
- `AdminController` - Dashboard
- `DosenController` - CRUD Dosen
- `MahasiswaController` - CRUD Mahasiswa
- `MataKuliahController` - CRUD Mata Kuliah

---

## 🔐 Authentication Flow

### Login Process

```
┌──────────────────────────────────────────────────────────────┐
│ 1. User visits /login                                        │
└────────────────────┬─────────────────────────────────────────┘
                     ▼
┌──────────────────────────────────────────────────────────────┐
│ 2. AuthController::showLogin()                               │
│    - Return view('auth.login')                               │
└────────────────────┬─────────────────────────────────────────┘
                     ▼
┌──────────────────────────────────────────────────────────────┐
│ 3. User fills login form & submits (POST /login)             │
└────────────────────┬─────────────────────────────────────────┘
                     ▼
┌──────────────────────────────────────────────────────────────┐
│ 4. AuthController::login()                                   │
│    - Validate email & password                               │
│    - Auth::guard('admin')->attempt($credentials)             │
└────────────────────┬─────────────────────────────────────────┘
                     ▼
┌──────────────────────────────────────────────────────────────┐
│ 5. Hash Check                                                │
│    - Hash::check(plaintext, hashed) → true/false             │
│    - Support bcrypt, MD5, SHA1 (legacy)                      │
└────────────────────┬─────────────────────────────────────────┘
                     ▼
┌──────────────────────────────────────────────────────────────┐
│ 6. Login Success/Failure                                     │
│    - Success: Regenerate session → Redirect /admin            │
│    - Failure: Return login with error message                │
└──────────────────────────────────────────────────────────────┘
```

### Guard Configuration

Sistem menggunakan **custom guard `admin`** di `config/auth.php`:

```php
'guards' => [
    'admin' => [
        'driver' => 'session',
        'provider' => 'admins',
    ],
],

'providers' => [
    'admins' => [
        'driver' => 'eloquent',
        'model' => App\Models\Admin::class,
    ],
],
```

### Session Management

```php
// AuthController::login()
if (Auth::guard('admin')->attempt($credentials, $request->remember)) {
    // 1. Regenerate session untuk security
    $request->session()->regenerate();
    
    // 2. Store admin info di session
    // 3. Set remember token jika remember me di-check
    
    return redirect()->intended(route('admin.dashboard'));
}
```

### Protected Routes

Routes dilindungi dengan middleware `auth:admin`:

```php
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');
    
    Route::resource('admin/dosens', DosenController::class, 
        ['as' => 'admin']);
    // ... etc
});
```

**Usage dalam Blade:**
```blade
@auth('admin')
    {{-- Show untuk admin yang login --}}
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
@else
    {{-- Show untuk guest --}}
    <a href="{{ route('login') }}">Login</a>
@endauth
```

---

## 📊 Database Schema & Relationships

### Entity Relationship Diagram (ERD)

```
┌─────────────────┐
│    admins       │
├─────────────────┤
│ id (PK)         │
│ name            │
│ email (unique)  │
│ password        │
│ timestamps      │
└─────────────────┘

┌──────────────────┐      one-to-many     ┌──────────────────┐
│     dosens       │◄────────────────────►│  mata_kuliahs     │
├──────────────────┤                      ├──────────────────┤
│ id (PK)          │                      │ id (PK)          │
│ nama             │                      │ kode_mk (unique) │
│ nip (unique)     │                      │ nama_mk          │
│ email            │                      │ sks              │
│ no_hp            │                      │ dosen_id (FK)    │
│ timestamps       │                      │ timestamps       │
└──────────────────┘                      └──────────────────┘

┌──────────────────┐                      ┌──────────────────┐
│     kelas        │◄────────────────────►│   mahasiswas     │
├──────────────────┤      one-to-many     ├──────────────────┤
│ id (PK)          │                      │ id (PK)          │
│ nama_kelas       │                      │ nama             │
│ timestamps       │                      │ nim (unique)     │
└──────────────────┘                      │ email            │
                                          │ kelas_id (FK)    │
                                          │ stambuk_id (FK)  │
                                          │ timestamps       │
                                          └──────────────────┘
                                                    ▲
                                                    │
                                                    │
                                          ┌──────────────────┐
                                          │   stambuks       │
                                          ├──────────────────┤
                                          │ id (PK)          │
                                          │ tahun_masuk      │
                                          │ timestamps       │
                                          └──────────────────┘
```

### Model Relationships

#### Dosen Model
```php
class Dosen extends Model
{
    // One-to-Many: Satu dosen mengajar banyak mata kuliah
    public function mataKuliah()
    {
        return $this->hasMany(MataKuliah::class, 'dosen_id');
    }
}
```

#### Mahasiswa Model
```php
class Mahasiswa extends Model
{
    // Many-to-One: Banyak mahasiswa dalam satu kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
    
    // Many-to-One: Banyak mahasiswa dalam satu angkatan
    public function stambuk()
    {
        return $this->belongsTo(Stambuk::class, 'stambuk_id');
    }
}
```

#### MataKuliah Model
```php
class MataKuliah extends Model
{
    // Many-to-One: Banyak mata kuliah diajar satu dosen
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }
}
```

### Eloquent Query Examples

```php
// Get all dosens dengan mata kuliah mereka
$dosens = Dosen::with('mataKuliah')->get();

// Get mahasiswa dengan kelas & stambuk
$mahasiswas = Mahasiswa::with(['kelas', 'stambuk'])->get();

// Get mata kuliah dengan nama dosen
$mataKuliah = MataKuliah::with('dosen')->get();

// Filter dosen berdasarkan mata kuliah
$dosen = Dosen::whereHas('mataKuliah', function($q) {
    $q->where('kode_mk', 'PRG001');
})->first();
```

---

## 🔄 Request Flow

### Landing Page Request Flow

```
GET / ────────────────► Router ──────────────► LandingController@index
                                                        │
                                                        ▼
                                      Fetch data from database
                                      - Dosen::all()
                                      - Mahasiswa::with(['kelas','stambuk'])->get()
                                      - MataKuliah::with('dosen')->get()
                                                        │
                                                        ▼
                                      Return view with data
                                      view('landing', compact(...))
                                                        │
                                                        ▼
                                      Blade renders HTML
                                      - layouts/app.blade.php
                                      - Include partials
                                      - Output HTML
                                                        │
                                                        ▼
                                      Browser ◄────────── HTML Response
                                      Display landing page with tables
```

### CRUD Create Flow

```
1. GET /admin/dosens/create
   └─► DosenController@create()
       └─► return view('admin.dosens.create')
       
2. User fills form & submits
   
3. POST /admin/dosens
   └─► Middleware: auth:admin (check jika login)
       └─► Middleware: csrf (verify token)
           └─► DosenController@store(Request $request)
               ├─► Validate input
               ├─► Create record: Dosen::create($data)
               ├─► Log action (opsional)
               └─► Redirect dengan flash message
               
4. Redirect to GET /admin/dosens
   └─► DosenController@index()
       └─► Return view dengan updated list
```

### CRUD Update Flow

```
1. GET /admin/dosens/{id}/edit
   └─► DosenController@edit(Dosen $dosen)
       └─► return view('admin.dosens.edit', compact('dosen'))
       
2. User edits form & submits
   
3. PUT /admin/dosens/{id}
   └─► Middleware: auth:admin
       └─► Middleware: csrf
           └─► DosenController@update(Request $request, Dosen $dosen)
               ├─► Validate input
               ├─► Update record: $dosen->update($data)
               └─► Redirect dengan flash message
               
4. Redirect to GET /admin/dosens
```

### CRUD Delete Flow

```
1. GET /admin/dosens (show list)
   └─► User clicks delete button
   
2. DELETE /admin/dosens/{id}
   └─► Middleware: auth:admin
       └─► Middleware: csrf
           └─► DosenController@destroy(Dosen $dosen)
               ├─► Delete record: $dosen->delete()
               ├─► Log action
               └─► Redirect dengan flash message
               
3. Redirect to GET /admin/dosens
   └─► Show updated list tanpa data yang dihapus
```

---

## 📦 Module Descriptions

### 1. Authentication Module

**Lokasi**: `app/Http/Controllers/AuthController.php`

**Tanggung Jawab**:
- Menampilkan halaman login
- Memproses login request
- Validasi credentials
- Session management
- Logout

**Key Methods**:
```php
showLogin()     // GET /login
login()         // POST /login
logout()        // POST /logout
```

---

### 2. Landing Page Module

**Lokasi**: `app/Http/Controllers/LandingController.php`

**Tanggung Jawab**:
- Menampilkan landing page publik
- Fetch data dosen, mahasiswa, mata kuliah
- Load relationships (kelas, stambuk, dosen)

**Key Methods**:
```php
index()    // GET /
```

---

### 3. Admin Dashboard Module

**Lokasi**: `app/Http/Controllers/AdminController.php`

**Tanggung Jawab**:
- Menampilkan admin dashboard
- Statistik data (count)
- Preview data dengan relationships

**Key Methods**:
```php
dashboard()    // GET /admin
```

---

### 4. Resource CRUD Modules

#### DosenController
**Lokasi**: `app/Http/Controllers/DosenController.php`

**Fitur**:
- List semua dosen dengan pagination
- Create dosen baru
- Edit data dosen
- Delete dosen
- Validation: nama, nip (unique), email (optional), no_hp (optional)

**Key Methods**:
```php
index()      // GET /admin/dosens
create()     // GET /admin/dosens/create
store()      // POST /admin/dosens
edit()       // GET /admin/dosens/{id}/edit
update()     // PUT /admin/dosens/{id}
destroy()    // DELETE /admin/dosens/{id}
```

#### MahasiswaController
**Lokasi**: `app/Http/Controllers/MahasiswaController.php`

**Fitur**:
- List mahasiswa dengan relasi kelas & stambuk
- Create mahasiswa baru
- Edit data mahasiswa
- Delete mahasiswa
- Validation: nama, nim (unique), email (optional), kelas_id, stambuk_id

**Key Methods**:
```php
index()      // GET /admin/mahasiswas
create()     // GET /admin/mahasiswas/create
store()      // POST /admin/mahasiswas
edit()       // GET /admin/mahasiswas/{id}/edit
update()     // PUT /admin/mahasiswas/{id}
destroy()    // DELETE /admin/mahasiswas/{id}
```

#### MataKuliahController
**Lokasi**: `app/Http/Controllers/MataKuliahController.php`

**Fitur**:
- List mata kuliah dengan nama dosen
- Create mata kuliah baru
- Edit mata kuliah
- Delete mata kuliah
- Validation: kode_mk (unique), nama_mk, sks, dosen_id

**Key Methods**:
```php
index()      // GET /admin/mata-kuliahs
create()     // GET /admin/mata-kuliahs/create
store()      // POST /admin/mata-kuliahs
edit()       // GET /admin/mata-kuliahs/{id}/edit
update()     // PUT /admin/mata-kuliahs/{id}
destroy()    // DELETE /admin/mata-kuliahs/{id}
```

---

## 🔒 Security Features

### 1. CSRF Protection
```blade
{{-- Dalam setiap form --}}
<form method="POST" action="">
    @csrf
    {{-- fields --}}
</form>
```

### 2. Password Hashing
```php
// Store password
'password' => bcrypt($plainPassword)

// Verify password
Hash::check($plainPassword, $hashedPassword)
```

### 3. Authentication Guard
```php
// Protect routes
Route::middleware('auth:admin')->group(function () {
    // routes
});
```

### 4. Session Regeneration
```php
// Setelah login
$request->session()->regenerate();

// Setelah logout
$request->session()->invalidate();
$request->session()->regenerateToken();
```

### 5. Validation
```php
$request->validate([
    'email' => 'required|email',
    'nip' => 'required|unique:dosens,nip',
    'sks' => 'required|integer|min:1|max:4',
]);
```

---

## 🎨 Frontend Architecture

### Layout Structure

```
layouts/app.blade.php
├─ <head>
│  ├─ Bootstrap 5 CSS
│  └─ Custom CSS
├─ <body>
│  ├─ Navbar (dengan logo, nav links, login/logout)
│  ├─ Main Content
│  │  └─ @yield('content')
│  ├─ Footer
│  └─ Scripts
│     ├─ Bootstrap JS
│     ├─ Card animation script
│     └─ Counter animation script
```

### CSS Custom

```css
:root {
    --accent: #4f46e5;  /* Warna accent primary */
}

/* Animations */
.card-animate { /* Animasi kartu saat load */ }
.fade-in { /* Fade in animation */ }

/* Components */
.btn-accent { /* Button dengan warna accent */ }
.hero { /* Hero section background */ }
.table-hover { /* Table row hover effect */ }
```

---

## 📈 Scalability Considerations

Untuk scalability di masa depan:

1. **Pagination** - Tambahkan pagination untuk list besar
   ```php
   $dosens = Dosen::paginate(15);
   ```

2. **Search & Filter** - Tambahkan search functionality
   ```php
   Dosen::where('nama', 'like', "%{$search}%")->get();
   ```

3. **API Layer** - Buat API endpoints untuk frontend JS
   ```php
   Route::api('/dosens', 'DosenController@indexApi');
   ```

4. **Caching** - Cache hasil query yang heavy
   ```php
   Cache::remember('dosens', 3600, function() {
       return Dosen::all();
   });
   ```

5. **Queue** - Gunakan queue untuk task berat
   ```php
   dispatch(new ImportDosens($file));
   ```

---

## 🧪 Testing Architecture

Lokasi: `tests/`

**Struktur**:
```
tests/
├─ Feature/
│  ├─ Auth/
│  ├─ Landing/
│  └─ Admin/
└─ Unit/
   ├─ Models/
   └─ Controllers/
```

**Example Test**:
```php
public function test_user_can_login()
{
    $admin = Admin::factory()->create();
    
    $response = $this->post('/login', [
        'email' => $admin->email,
        'password' => 'password',
    ]);
    
    $this->assertAuthenticatedAs($admin, 'admin');
}
```

---

**Last Updated**: November 2025  
**Version**: 1.0.0
