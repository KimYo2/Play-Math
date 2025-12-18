# QUICK REFERENCE - PLAY MATH AUTHENTICATION

## 🚀 Quick Start

```bash
# 1. Run migrations
php artisan migrate

# 2. Seed sample data
php artisan db:seed --class=UserSeeder

# 3. Start server
php artisan serve

# 4. Open browser
# http://localhost:8000
```

---

## 📍 Key URLs

```
Homepage:     http://localhost:8000/
Register:     http://localhost:8000/register
Login:        http://localhost:8000/login
Dashboard:    http://localhost:8000/dashboard (auth required)
Logout:       Form POST to /logout
```

---

## 🔐 Test Credentials

```
ADMIN:
Email: admin@example.com
Pass: admin123

STUDENT:
Email: student@example.com
Pass: password123
```

---

## 📁 File Structure

```
app/Http/Controllers/
├── AuthController.php ............. Auth logic

app/Http/Middleware/
├── EnsureUserIsAuthenticated.php .. Auth check
├── RedirectIfAuthenticated.php .... Redirect if auth

resources/views/
├── auth/
│   ├── register.blade.php ......... Register form
│   ├── login.blade.php ............ Login form
├── layouts/
│   └── app.blade.php .............. Base layout
├── dashboard.blade.php ............ Dashboard

database/
├── migrations/
│   └── 0001_01_01_000000_create_users_table.php
└── seeders/
    └── UserSeeder.php

routes/
└── web.php ........................ Route definitions

config/
├── auth.php ....................... Auth config
└── middleware-setup.php ........... Middleware helper

Documentation/
├── AUTHENTICATION_GUIDE.md ........ Complete guide
├── SETUP_INSTRUCTIONS.md ......... Setup & test
└── AUTHENTICATION_SUMMARY.md ..... Summary
```

---

## 🔌 AuthController Methods

| Method | URL | Type | Purpose |
|--------|-----|------|---------|
| showRegister() | /register | GET | Show form |
| store() | /register | POST | Process registration |
| showLogin() | /login | GET | Show form |
| login() | /login | POST | Process login |
| logout() | /logout | POST | Process logout |
| user() | - | - | Get auth user |

---

## ✅ Validation Rules

### Register
```php
name       => required|string|max:255
email      => required|email|unique:users
password   => required|min:8|confirmed
kelas      => required|in:SD4,SD5,SD6,SMP7,SMP8,SMP9
```

### Login
```php
email      => required|email
password   => required|string
remember   => optional|checkbox
```

---

## 🛡️ Middleware

### Built-in
```php
'auth'   → Check if authenticated
'guest'  → Check if NOT authenticated
```

### Custom
```php
EnsureUserIsAuthenticated   → Require auth
RedirectIfAuthenticated     → Redirect if auth
```

### Usage
```php
Route::middleware('auth')->group(function () {
    // Protected routes
});

Route::middleware('guest')->group(function () {
    // Guest-only routes
});
```

---

## 🔐 Authentication Check

### In Controller
```php
use Illuminate\Support\Facades\Auth;

if (Auth::check()) {
    $user = Auth::user();  // Get auth user
}

Auth::login($user);        // Login user
Auth::logout();            // Logout user
Auth::id();                // Get user ID
```

### In Blade Template
```blade
@auth
    <p>User: {{ Auth::user()->name }}</p>
@else
    <p>Not logged in</p>
@endauth

@guest
    <p>You're a guest</p>
@endguest
```

---

## 📝 Form Templates

### Register Form
```blade
<form method="POST" action="{{ route('register.store') }}">
    @csrf
    
    <input type="text" name="name" required>
    <input type="email" name="email" required>
    <select name="kelas" required>
        <option value="SD4">SD4</option>
        ...
    </select>
    <input type="password" name="password" required>
    <input type="password" name="password_confirmation" required>
    
    <button type="submit">Register</button>
</form>
```

### Login Form
```blade
<form method="POST" action="{{ route('login') }}">
    @csrf
    
    <input type="email" name="email" required>
    <input type="password" name="password" required>
    <input type="checkbox" name="remember"> Remember Me
    
    <button type="submit">Login</button>
</form>
```

### Logout Form
```blade
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>
```

---

## 🔑 Password Hashing

