# Quiz Logic dengan Timer - Dokumentasi Lengkap

## Ringkasan Fitur

Implementasi sistem quiz interaktif dengan fitur:
- ✅ Timer countdown 15 menit per quiz
- ✅ Auto-submit jika waktu habis
- ✅ Real-time scoring dengan perhitungan poin otomatis
- ✅ Auto-save jawaban ke database setiap kali user memilih opsi
- ✅ Submit button disabled setelah waktu habis
- ✅ Progress tracking (soal terjawab vs total)
- ✅ Visual feedback untuk jawaban
- ✅ Hasil akhir dengan XP rewards untuk yang lulus
- ✅ LocalStorage untuk backup jawaban sementara

---

## Arsitektur Sistem

### 1. Database Schema

#### Table: `quiz_answers`
```sql
CREATE TABLE quiz_answers (
    id BIGINT PRIMARY KEY,
    user_id BIGINT FOREIGN KEY,
    quiz_id BIGINT FOREIGN KEY,
    question_id BIGINT FOREIGN KEY,
    user_answer VARCHAR(255),
    is_correct BOOLEAN,
    points_earned INTEGER,
    time_spent_seconds INTEGER,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
)
```

**Penjelasan:**
- `user_answer`: Menyimpan pilihan user (A/B/C/D)
- `is_correct`: Boolean untuk menandai jawaban benar/salah
- `points_earned`: Nilai poin yang didapat (0 jika salah, nilai soal jika benar)
- `time_spent_seconds`: Waktu yang dihabiskan pada soal ini

#### Relasi Database
```
users (1) → (M) quiz_answers
quiz (1) → (M) quiz_answers  
quiz_questions (1) → (M) quiz_answers
quiz (1) → (M) quiz_attempts
```

---

### 2. Controller Logic

#### QuizController.php

**Method: `show(Quiz $quiz)`**
```php
// Logika:
1. Cek quiz attempt user yang belum completed
2. Jika belum ada, create new attempt
3. Load semua questions dengan user answers
4. Hitung answered_count dan current_score
5. Hitung time_remaining dari created_at attempt
6. Return view dengan semua data
```

**Method: `storeAnswer(Request $request)`**
```php
// Logika:
1. Validate: quiz_id, question_id, answer, time_spent
2. Get question dan check correct_option
3. Calculate points_earned berdasarkan is_correct
4. Create/Update record di quiz_answers
5. Return JSON:
   - is_correct (boolean)
   - points_earned (integer)
   - total_score (dari sum query)
   - message (feedback)
```

**Method: `submit(Request $request)`**
```php
// Logika:
1. Get current attempt
2. Query all user answers untuk quiz ini
3. Calculate:
   - total_score = SUM(points_earned)
   - correct_count = COUNT(is_correct = true)
   - wrong_count = COUNT(is_correct = false)
   - duration_seconds = NOW - created_at
4. Update attempt dengan completed_at = now()
5. Calculate percentage = total_score / max_score * 100
6. Check passing_score (default 70)
7. Jika lulus: increment user XP, check level up
8. Return JSON dengan result details
```

**Method: `checkExpired(Request $request)`**
```php
// Logika:
1. Get current attempt
2. Calculate elapsed time
3. Jika >= 15 menit: return expired: true
4. Else: return time_remaining
```

---

### 3. Frontend Logic (Alpine.js)

#### Timer Countdown
```javascript
startTimer() {
    this.timerInterval = setInterval(() => {
        if (this.timeRemaining > 0) {
            this.timeRemaining--;
            // Update timer warning
            if (this.timeRemaining === 0) {
                this.autoSubmitQuiz(); // Auto-submit
            }
        }
    }, 1000);
}
```

#### Answer Selection & Auto-Save
```javascript
selectAnswer(questionId, option, score) {
    // 1. Update userAnswers object
    this.userAnswers[questionId] = option;
    
    // 2. Save ke localStorage
    localStorage.setItem(`quiz_${quizId}_answers`, JSON.stringify(this.userAnswers));
    
    // 3. Update answered count
    this.updateAnsweredCount();
    
    // 4. Auto-save ke server via fetch
    this.saveAnswerToServer(questionId, option, score);
}
```

#### Auto-Submit saat Waktu Habis
```javascript
// Setiap detik, cek timeRemaining
if (this.timeRemaining === 0) {
    clearInterval(this.timerInterval);
    this.autoSubmitQuiz(); // Call submit endpoint
}
```

