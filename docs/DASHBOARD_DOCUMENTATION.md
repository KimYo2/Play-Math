# Dashboard PlayMath - Dokumentasi Lengkap

## 📊 Deskripsi Dashboard

Dashboard PlayMath adalah halaman utama setelah user login yang menampilkan statistik pembelajaran komprehensif dengan visualisasi data menggunakan Chart.js.

## 🎯 Fitur Utama

### 1. **Stats Cards (4 Kartu Statistik)**
Menampilkan ringkasan performa user:

#### Total Score 🏆
- Menampilkan total poin dari semua quiz yang diselesaikan
- Kalkulasi: `SUM(quiz_attempts.score)` WHERE `user_id = current_user`
- Warna: Blue (#3B82F6)

#### Quiz Diselesaikan ✏️
- Menampilkan jumlah unik quiz yang sudah dikerjakan
- Kalkulasi: `COUNT(DISTINCT quiz_id)` WHERE `completed_at != NULL`
- Warna: Purple (#A855F7)

#### Level Saat Ini ⭐
- Menampilkan level user saat ini
- Dari kolom `users.level`
- Menampilkan total XP: `users.xp`
- Warna: Green (#22C55E)

#### Pelajaran Selesai 📚
- Menampilkan progress pelajaran (completed/total)
- Progress bar menunjukkan persentase
- Warna: Orange (#F97316)

### 2. **Charts (Grafik Statistik)**

#### 📊 Skor Bulanan (Line Chart)
- **Tipe**: Line Chart dengan gradient fill
- **Data**: 6 bulan terakhir
- **Menampilkan**: Total score per bulan
- **Kalkulasi**:
  ```sql
  SELECT SUM(score) as total_score 
  FROM quiz_attempts 
  WHERE YEAR(created_at) = {year} 
  AND MONTH(created_at) = {month} 
  AND user_id = {user_id}
  ```
- **Styling**:
  - Border color: Blue (#3B82F6)
  - Background: Semi-transparent blue
  - Points dengan hover effect

#### 📈 Aktivitas Bulanan (Bar Chart)
- **Tipe**: Bar Chart
- **Data**: 6 bulan terakhir
- **Menampilkan**: Jumlah quiz attempts per bulan
- **Kalkulasi**:
  ```sql
  SELECT COUNT(*) as attempt_count 
  FROM quiz_attempts 
  WHERE YEAR(created_at) = {year} 
  AND MONTH(created_at) = {month} 
  AND user_id = {user_id}
  ```
- **Styling**:
  - Bar color: Purple (#A855F7)
  - Rounded corners
  - Interactive hover

### 3. **Progress Breakdown (3 Kolom)**

#### Selesai ✅
- Background: Green gradient
- Menampilkan: Jumlah pelajaran yang sudah diselesaikan
- Progress bar menunjukkan persentase dari total

#### Terbuka 🔓
- Background: Blue gradient
- Menampilkan: Jumlah pelajaran yang sudah dibuka
- Progress bar menunjukkan persentase dari total

#### Terkunci 🔒
- Background: Gray gradient
- Menampilkan: Jumlah pelajaran yang masih terkunci
- Progress bar menunjukkan persentase dari total

### 4. **Aktivitas Terbaru (Recent Attempts Table)**
- Menampilkan 5 quiz attempt terbaru
- Kolom:
  - **Pelajaran**: Nama lesson
  - **Quiz**: Nama quiz
  - **Skor**: Score/max_score dalam badge
  - **Waktu**: Kapan quiz diselesaikan (relative time)
- Data diambil dari join table:
  ```sql
  SELECT 
    quizzes.title as quiz_title,
    lessons.title as lesson_title,
    quiz_attempts.score,
    quiz_attempts.max_score,
    quiz_attempts.completed_at
  FROM quiz_attempts
  JOIN quizzes ON quiz_attempts.quiz_id = quizzes.id
  JOIN lessons ON quizzes.lesson_id = lessons.id
  WHERE quiz_attempts.user_id = {user_id}
  ORDER BY quiz_attempts.completed_at DESC
  LIMIT 5
  ```

## 🔧 Struktur Controller

### DashboardController

**File**: `app/Http/Controllers/DashboardController.php`

#### Methods

##### `index(Request $request)`
- **Purpose**: Menampilkan dashboard lengkap
- **Returns**: View dashboard dengan array stats
- **Stats Array**:
  - `xp`: Total XP user
  - `level`: Level user
  - `kelas`: Kelas user
  - `total_score`: Total score
  - `quizzes_completed`: Jumlah quiz selesai
  - `lessons_progress`: Array progress data
  - `monthly_stats`: Array statistik bulanan
  - `recent_attempts`: Collection quiz attempts

##### `getTotalScore($userId)`
- **Purpose**: Kalkulasi total score
- **Returns**: Integer (total score)
- **Query**: Sum score dari quiz_attempts

##### `getQuizzesCompleted($userId)`
- **Purpose**: Hitung quiz unik yang diselesaikan
- **Returns**: Integer (jumlah quiz)
- **Query**: Count distinct quiz_id dengan completed_at != null

##### `getLessonsProgress($userId)`
- **Purpose**: Kalkulasi progress pelajaran
- **Returns**: Array dengan keys:
  - `total`: Total lessons
  - `completed`: Lessons completed
  - `unlocked`: Lessons unlocked
  - `locked`: Lessons locked
  - `percentage`: Percentage completed

##### `getMonthlyStats($userId)`
- **Purpose**: Ambil statistik 6 bulan terakhir
- **Returns**: Array dengan keys:
  - `months`: Array nama bulan
  - `scores`: Array total scores per bulan
  - `attempts`: Array attempt counts per bulan

##### `getRecentAttempts($userId)`
- **Purpose**: Ambil 5 quiz attempts terbaru
- **Returns**: Collection dengan quiz info

## 📋 Database Queries

### Query Diagram

```
users
├── quiz_attempts
│   ├── quizzes
│   │   └── lessons
│   └── lessons
├── user_progress
│   └── lessons
└── user_badges
    └── badges
```

### Query Detail

**1. Total Score**
```sql
SELECT SUM(score) FROM quiz_attempts 
WHERE user_id = ?
```

**2. Quizzes Completed**
```sql
SELECT COUNT(DISTINCT quiz_id) 
FROM quiz_attempts 
WHERE user_id = ? AND completed_at IS NOT NULL
```

**3. Lessons Progress**
```sql
-- Total lessons
SELECT COUNT(*) FROM lessons

-- Completed lessons
SELECT COUNT(*) FROM user_progress 
WHERE user_id = ? AND status = 'completed'

-- Unlocked lessons
SELECT COUNT(*) FROM user_progress 
WHERE user_id = ? AND status = 'unlocked'

-- Locked lessons
SELECT COUNT(*) FROM user_progress 
WHERE user_id = ? AND status = 'locked'
```

**4. Monthly Stats (6 months)**
```sql
SELECT 
  SUM(score) as total_score,
  COUNT(*) as attempt_count
FROM quiz_attempts 
WHERE user_id = ? 
AND YEAR(created_at) = ? 
AND MONTH(created_at) = ?
```

**5. Recent Attempts**
```sql
SELECT 
  quizzes.title as quiz_title,
  lessons.title as lesson_title,
  quiz_attempts.score,
  quiz_attempts.max_score,
  quiz_attempts.completed_at
FROM quiz_attempts
JOIN quizzes ON quiz_attempts.quiz_id = quizzes.id
JOIN lessons ON quizzes.lesson_id = lessons.id
WHERE quiz_attempts.user_id = ?
ORDER BY quiz_attempts.completed_at DESC
LIMIT 5
```

## 🎨 Styling & UI

### Color Scheme
- **Primary Blue**: #3B82F6 (Score, Line chart)
- **Purple**: #A855F7 (Quiz completed, Bar chart)
- **Green**: #22C55E (Level)
- **Orange**: #F97316 (Lessons)
- **Gray**: #6B7280 (Locked items)

### Components

#### Cards
- Rounded corners: `rounded-xl`
- Shadow: `shadow-lg`
- Border left: `border-l-4` dengan color sesuai
- Hover effect: `hover:shadow-xl transition`

#### Progress Bars
- Background: Light gray
- Fill: Color sesuai kategori
- Rounded: Full
- Height: 2-3px untuk progress cards, besar untuk sections
- Animated: `transition-all duration-500`

#### Charts
- Canvas height: 80px (responsive)
- Grid color: `rgba(0, 0, 0, 0.05)` (subtle)
- Points: Visible dengan border putih
- Animations: Smooth transitions

#### Table
- Header border: Gray 200
- Row hover: `hover:bg-gray-50 transition`
- Score badge: Blue background dengan text blue

### Responsive Design
- **Mobile**: 1 column (grid-cols-1)
- **Tablet**: 2 columns (md:grid-cols-2)
- **Desktop**: 4 columns (lg:grid-cols-4)
- **Charts**: 1 column mobile/tablet, 2 columns desktop

## 🔌 Dependencies

### Frontend
- **Chart.js**: CDN version dari `cdn.jsdelivr.net`
- **Tailwind CSS**: Untuk styling
- **Blade Templating**: Laravel

### Backend
- **Laravel Framework**: 11.x
- **Carbon**: Untuk date manipulation
- **Illuminate\Support\Facades\DB**: Query builder
- **Illuminate\Support\Facades\Auth**: Authentication

## 📱 Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## ⚡ Performance

### Optimizations
1. **Database Queries**: 6 queries total
   - 1 untuk total score
   - 1 untuk quizzes completed
   - 4 untuk lessons progress (dapat dioptimasi menjadi 2)
   - 1 untuk recent attempts (sudah optimal dengan join)
   - 6 queries untuk monthly stats (dapat dioptimasi)

2. **Caching** (Recommended):
   - Cache monthly stats untuk 1 jam
   - Cache lessons progress untuk 30 menit

3. **Database Indexes**:
   - `quiz_attempts.user_id` (ada)
   - `quiz_attempts.created_at` (recommended)
   - `user_progress.user_id` (recommended)
   - `user_progress.status` (recommended)

### Sample Response Time
- Page load: ~200-300ms
- Dashboard render: ~100ms
- Charts render: ~500ms
- Total: ~800-900ms

## 🔐 Security

### Authorization
- Route harus protected dengan `auth` middleware
- User hanya bisa lihat dashboard mereka sendiri (`Auth::user()->id`)

### Data Privacy
- Queries filter berdasarkan `user_id`
- Recent attempts hanya menampilkan user's attempts
- No data leakage antar users

## 📝 Testing

### Sample Data Seeding
```php
// Create test user
User::factory()->create([
    'email' => 'test@example.com',
    'name' => 'Test User',
]);

// Create quiz attempts
for ($i = 1; $i <= 10; $i++) {
    QuizAttempt::create([
        'user_id' => $user->id,
        'quiz_id' => rand(1, 5),
        'score' => rand(50, 100),
        'max_score' => 100,
        'completed_at' => now()->subDays(rand(0, 180)),
    ]);
}

// Create user progress
for ($i = 1; $i <= 5; $i++) {
    UserProgress::create([
        'user_id' => $user->id,
        'lesson_id' => $i,
        'status' => $i <= 2 ? 'completed' : ($i <= 4 ? 'unlocked' : 'locked'),
        'xp_earned' => rand(0, 100),
    ]);
}
```

## 🚀 Deployment

### Environment Variables
Tidak ada env variables khusus untuk dashboard.

### Migration
Sudah ada, gunakan:
```bash
php artisan migrate
php artisan db:seed --class=UserSeeder
```

### Testing Route
```bash
# Login dahulu
php artisan tinker
> Auth::loginUsingId(1);

# Akses di browser
# http://localhost:8000/dashboard
```

## 📚 Related Routes

```php
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/', [DashboardController::class, 'homepage'])->name('welcome');
});
```

## 🔄 Future Enhancements

1. **Real-time Updates**: WebSocket untuk update instant
2. **Advanced Analytics**: Leaderboard, badges, streaks
3. **Export Data**: Download reports as PDF/Excel
4. **Customization**: User dapat pilih chart type
5. **Notifications**: Real-time learning achievements
6. **Predictions**: AI-powered learning recommendations
7. **Comparisons**: Compare dengan classmates (if allowed)
8. **Mobile App**: Native mobile dashboard

## 🐛 Troubleshooting

### Chart tidak muncul
- Check Chart.js CDN available
- Check canvas element dengan correct ID
- Check data format (array)

### Data tidak update
- Check user ID correct
- Check database queries
- Clear cache: `php artisan cache:clear`

### Performance lambat
- Check database indexes
- Implement caching
- Optimize queries
- Check network speed

---

**Last Updated**: 2024
**Version**: 1.0.0
