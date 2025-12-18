# Quiz Timer - Quick Start Guide

## 🚀 Akses Quiz

### Dari Dashboard
1. Login ke dashboard dengan credentials:
   - **Email**: `admin@example.com`
   - **Password**: `admin123`

2. Klik "Daftar Quiz" di dashboard

### Direct URL
```
http://localhost:8000/quizzes
```

---

## 📋 Quiz List Page

**Fitur:**
- ✅ Grid view 3 kolom untuk semua quiz
- ✅ Status badge (🆕 Baru / ✓ Selesai)
- ✅ Info kartu: Jumlah soal, waktu (15 min), poin
- ✅ Nilai lulus: 70% (default)
- ✅ Skor terakhir (jika sudah dikerjakan)
- ✅ Filter by modul & status (placeholder untuk future)

**Tombol:**
- "Mulai Quiz" (first time)
- "Ulangi Quiz" (if already attempted)

---

## ⏱️ Quiz Page Features

### 1. Timer (Top Left)
```
Countdown: MM:SS
Progress bar (blue → red saat < 5 menit)
Warning: "5m 30s tersisa"
Otomatis submit saat 0:00
```

### 2. Progress (Top Middle)
```
Terjawab: 3/10
Progress bar (purple)
Persentase: 30%
```

### 3. Real-Time Score (Top Right)
```
Skor Saat Ini: 45
Dari: 100
Persentase: 45%
Update setiap kali jawab soal
```

### 4. Questions Area (Main)
```
Soal 1 dari 10 | Poin: 10
[Pertanyaan...]

Opsi A ○ Jawaban A
Opsi B ○ Jawaban B
Opsi C ○ Jawaban C
Opsi D ○ Jawaban D

Pilihan akan highlight biru saat diklik
```

### 5. Submit Button (Bottom)
```
Status: AKTIF (biru) → DISABLED (abu-abu) saat waktu habis
Teks: "Selesaikan Quiz"
Loading state saat submit
```

---

## 🎯 How to Use

### Step 1: Mulai Quiz
```
Click "Mulai Quiz" button
→ Timer dimulai 15:00
→ Load 10 soal dengan opsi pilihan
```

### Step 2: Jawab Soal
```
Click salah satu pilihan (A/B/C/D)
→ Opsi highlight biru
→ Auto-save ke database
→ Progress bar update
→ Score update real-time
→ "Jawaban benar!" atau "Jawaban salah" message
```

### Step 3: Selesaikan
```
Pilih "Selesaikan Quiz" button
→ Submit semua jawaban
→ Show modal hasil dengan:
   - Status (Lulus/Belum)
   - Persentase skor
   - Jumlah benar/salah
   - XP earned (jika lulus)
   - Tombol: Dashboard / Quiz Lain
```

### Alternative: Auto-Submit
```
Saat waktu habis (0:00)
→ Otomatis submit quiz
→ Show modal hasil
→ User redirect ke dashboard
```

---

## 📊 Hasil Quiz

### Jika Lulus (≥70%)
```
🎉 Selamat! Anda telah lulus quiz dengan skor 85%
✨ +100 XP Diterima!

Benar: 8
Salah: 2
Skor: 85/100
```

### Jika Belum Lulus (<70%)
```
⚠️ Hampir Lulus
Skor Anda: 60% (Butuh 70%)

Benar: 6
Salah: 4
Skor: 60/100
```

---

## 💾 Data Persistence

### Auto-Save Feature
```
1. Setiap jawaban disave otomatis
2. Tersimpan di: 
   - Browser localStorage (backup)
   - Database (permanent)
3. Jika internet putus: jawaban masih ada
4. Saat koneksi balik: auto-retry sync
```

### What Gets Saved
```
- user_id (siapa yang ngerjakan)
- quiz_id (quiz mana)
- question_id (soal mana)
- user_answer (A/B/C/D yang dipilih)
- is_correct (benar/salah)
- points_earned (poin dapat)
- time_spent_seconds (waktu per soal)
```

---

## 🎮 Interactive Elements

### Button States
```
✅ Normal: Blue, hoverable
⏳ Loading: Spinner animation, disabled
🚫 Disabled: Gray, cursor not-allowed (saat waktu habis)
```

### Progress Tracking
```
Cards update real-time saat:
- Jawab soal
- Timer countdown
- Score calculation
```

### Visual Feedback
```
- Selected option: Blue border + background
- Checkmark icon pada opsi terpilih
- Color border berdasarkan status (blue/green/gray)
```