### Hash Password
```php
use Illuminate\Support\Facades\Hash;

$hashed = Hash::make('password');  // Generate hash
```

### Check Password
```php
Hash::check('password', $hashed);  // Returns true/false
```

### User Model (Auto)
```php
protected function casts(): array
{
    return [
        'password' => 'hashed',  // Auto hash/verify
    ];
}
```

---

## 🔄 Session Management

### Configuration (.env)
```env
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_COOKIE=LARAVEL_SESSION
```

### Session Methods
```php
// Store
session(['key' => 'value']);
$request->session()->put('key', 'value');

// Retrieve
session('key');
$request->session()->get('key');

// Flash
$request->session()->flash('status', 'Task was successful!');

// Regenerate (on login)
$request->session()->regenerate();

// Invalidate (on logout)
$request->session()->invalidate();
```

---

## 📊 User Model

```php
// Attributes
$user->id
$user->name
$user->email
$user->password     // Hidden
$user->kelas
$user->role
$user->xp
$user->level
$user->remember_token  // Hidden
$user->created_at
$user->updated_at

// Methods
Auth::user()
Auth::check()
Auth::logout()
```

---

## 🚫 Error Handling

### In Controller
```php
throw ValidationException::withMessages([
    'email' => 'Email atau password salah.',
]);
```

### In Blade
```blade
@if ($errors->any())
    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach
@endif

@error('email')
    <p>{{ $message }}</p>
@enderror
```

---

## 🔗 Helpful Routes

```php
// Named routes
route('home')              // /
route('register')          // /register
route('register.store')    // /register (POST)
route('login')             // /login
route('login.post')        // /login (POST)
route('logout')            // /logout (POST)
route('dashboard')         // /dashboard
route('lessons.index')     // /lessons
route('quizzes.index')     // /quizzes
route('scores.index')      // /scores
route('leaderboard')       // /leaderboard
```

---

## 🧪 Testing Tips

1. **Test Registration**
   - Fill form, submit
   - Check redirect to dashboard
   - Check user created in database

2. **Test Login**
   - Use test credentials
   - Check session created
   - Check remember token (if checked)

3. **Test Remember Me**
   - Login with checkbox checked
   - Close browser
   - Reopen, should still logged in

4. **Test Logout**
   - Click logout
   - Session should be gone
   - Try access /dashboard → redirect to login

5. **Test Validation**
   - Submit empty form
   - Use invalid email
   - Use short password
   - Check error messages

---

## 🐛 Common Issues

| Issue | Solution |
|-------|----------|
| "Session table not found" | Run `php artisan migrate` |
| "CSRF token mismatch" | Add `@csrf` to form |
| "User not logging in" | Check password hash |
| "Session not persisting" | Check `SESSION_DRIVER=database` |
| "Redirect loops" | Check middleware group |
| "Can't access dashboard" | Verify `auth` middleware |

---

## 📚 Documentation Files

```
AUTHENTICATION_GUIDE.md      → Complete documentation
SETUP_INSTRUCTIONS.md        → Setup & testing guide
AUTHENTICATION_SUMMARY.md    → Implementation summary
IMPLEMENTATION_CHECKLIST.md  → Full checklist
QUICK_REFERENCE.md           → This file
```

---

## 🎓 Learning Resources

```
Laravel Docs:
- Authentication: laravel.com/docs/authentication
- Sessions: laravel.com/docs/session
- Middleware: laravel.com/docs/middleware
- Eloquent: laravel.com/docs/eloquent

This Project:
- See AUTHENTICATION_GUIDE.md for details
- See code comments for explanations
- Check example implementations
```

---

## ⚡ Performance Tips

1. Use `auth` guard caching
2. Cache user permissions if used
3. Use database sessions for scalability
4. Monitor session table size
5. Clean old sessions regularly

---

## 🔐 Security Reminders

✅ Always validate input
✅ Always hash passwords
✅ Always regenerate sessions
✅ Always use CSRF protection
✅ Always hide sensitive attributes
✅ Always use HTTPS in production
✅ Always keep passwords secure

---

**Quick Reference Card**
Created: 2025-01-01
Version: 1.0.0
Status: Ready ✅

For full documentation, see AUTHENTICATION_GUIDE.md