#### Real-time Score Update
```javascript
// Setiap kali answer disave
saveAnswerToServer() {
    fetch('/quizzes/answer/store', {
        method: 'POST',
        body: JSON.stringify({quiz_id, question_id, answer, time_spent})
    })
    .then(data => {
        this.currentScore = data.total_score; // Update real-time
    })
}
```

---

## Routes

```php
// Authenticated users only
Route::middleware('auth')->group(function () {
    // Quiz listing
    Route::get('/quizzes', [QuizController::class, 'index'])
        ->name('quizzes.index');
    
    // Show quiz page
    Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])
        ->name('quizzes.show');
    
    // Auto-save answer
    Route::post('/quizzes/answer/store', [QuizController::class, 'storeAnswer'])
        ->name('quizzes.answer.store');
    
    // Submit quiz
    Route::post('/quizzes/{quiz}/submit', [QuizController::class, 'submit'])
        ->name('quizzes.submit');
    
    // Check if timer expired
    Route::post('/quizzes/check-expired', [QuizController::class, 'checkExpired'])
        ->name('quizzes.check-expired');
    
    // Auto-submit
    Route::post('/quizzes/{quiz}/auto-submit', [QuizController::class, 'autoSubmit'])
        ->name('quizzes.auto-submit');
});
```

---

## User Interface Components

### 1. Timer Card
```blade
<!-- Menampilkan countdown MM:SS dengan progress bar -->
<div class="text-4xl font-bold" :class="timeRemaining <= 300 ? 'text-red-600' : 'text-blue-600'">
    <span x-text="formatTime(timeRemaining)"></span>
</div>
<!-- Progress bar merah jika < 5 menit -->
```

### 2. Progress Card
```blade
<!-- Menampilkan answered/total dengan progress bar -->
<p class="text-4xl font-bold text-purple-600">
    <span x-text="answeredCount"></span>/<span x-text="totalQuestions"></span>
</p>
```

### 3. Score Card
```blade
<!-- Real-time score update -->
<p class="text-4xl font-bold text-green-600" x-text="currentScore"></p>
```

### 4. Question Options
```blade
<!-- Tombol multi-pilih dengan visual feedback -->
<button @click="selectAnswer(question.id, option, question.score)"
        :class="userAnswers[question.id] === option ? 'border-blue-500 bg-blue-50' : '...'">
    <!-- Menampilkan teks opsi dan checkmark jika dipilih -->
</button>
```

### 5. Result Modal
```javascript
// Modal menampilkan:
- Status: Selamat/Hampir Lulus
- Persentase skor
- Jumlah benar/salah
- XP earned (jika lulus)
- Tombol: Ke Dashboard / Quiz Lain
```

---

## Fitur Detail

### Timer dengan Warning
```javascript
if (this.timeRemaining <= 300) { // 5 minutes
    this.showAutoSubmitWarning = true;
    // Tampilkan: "Waktu Anda hampir habis. Quiz akan otomatis disimpan dalam Xs"
}
```

### Auto-Save Mechanism
```javascript
// Setiap jawaban disave ke:
1. localStorage (untuk backup lokal)
2. Server (untuk persistent storage)

// Jika koneksi putus, user masih punya jawaban di localStorage
// Saat submit, all answers di kirim ulang ke server
```

### Disable Submit Button
```javascript
:disabled="timeRemaining <= 0 || isSubmitting"
:class="timeRemaining <= 0 ? 'opacity-50' : 'bg-green-600 hover:bg-green-700'"
```

### XP & Level System
```php
if ($isPassing) {
    $xpEarned = $quiz->max_score ?? 100;
    auth()->user()->increment('xp', $xpEarned);
    
    // Check level up (200 XP per level)
    $newLevel = floor($user->xp / 200) + 1;
    if ($newLevel > $user->level) {
        $user->update(['level' => $newLevel]);
    }
}
```

---

## Test Scenarios

### 1. Normal Flow (User Answers All Questions)
```
1. User buka quiz → Timer mulai 15:00
2. User jawab soal 1 → Auto-save, score updated
3. User jawab soal 2-10 → Setiap jawaban auto-save
4. Progress bar berubah dari 0% → 100%
5. User klik "Selesaikan Quiz"
6. Submit ke server, calculate final score
7. Show result modal
```

### 2. Time Runs Out
```
1. Timer mencapai 0:00
2. Auto-submit triggered
3. All answers di-submit ke server
4. Result modal muncul (dengan waktu habis message)
```

### 3. Auto-Save Test
```
1. User jawab soal, disconnect internet
2. Answers masih ada di localStorage
3. Koneksi kembali, auto-save retry
4. Semuanya sync ke server
```