---

## 🎯 Sample Quiz Data

**Total 10 Quizzes dengan 30 Questions**

```
1. Quiz: Pengenalan Bilangan Bulat (3 soal)
2. Quiz: Penjumlahan Bilangan Bulat (3 soal)
3. Quiz: Pengurangan Bilangan Bulat (3 soal)
4. Quiz: Perkalian Bilangan Bulat (3 soal)
5. Quiz: Pengertian Pecahan (3 soal)
6. Quiz: Operasi Pecahan (3 soal)
7. Quiz: Desimal dan Persen (3 soal)
8. Quiz: Persamaan Linear (3 soal)
9. Quiz: Geometri Dasar (3 soal)
10. Quiz: Review Materi Umum (3 soal)
```

---

## ⚙️ Timer Mechanics

### Timeline
```
15:00 → Start
 5:01 → Warning appears (yellow)
 5:00 → Warning intensifies (red)
 0:01 → Final second
 0:00 → Auto-submit triggered
```

### What Happens at Each Time Point
```
> 5 min    : Normal timer (blue)
≤ 5 min    : Warning "X menit tersisa" (red), yellow bg
= 0 sec    : Auto-submit, show result modal
```

---

## 🔄 Retry Quiz

### How to Retry
```
1. Go to /quizzes page
2. Click "Ulangi Quiz" on card
3. New attempt created
4. All previous answers cleared
5. Timer restart 15:00
6. New result replaces old one
```

**Note:** Old attempt scores are kept in history

---

## 📈 Score Page

### Access
```
Click "Skor Saya" di navbar
→ Or go to /scores
```

### What You See
```
Statistics:
- Total Usaha: 5
- Lulus: 3
- Total Skor: 385
- Rata-rata: 77

History Table:
[Quiz Name] [Module] [Score] [Correct/Wrong] [Time] [Status] [Date]
```

---

## 🏆 Leaderboard

### Access
```
Click "Leaderboard" di navbar
→ Or go to /leaderboard
```

### Rankings Based On
```
1. XP (tertinggi di atas)
2. Level (tie-breaker)
```

### Displays
```
🥇 1st Place: Name, Level, XP, Quiz Count
🥈 2nd Place: ...
🥉 3rd Place: ...
4-20: Other top players
```

---

## 🐛 Troubleshooting

### Issue: Timer tidak berjalan
**Fix:** Reload halaman, periksa console untuk errors

### Issue: Jawaban tidak tersimpan
**Fix:** Check internet connection, periksa network tab di DevTools

### Issue: Submit button disabled
**Fix:** Ini normal jika waktu habis. Quiz sudah auto-submit.

### Issue: Score tidak update
**Fix:** Reload halaman, atau cek database connections

### Issue: Quiz crash saat jawab
**Fix:** Buka DevTools (F12), lihat Console tab untuk error messages

---

## 📱 Mobile Responsiveness

✅ Responsive Design untuk:
- Desktop (full layout)
- Tablet (2 column grid)
- Mobile (1 column, vertical layout)

**Layout adjusts:**
- Cards stack vertically
- Timer/Progress/Score: horizontal scroll
- Questions: full width
- Options: button width 100%

---

## 🔐 Security Features

```
1. Authentication: User harus login
2. Authorization: Hanya bisa akses own quiz
3. CSRF Token: POST requests protected
4. Input Validation: Answer format validated
5. Database: Unique constraint on (user, quiz, question)
```

---

## 📊 Database Stats

**After Seeding:**
```
Quizzes: 10
Questions: 30
Users: 14
Quiz Attempts: Akan bertambah seiring quiz dikerjakan
Quiz Answers: Akan bertambah setiap soal dijawab
```

---

## 🎯 Next Steps (Future Features)

Potential enhancements:
- [ ] Question randomization
- [ ] Timed per-question mode
- [ ] Multi-page quiz (10 soal/halaman)
- [ ] Review mode (lihat jawaban setelah submit)
- [ ] Image questions
- [ ] Matching & essay questions
- [ ] Quiz categories & difficulty levels
- [ ] Analytics dashboard untuk admin

---

## 📝 Notes

- Quiz adalah 15 menit **fixed**, tidak bisa diperpanjang
- Passing score default 70%, bisa di-customize per quiz
- XP earned = max_score (default 100) jika lulus
- Level naik per 200 XP
- Semua quiz bisa diulang tanpa batas
- Hasil terbaik tidak otomatis diambil (semua usaha dicatat)

---

Enjoy your quiz! 🎉
