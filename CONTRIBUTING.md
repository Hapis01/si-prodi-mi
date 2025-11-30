# 🤝 Panduan Kontribusi

Terima kasih atas minat Anda untuk berkontribusi pada SI Prodi MI! Dokumentasi ini menjelaskan cara berkontribusi pada proyek ini.

## 📋 Daftar Isi

1. [Code of Conduct](#code-of-conduct)
2. [Cara Berkontribusi](#cara-berkontribusi)
3. [Pull Request Process](#pull-request-process)
4. [Standar Kode](#standar-kode)
5. [Commit Message](#commit-message)
6. [Pelaporan Bug](#pelaporan-bug)
7. [Usulan Fitur](#usulan-fitur)

---

## 📜 Code of Conduct

### Komitmen Kami

Kami berkomitmen untuk menyediakan lingkungan yang welcoming dan inspiring untuk semua, regardless of:
- Age
- Body size
- Disability
- Ethnicity
- Gender identity and expression
- Level of experience
- Nationality
- Personal appearance
- Race
- Religion
- Sexual identity and orientation

### Standar Perilaku Kami

**Diharapkan**:
- Menggunakan bahasa yang welcoming dan inclusive
- Respect terhadap berbagai pandangan dan pengalaman
- Menerima kritik constructive dengan baik
- Focus pada yang terbaik untuk community
- Menunjukkan empati terhadap anggota community

**Tidak Diperbolehkan**:
- Penggunaan bahasa atau imagery yang sexualized
- Trolling, insulting/derogatory comments
- Public atau private harassment
- Publishing private information tanpa permission
- Perilaku lain yang dianggap inappropriate

---

## 🎯 Cara Berkontribusi

### 1. Fork Repository

```bash
# Visit https://github.com/hafisbatubara/si-prodi-mi
# Click "Fork" button
# Clone forked repository ke lokal
git clone https://github.com/your-username/si-prodi-mi.git
cd si-prodi-mi
```

### 2. Setup Development Environment

```bash
# Install dependencies
composer install
npm install

# Copy environment file
cp .env.example .env

# Generate key
php artisan key:generate

# Setup database
php artisan migrate

# Run application
php artisan serve
```

### 3. Buat Branch Feature

```bash
# Create dan checkout branch baru
git checkout -b feature/AmazingFeature

# atau untuk bug fix
git checkout -b fix/BugName

# atau untuk documentation
git checkout -b docs/DocumentationName
```

**Naming Convention**:
- `feature/` - Untuk fitur baru
- `fix/` - Untuk bug fix
- `docs/` - Untuk dokumentasi
- `refactor/` - Untuk refactoring kode
- `test/` - Untuk test cases

### 4. Membuat Perubahan

Sebelum coding, pastikan:
- Sudah membaca README.md dan dokumentasi lainnya
- Sudah understand arsitektur sistem
- Sudah discuss dengan maintainer untuk fitur besar

**Best Practices**:
- Keep changes focused dan small
- Follow coding standards (lihat di bawah)
- Test changes secara lokal sebelum push
- Jangan commit file yang tidak perlu (gunakan .gitignore)

### 5. Testing

Pastikan semua test pass:

```bash
# Run tests
php artisan test

# Run specific test
php artisan test --filter=DosenControllerTest

# Run with coverage
php artisan test --coverage
```

Jika menambah fitur baru, tambahkan test juga:

```php
// tests/Feature/DosenTest.php
public function test_can_create_dosen()
{
    $response = $this->post('/admin/dosens', [
        'nama' => 'Dr. Test',
        'nip' => '123456789',
        'email' => 'test@example.com',
    ]);
    
    $response->assertRedirect('/admin/dosens');
    $this->assertDatabaseHas('dosens', ['nip' => '123456789']);
}
```

### 6. Commit Changes

```bash
git add .
git commit -m "Add amazing feature"
git push origin feature/AmazingFeature
```

Lihat [Commit Message](#commit-message) untuk format.

### 7. Open Pull Request

1. Visit your fork di GitHub
2. Click "Compare & pull request" button
3. Fill PR description dengan detail
4. Click "Create pull request"

---

## 📤 Pull Request Process

### Checklist Sebelum Submit PR

- [ ] Kode sudah tested secara lokal
- [ ] Semua test pass (`php artisan test`)
- [ ] Tidak ada lint errors (`php artisan pint`)
- [ ] Code format sesuai standard (PSR-12)
- [ ] Dokumentasi sudah updated (jika perlu)
- [ ] Commit message jelas dan descriptive
- [ ] Tidak ada merge conflicts
- [ ] PR description lengkap

### PR Description Template

```markdown
## 📝 Deskripsi
Brief explanation of what this PR does.

## 🎯 Tipe Perubahan
- [ ] 🐛 Bug fix (non-breaking change yang fix issue)
- [ ] ✨ Feature (non-breaking change yang menambah functionality)
- [ ] 💥 Breaking change (fix atau feature yang cause existing functionality break)
- [ ] 📝 Documentation update

## 📋 How Has This Been Tested?
Describe the tests yang Anda run untuk verify changes.

## ✅ Checklist
- [ ] My code follows the code style of this project
- [ ] I have updated the documentation accordingly
- [ ] I have added tests to cover my changes
- [ ] All new and existing tests passed
- [ ] My change requires a change to the documentation.
- [ ] I have updated the documentation accordingly.

## 🔗 Closes
Fixes #(issue number) atau Resolves #(issue number)

## 📸 Screenshots (jika ada)
[Add screenshots atau demos jika perlu]
```

### Review Process

1. Maintainer akan review PR Anda
2. Mungkin ada request untuk changes
3. Update code berdasarkan feedback
4. Setelah approve, PR akan merged

**Timeline**: Expect review dalam 1-2 minggu

---

## 📝 Standar Kode

### PHP Style (PSR-12)

```php
<?php

namespace App\Http\Controllers;

// 1. Namespace dan use statements
use App\Models\Dosen;
use Illuminate\Http\Request;

// 2. Class definition
class DosenController extends Controller
{
    // 3. Properties (dari abstract ke public)
    private const ITEMS_PER_PAGE = 15;
    protected $service;
    public $name;

    // 4. Constructor
    public function __construct()
    {
        // ...
    }

    // 5. Methods (alphabetical order)
    public function create()
    {
        return view('dosens.create');
    }

    public function destroy($id)
    {
        // ...
    }

    public function edit($id)
    {
        // ...
    }

    public function index()
    {
        return view('dosens.index');
    }

    public function store(Request $request)
    {
        // ...
    }

    public function update(Request $request, $id)
    {
        // ...
    }

    // 6. Private methods
    private function validateInput($data)
    {
        // ...
    }
}
```

**Aturan**:
- Use 4 spaces untuk indentation (tidak tabs)
- Max 120 characters per line
- Camel case untuk method dan property names
- Snake case untuk database column names
- Documented public methods (PHPDoc)

### Blade Templates

```blade
{{-- 1. Blade comments --}}
@extends('layouts.app')

@section('title', 'Dosen List')

@section('content')
    <div class="container">
        {{-- 2. Use consistent formatting --}}
        @if($dosens->count())
            <table>
                @foreach($dosens as $dosen)
                    <tr>
                        <td>{{ $dosen->nama }}</td>
                        <td>{{ $dosen->nip }}</td>
                    </tr>
                @endforeach
            </table>
        @else
            <p>{{ __('No data found') }}</p>
        @endif
    </div>
@endsection

{{-- 3. Use view helpers --}}
@include('partials.form', ['model' => $dosen])
```

### JavaScript Style

```javascript
// 1. Use const/let, avoid var
const DosenManager = {
    // 2. Use camelCase
    init() {
        this.bindEvents();
    },

    // 3. Consistent formatting
    bindEvents() {
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                this.handleDelete(e);
            });
        });
    },

    handleDelete(event) {
        event.preventDefault();
        // ...
    }
};

// 4. Initialize on document ready
document.addEventListener('DOMContentLoaded', () => {
    DosenManager.init();
});
```

---

## 💬 Commit Message

### Format

```
<type>(<scope>): <subject>

<body>

<footer>
```

### Type

- `feat`: A new feature
- `fix`: A bug fix
- `docs`: Documentation only changes
- `style`: Changes that do not affect the meaning of the code (formatting, etc)
- `refactor`: A code change that neither fixes a bug nor adds a feature
- `perf`: A code change that improves performance
- `test`: Adding missing tests or correcting existing tests
- `chore`: Changes to build process, dependencies, etc

### Scope

- `auth` - Authentication related
- `dosen` - Dosen module
- `mahasiswa` - Mahasiswa module
- `mata-kuliah` - Mata Kuliah module
- `dashboard` - Dashboard
- `ui` - UI/UX
- `db` - Database migration/seeding

### Subject

- Gunakan imperative mood ("add feature" bukan "added feature")
- Jangan capitalize first letter
- Jangan gunakan period (.) pada akhir
- Limit to 50 characters

### Body

- Explain **what** dan **why**, bukan **how**
- Wrap at 72 characters
- Separate from subject dengan blank line

### Footer

- Reference issue yang di-close: `Closes #123`
- Mention breaking changes: `BREAKING CHANGE: ...`

### Contoh

```
feat(dosen): add dosen search functionality

Implement search by name and NIP in dosen list page
using database query optimization with indexes.
This improves user experience when dealing with
large number of dosens.

Closes #45
Closes #46
```

---

## 🐛 Pelaporan Bug

### Issue Template

```markdown
## Deskripsi Bug
Clear dan concise description dari bug.

## Cara Reproduce
Steps untuk reproduce behavior:
1. Go to '...'
2. Click on '....'
3. Scroll down to '....'
4. See error

## Expected Behavior
Apa yang seharusnya terjadi

## Actual Behavior
Apa yang actually terjadi

## Screenshots
Jika applicable, add screenshots

## Environment
- OS: [e.g. Windows 10]
- Browser: [e.g. Chrome]
- Laravel Version: [e.g. 12.0]
- PHP Version: [e.g. 8.2]

## Additional Context
Informasi tambahan yang mungkin membantu
```

### Best Practices

- Search existing issues sebelum report baru
- Gunakan deskriptive title
- Sertakan error messages dan logs
- Sertakan steps to reproduce
- Sertakan screenshots jika ada
- Bersama environment details

---

## 💡 Usulan Fitur

### Feature Request Template

```markdown
## Deskripsi
Clear description dari fitur yang diusulkan.

## Use Case
Bagaimana fitur ini akan digunakan?
Siapa user yang mendapat benefit?

## Proposed Solution
Bagaimana Anda membayangkan fitur ini bekerja?

## Alternative Solutions
Sudah ada alternatif yang dipertimbangkan?

## Additional Context
Dokumentasi, mockups, atau context lainnya
```

### Submission Guidelines

1. Cek existing issues dan discussions
2. Berikan clear description dan use cases
3. Sertakan mockups atau screenshots jika ada
4. Explain benefits dan trade-offs
5. Bersedia untuk discuss dan collaborate

---

## 🎓 Development Workflow

### Recommended Flow

```
1. Fork & clone repo
   ↓
2. Create feature branch
   ↓
3. Setup development environment
   ↓
4. Make changes & test
   ↓
5. Commit dengan good messages
   ↓
6. Push ke fork
   ↓
7. Create pull request
   ↓
8. Respond to reviews
   ↓
9. Merge & celebrate! 🎉
```

### Keeping Fork Updated

```bash
# Add upstream remote
git remote add upstream https://github.com/hafisbatubara/si-prodi-mi.git

# Fetch latest from upstream
git fetch upstream

# Rebase your branch
git rebase upstream/main

# Force push (hati-hati!)
git push origin feature/AmazingFeature --force-with-lease
```

---

## 📚 Resources

- [Laravel Documentation](https://laravel.com/docs)
- [PHP PSR-12](https://www.php-fig.org/psr/psr-12/)
- [Conventional Commits](https://www.conventionalcommits.org/)
- [How to Write Good Git Commit Messages](https://chris.beams.io/posts/git-commit/)

---

## ❓ Questions?

- 📧 Email: hapisbatubara@gmail.com
- 💬 Create an issue untuk discussion
- 📖 Check existing documentation

---

## 🙌 Terima Kasih!

Kontribusi Anda sangat dihargai! Together kita membuat SI Prodi MI lebih baik setiap hari.

**Happy coding!** 🚀

---

**Last Updated**: November 2025  
**Version**: 1.0.0
