# Quick Start Guide - Sistem Autentikasi Play Math

Panduan cepat untuk setup dan testing sistem autentikasi.

## 🚀 Setup Awal

### 1. Database Migration

```bash
# Run migrations untuk membuat tables
php artisan migrate

# (Opsional) Run seeder untuk sample data
php artisan db:seed --class=UserSeeder
```

### 2. Konfigurasi Session

Pastikan di `.env`:
```env
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
```

### 3. Clear Cache (opsional tapi recommended)

```bash
php artisan config:cache
php artisan view:cache
```

---

## 📝 File-File yang Dibuat

### Controllers
- ✅ `app/Http/Controllers/AuthController.php` - Main authentication logic

### Middleware
- ✅ `app/Http/Middleware/EnsureUserIsAuthenticated.php` - Check auth
- ✅ `app/Http/Middleware/RedirectIfAuthenticated.php` - Redirect if auth

### Views
- ✅ `resources/views/auth/register.blade.php` - Registration form
- ✅ `resources/views/auth/login.blade.php` - Login form
- ✅ `resources/views/dashboard.blade.php` - Dashboard
- ✅ `resources/views/layouts/app.blade.php` - Base layout

### Database
- ✅ `database/migrations/0001_01_01_000000_create_users_table.php` - Users table
- ✅ `database/seeders/UserSeeder.php` - Sample data

### Routes
- ✅ `routes/web.php` - Updated with auth routes

### Documentation
- ✅ `AUTHENTICATION_GUIDE.md` - Lengkap documentation

---

## 🧪 Testing Authentication

### Test Credentials (dari seeder)

```
Admin:
Email: admin@example.com
Password: admin123

Student:
Email: student@example.com
Password: password123
```

### Test Flow

**1. Register New User**
- Buka http://localhost:8000/register
- Isi form dengan data baru
- Submit → Should auto-login dan redirect ke dashboard

**2. Login Existing User**
- Logout atau buka incognito window
- Buka http://localhost:8000/login
- Isi dengan credentials di atas
- Check "Remember Me" checkbox (opsional)
- Submit → Should redirect ke dashboard

**3. Verify Session**
- Di dashboard, refresh page
- Should tetap di dashboard (session valid)
- Check browser cookies → LARAVEL_SESSION

**4. Logout**
- Di dashboard, klik dropdown user
- Klik Logout
- Should redirect ke homepage
- Try refresh dashboard → Should redirect ke login

**5. Remember Me Test**
- Login dengan remember me checked
- Close browser completely
- Buka http://localhost:8000/dashboard
- Should tetap logged in (persistent session)

---

## 🔧 Middleware Registrasi

Untuk use middleware, tambahkan ke `bootstrap/app.php` atau di routes:

### Jika menggunakan Routes (current approach)

Routes sudah use:
- `middleware('auth')` - Protected routes
- `middleware('guest')` - Login/Register routes

### Jika ingin create custom middleware aliases:

Edit `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'auth' => \App\Http\Middleware\EnsureUserIsAuthenticated::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
    ]);
})
```

---

## 🔐 Security Checklist

✅ Password hashing dengan bcrypt
✅ CSRF protection
✅ Session validation
✅ SQL injection prevention
✅ Session regeneration on login/logout
✅ Remember me dengan secure token
✅ Password confirmation validation

---

## 📱 UI/UX Features

✅ Responsive design (Tailwind CSS)
✅ Form validation dengan error messages
✅ Success/Error alerts
✅ Navigation bar with user dropdown
✅ Beautiful gradient backgrounds
✅ Interactive dashboard dengan stats
✅ Remember me checkbox
✅ Forgot password link (untuk future implementation)

---

## 🐛 Troubleshooting

### "Session table not found"
```bash
php artisan migrate
```

### "CSRF token mismatch"
- Pastikan form punya `@csrf`
- Clear browser cookies
- Check `.env` APP_KEY

### "Password always wrong"
- Check password hashing di User model
- Verify bcrypt working: `Hash::check('pass', $hash)`

### "Can't redirect to dashboard"
- Check routes ada route('dashboard')
- Verify user successfully created
- Check auth guard di config/auth.php

---

## 🚀 Next Steps (Optional)

1. **Email Verification**
   - Implement `MustVerifyEmail` interface di User model
   - Create email verification routes

2. **Password Reset**
   - Create ForgotPasswordController
   - Create ResetPasswordController
   - Setup email notifications

3. **Remember Me Enhancement**
   - Add "Remember Me" persistence checking
   - Token cleanup schedule

4. **Rate Limiting**
   - Add throttle middleware to login/register
   - Prevent brute force attacks

5. **OAuth Integration**
   - Google OAuth
   - Facebook OAuth
   - GitHub OAuth

6. **Two-Factor Authentication**
   - TOTP support
   - SMS verification
   - Email verification

---

## 📚 Dokumentasi Lengkap

Lihat `AUTHENTICATION_GUIDE.md` untuk dokumentasi detail tentang:
- Fitur-fitur lengkap
- Database schema
- API endpoints
- Code examples
- Security features

---

**Created:** 2025-01-01
**Status:** Production Ready ✅
