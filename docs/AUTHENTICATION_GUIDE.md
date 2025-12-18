# Sistem Autentikasi Play Math

Dokumentasi lengkap untuk sistem autentikasi Laravel yang telah diimplementasikan.

## 📋 Daftar Isi

1. [Fitur Utama](#fitur-utama)
2. [Struktur File](#struktur-file)
3. [Panduan Penggunaan](#panduan-penggunaan)
4. [Implementasi Detail](#implementasi-detail)
5. [Database Schema](#database-schema)
6. [Middleware](#middleware)
7. [Routes](#routes)
8. [Testing](#testing)

---

## 🎯 Fitur Utama

### ✅ Implemented Features

1. **User Registration**
   - Form validasi lengkap
   - Password hashing dengan bcrypt (otomatis melalui model casting)
   - Seleksi kelas (SD4-SMP9)
   - Auto-login setelah registrasi
   - Validasi email unik

2. **User Login**
   - Form login sederhana dan intuitif
   - "Remember Me" functionality (memperpanjang session sampai 1 tahun)
   - Session regeneration untuk keamanan
   - Error handling yang jelas
   - Redirect ke intended route setelah login

3. **Logout Functionality**
   - Session invalidation
   - CSRF token regeneration
   - Penghapusan token remember me
   - Redirect ke homepage

4. **Password Hashing**
   - Menggunakan bcrypt (Laravel default)
   - Otomatis di-hash melalui model casting
   - Validasi password minimal 8 karakter
   - Password confirmation field

5. **Session Management**
   - Session storage di database (sessions table)
   - Automatic session cleanup
   - User-agent tracking untuk keamanan
   - Last activity tracking

---

## 📁 Struktur File

```
app/
├── Http/
│   ├── Controllers/
│   │   └── AuthController.php          # Auth logic
│   └── Middleware/
│       ├── EnsureUserIsAuthenticated.php
│       └── RedirectIfAuthenticated.php
└── Models/
    └── User.php                         # User model dengan auth traits

resources/views/
├── auth/
│   ├── login.blade.php                 # Login form
│   └── register.blade.php              # Registration form
└── layouts/
    └── app.blade.php                   # Base layout dengan navigation

routes/
└── web.php                              # Auth routes definition

config/
└── auth.php                             # Auth configuration

database/migrations/
└── 0001_01_01_000000_create_users_table.php
```

---

## 🚀 Panduan Penggunaan

### 1. Registrasi User Baru

**URL:** `GET /register`

Tampilkan form registrasi dengan field:
- Nama lengkap
- Email
- Kelas (dropdown)
- Password
- Konfirmasi Password

**Validasi:**
```
- name: required, string, max 255
- email: required, email, unique:users
- password: required, min 8, confirmed
- kelas: required, in (SD4,SD5,SD6,SMP7,SMP8,SMP9)
```

**Action:** `POST /register`

```php
// Contoh request
POST /register
Content-Type: application/x-www-form-urlencoded

name=Budi Santoso&
email=budi@example.com&
password=SecurePass123&
password_confirmation=SecurePass123&
kelas=SD5
```

**Response:** Redirect ke `/dashboard` dengan success message

### 2. Login User

**URL:** `GET /login`

Tampilkan form login dengan field:
- Email
- Password
- Checkbox "Remember Me"

**Action:** `POST /login`

```php
// Contoh request
POST /login
Content-Type: application/x-www-form-urlencoded

email=budi@example.com&
password=SecurePass123&
remember=on
```

**Response:** 
- Success: Redirect ke `/dashboard`
- Failed: Redirect kembali ke login dengan error message

### 3. Logout User

**URL:** `POST /logout` (Protected)

Harus authenticated. Biasanya di-trigger dari button di navigation.

```php
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>
```

---

## 🔧 Implementasi Detail

### AuthController

#### Methods:

**1. showRegister()**
- Menampilkan form registrasi
- Tidak memerlukan authentication

**2. store(Request $request)**
- Handle form registrasi
- Validasi input
- Hash password
- Create user baru
- Auto-login user
- Redirect ke dashboard

```php
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'kelas' => 'required|in:SD4,SD5,SD6,SMP7,SMP8,SMP9',
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'kelas' => $validated['kelas'],
        'role' => 'student',
    ]);

    Auth::login($user);

    return redirect()->route('dashboard')->with('success', '...');
}
```

**3. showLogin()**
- Menampilkan form login
- Tidak memerlukan authentication

**4. login(Request $request)**
- Validasi email & password
- Check remember checkbox
- Regenerate session
- Redirect ke dashboard atau error ke login

```php
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|string|email',
        'password' => 'required|string',
    ]);

    $remember = $request->filled('remember');

    if (Auth::attempt($credentials, $remember)) {
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    throw ValidationException::withMessages([
        'email' => 'Email atau password salah.',
    ]);
}
```

**5. logout(Request $request)**
- Logout user
- Invalidate session
- Regenerate CSRF token

```php
public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home')
        ->with('success', 'Logout berhasil');
}
```

### User Model

```php
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'kelas',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',  // Otomatis hash/verify
        ];
    }
}
```

**Password Casting:**
- `'password' => 'hashed'` otomatis:
  - Hash password saat di-set
  - Verify password saat di-check
  - Tidak perlu `Hash::make()` lagi

---

## 🗄️ Database Schema

### Users Table

```sql
CREATE TABLE users (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') DEFAULT 'student',
    kelas ENUM('SD4','SD5','SD6','SMP7','SMP8','SMP9') NOT NULL,
    xp INT DEFAULT 0,
    level INT DEFAULT 1,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Sessions Table

```sql
CREATE TABLE sessions (
    id VARCHAR(255) PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    payload LONGTEXT NOT NULL,
    last_activity INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

---

## 🛡️ Middleware

### 1. EnsureUserIsAuthenticated

**Lokasi:** `app/Http/Middleware/EnsureUserIsAuthenticated.php`

**Fungsi:** Memastikan user sudah login

```php
public function handle(Request $request, Closure $next)
{
    if (!Auth::check()) {
        return redirect()->route('login')
            ->with('error', 'Anda harus login terlebih dahulu');
    }

    return $next($request);
}
```

**Penggunaan:**
```php
Route::middleware('EnsureUserIsAuthenticated')->group(function () {
    // Protected routes
});
```

### 2. RedirectIfAuthenticated

**Lokasi:** `app/Http/Middleware/RedirectIfAuthenticated.php`

**Fungsi:** Redirect ke dashboard jika sudah login (untuk login/register page)

```php
public function handle(Request $request, Closure $next)
{
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return $next($request);
}
```

**Penggunaan:**
```php
Route::middleware('guest')->group(function () {
    // Login & register routes
});
```

### Built-in Middleware

Laravel menyediakan middleware built-in:
- `auth` → Ensure user is authenticated
- `guest` → Ensure user is not authenticated

---

## 🛣️ Routes

### Public Routes
```php
GET  /                          # Homepage (tidak auth)
```

### Guest Routes (Hanya untuk yang tidak login)
```php
GET  /register                  # Show register form
POST /register                  # Process registration
GET  /login                     # Show login form
POST /login                     # Process login
```

### Protected Routes (Hanya untuk yang login)
```php
POST /logout                    # Process logout
GET  /dashboard                 # Dashboard
GET  /lessons                   # Lessons list
GET  /lessons/{lesson}          # Lesson detail
GET  /quizzes                   # Quizzes list
GET  /quizzes/{quiz}            # Quiz detail
POST /quizzes/{quiz}/submit     # Submit quiz
GET  /scores                    # User scores
GET  /leaderboard               # Leaderboard
```

### Admin Routes (Auth + Admin role)
```php
/admin/lessons       # CRUD lessons
/admin/quizzes       # CRUD quizzes
```

---

## 🧪 Testing

### Manual Testing

**1. Registrasi User Baru**
```
1. Buka /register
2. Isi form:
   - Name: Test Student
   - Email: test@example.com
   - Kelas: SD5
   - Password: TestPass123
   - Confirm: TestPass123
3. Klik "Daftar Sekarang"
4. Seharusnya redirect ke /dashboard
```

**2. Login Existing User**
```
1. Buka /login
2. Isi form:
   - Email: test@example.com
   - Password: TestPass123
   - Centang "Remember Me"
3. Klik "Login"
4. Seharusnya redirect ke /dashboard
```

**3. Logout**
```
1. Di dashboard, klik dropdown user
2. Klik "Logout"
3. Seharusnya redirect ke homepage
4. Cek bahwa session sudah invalid
```

### Browser Developer Tools

**Check Session Cookie:**
1. F12 → Application → Cookies
2. Cari `LARAVEL_SESSION`
3. Lihat expiry time saat "Remember Me" diaktifkan

**Check Password Hash:**
```php
php artisan tinker
>>> \Illuminate\Support\Facades\Hash::check('password', $user->password)
=> true
```

---

## 🔒 Security Features

✅ **CSRF Protection**
- @csrf token di setiap form
- Otomatis di-verify oleh middleware

✅ **Password Hashing**
- Bcrypt dengan work factor 12
- Otomatis melalui model casting

✅ **Session Management**
- Session stored di database
- HTTPS recommended untuk production
- Session regeneration saat login
- Token regeneration saat logout

✅ **SQL Injection Prevention**
- Eloquent ORM dengan parameter binding
- Validation rules

✅ **Remember Me Security**
- Token disimpan di database
- Token di-invalidate saat logout

---

## 📝 Catatan Penting

1. **Migration:**
   ```bash
   php artisan migrate
   ```

2. **Session Configuration:**
   - Edit `.env`: `SESSION_DRIVER=database`
   - Run: `php artisan migrate`

3. **Password Reset** (opsional):
   - Implement middleware untuk handle forgot password
   - Gunakan Laravel's built-in `ResetPassword` feature

4. **Rate Limiting** (opsional):
   - Tambah rate limiting ke login/register routes
   - Prevent brute force attacks

5. **Email Verification** (opsional):
   - Implementasi email verification untuk registered users

---

## 🎓 Next Steps

1. ✅ Implementasi autentikasi dasar
2. ⏳ Implementasi forgot password
3. ⏳ Implementasi email verification
4. ⏳ Implementasi OAuth (Google, Facebook)
5. ⏳ Implementasi two-factor authentication

---

**Status:** ✅ Selesai dan siap digunakan
**Last Updated:** 2025-01-01
**Version:** 1.0.0