### 4. Partial Answers
```
1. User hanya jawab 5 dari 10 soal
2. Submit → Server calculate score dari 5 soal
3. 5 soal tanpa jawaban = 0 poin
4. Result show: 5/10 benar dari 5 terjawab
```

---

## Data Seeding

### Quiz Questions
Total 30 questions untuk 10 quizzes:
- Quiz 1-5: Math dasar (bilangan bulat, pecahan, dll)
- Quiz 6-10: Advanced topics (trigonometry, calculus, etc.)

**Seeding dibuat otomatis oleh:**
```php
// database/seeders/QuizQuestionSeeder.php
// Dijalankan saat: php artisan db:seed
```

### Sample Data:
```php
QuizQuestion::create([
    'quiz_id' => 1,
    'question_text' => 'Berapa hasil dari -5 + 3?',
    'option_a' => '-2',
    'option_b' => '2',
    'option_c' => '8',
    'option_d' => '-8',
    'correct_option' => 'A',
    'score' => 10,
]);
```

---

## Error Handling

### 1. Network Error
```javascript
.catch(err => {
    console.error('Error saving answer:', err);
    // Jawaban tetap di localStorage
    // User bisa retry submit later
})
```

### 2. Attempt Not Found
```php
if (!$attempt) {
    return response()->json(
        ['success' => false, 'message' => 'Attempt not found'],
        404
    );
}
```

### 3. Invalid Answer Format
```php
$validated = $request->validate([
    'answer' => 'required|string|max:1', // A/B/C/D
]);
```

---

## Performance Optimization

1. **Database Indexing**
   - `quiz_answers` table punya index pada (user_id, quiz_id, question_id)
   - Unique constraint untuk prevent duplicate answers

2. **LocalStorage Caching**
   - Answers disimpan di browser, kurangi server call
   - Setiap save ke server juga update localStorage

3. **Lazy Loading**
   - Questions di-load dengan answers relation
   - Single query untuk all questions

4. **Auto-submit tidak repeat**
   - Setiap submit, attempt di mark completed_at
   - Prevent double submit dengan `isSubmitting` flag

---

## Browser Compatibility

- ✅ Chrome/Edge 90+
- ✅ Firefox 88+
- ✅ Safari 14+
- ✅ Mobile browsers dengan localStorage support

---

## Troubleshooting

### Issue: Timer tidak mulai
**Solution:** Check browser console, pastikan `init()` dipanggil

### Issue: Jawaban tidak tersimpan
**Solution:** Check localStorage limits (usually 5-10MB), clear old data

### Issue: Auto-submit tidak trigger
**Solution:** Pastikan server mengubah `completed_at` dengan benar

### Issue: Score tidak update real-time
**Solution:** Check network tab, pastikan `storeAnswer` endpoint return correct JSON

---

## File Structure

```
app/Http/Controllers/
├── QuizController.php (240 lines)
├── LessonController.php
└── ScoreController.php

app/Models/
├── Quiz.php
├── QuizQuestion.php
├── QuizAnswer.php
├── QuizAttempt.php
├── Lesson.php
└── Module.php

database/migrations/
├── 2024_01_01_000005_create_quizzes_table.php
├── 2024_01_01_000006_create_quiz_questions_table.php
├── 2024_01_01_000007_create_quiz_attempts_table.php
└── 2024_01_01_000011_create_quiz_answers_table.php

database/seeders/
└── QuizQuestionSeeder.php (379 lines)

resources/views/quiz/
├── show.blade.php (450+ lines dengan Alpine.js)
└── index.blade.php

resources/views/score/
├── index.blade.php
└── leaderboard.blade.php

resources/views/lesson/
├── show.blade.php
└── index.blade.php

routes/web.php (quiz routes added)
```

---

## Kesimpulan

Sistem quiz ini menyediakan:
- ✅ Pengalaman user yang smooth dengan real-time feedback
- ✅ Robust timer mechanism dengan auto-submit
- ✅ Persistence data via auto-save
- ✅ Reward system dengan XP & level
- ✅ Comprehensive tracking & analytics

Total implementasi:
- **1 Migration** (quiz_answers)
- **1 Controller** (QuizController)
- **2 Views** (quiz/show, quiz/index)
- **3 Models** (QuizAnswer, Quiz*, QuizQuestion*, QuizAttempt*)
- **1 Seeder** (QuizQuestionSeeder)
- **30 Quiz Questions** seeded ke database

*Models dengan asterisk sudah exist dari session sebelumnya
