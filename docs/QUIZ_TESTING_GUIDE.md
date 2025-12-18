# Quiz Timer - Testing Guide

## 🧪 Test Cases & Expected Results

### Test 1: Access Quiz Page
**Step:**
1. Go to `http://localhost:8000/quizzes`
2. Should see list of 10 quizzes with cards

**Expected Result:**
```
✅ 10 quiz cards displayed
✅ Each card shows: Title, Status (Baru/Selesai), Soal count, Waktu 15 min, Poin
✅ "Mulai Quiz" button visible
✅ Responsive grid (3 columns on desktop, 1 on mobile)
```

---

### Test 2: Start Quiz
**Step:**
1. Click "Mulai Quiz" on any quiz card
2. Should load quiz page

**Expected Result:**
```
✅ Redirect to /quizzes/{id}
✅ Timer shows 15:00
✅ Progress shows 0/10
✅ Score shows 0
✅ All 10 questions displayed
✅ No options selected initially
```

---

### Test 3: Answer Question
**Step:**
1. Click on option A for question 1
2. Check console for network request

**Expected Result:**
```
✅ Option A highlights blue
✅ Checkmark appears
✅ Network request POST /quizzes/answer/store
✅ Response: { success: true, is_correct: true/false, total_score: X }
✅ If correct: "Jawaban benar!" message
✅ Progress updates to 1/10
✅ Score updates (e.g., 10 points)
```

---

### Test 4: Multiple Answers
**Step:**
1. Answer all 10 questions
2. Watch progress & score update

**Expected Result:**
```
✅ Each answer auto-saves
✅ Progress bar fills: 0% → 100%
✅ All options highlight blue (selected)
✅ Score accumulates correctly
✅ After 10 answers: Progress 10/10 (100%), Score 60-100 (depending on correct)
```

---

### Test 5: Timer Countdown
**Step:**
1. Open quiz page and watch timer
2. Wait 10 seconds

**Expected Result:**
```
✅ Timer counts down: 15:00 → 14:59 → 14:58 ...
✅ Format: MM:SS
✅ Progress bar fills left-to-right
✅ Every second updates
```

---

### Test 6: Timer Warning (< 5 minutes)
**Step:**
1. Let timer run down to 5:00
2. Or modify timeRemaining in browser console:
   ```javascript
   document.querySelector('[x-data]').__x.timeRemaining = 301;
   ```

**Expected Result:**
```
✅ Timer color changes: blue → red
✅ Progress bar color changes: blue → red
✅ Warning message appears: "5m 0s tersisa"
✅ Yellow warning box appears: "⚠️ Waktu Anda hampir habis..."
```

---

### Test 7: Manual Submit
**Step:**
1. Answer a few questions (or all)
2. Click "Selesaikan Quiz" button

**Expected Result:**
```
✅ Button shows spinner "Menyimpan..."
✅ Button becomes disabled
✅ After 1-2 seconds: Modal appears
✅ Modal shows result with:
   - ✓ Selamat! atau ⚠️ Hampir Lulus
   - Persentase skor (e.g., 80%)
   - Jumlah Benar: X, Salah: Y
   - Skor: XX/100
   - Tombol: "Ke Dashboard" dan "Quiz Lain"
✅ If lulus (≥70%): ✨ +100 XP Diterima!
```

---

### Test 8: Auto-Submit (Waktu Habis)
**Step:**
1. Let timer countdown to 0:00
2. Or modify in console:
   ```javascript
   // Open DevTools, go to Console
   // Find Alpine data object and set
   document.querySelector('[x-data]').__x.timeRemaining = 0;
   ```

**Expected Result:**
```
✅ At 0:00, auto-submit triggered
✅ Cannot click options anymore (disabled)
✅ Modal appears with result
✅ Same as manual submit
```

---

### Test 9: Auto-Save Feature
**Step:**
1. Answer 3 questions
2. Open DevTools (F12) → Storage/Application tab
3. Check localStorage for key `quiz_{id}_answers`

**Expected Result:**
```
✅ LocalStorage contains object:
   {
     "1": "A",
     "3": "C",
     "5": "B"
   }
✅ Each answer update is reflected in localStorage
✅ If page reload, answers still exist
```

---

### Test 10: Network Failure Resilience
**Step:**
1. Open DevTools → Network tab
2. Set to "Offline" mode
3. Answer a question

**Expected Result:**
```
✅ Answer still saves to localStorage
✅ Network request fails (visible in Network tab)
✅ Answer persists locally
✅ When offline ends: answers should sync
   (Note: Manual refresh might be needed)
```

---

### Test 11: Disable Submit Button After Time Ends
**Step:**
1. Let timer countdown to 0:00
2. Try to click any button or option

**Expected Result:**
```
✅ Submit button: opacity 50%, cursor not-allowed
✅ Options buttons: disabled, cursor not-allowed
✅ No interaction possible after timer ends
✅ Only auto-submit result modal shown
```

---

### Test 12: Score Calculation Accuracy
**Step:**
1. Answer questions with known correct answers
2. Example: If question answer is "A" and you pick "A" → +10 points
3. Check final score

**Expected Result:**
```
✅ Correct answer (A=A): points awarded
✅ Wrong answer (A≠B): 0 points
✅ Final score = sum of all correct answers
✅ Example: 8/10 correct × 10 points = 80 points
```

---

### Test 13: Result Modal Display
**Step:**
1. Complete quiz and submit
2. Examine result modal

**Expected Result:**
```
✅ Modal shows correct status badge:
   - ✓ Selamat (if ≥70%)
   - ⚠️ Hampir Lulus (if <70%)
✅ Score calculation correct
✅ XP display: ✨ +100 XP (only if lulus)
✅ Buttons functional and redirect correctly
```

---

### Test 14: Retry Quiz
**Step:**
1. Complete first quiz and get result
2. Go back to /quizzes
3. Click "Ulangi Quiz"

**Expected Result:**
```
✅ New attempt created
✅ Timer resets to 15:00
✅ Score resets to 0
✅ Previous answers cleared
✅ New attempt tracked separately in database
```

---

### Test 15: Score History
**Step:**
1. Complete 2-3 quizzes
2. Go to /scores page

**Expected Result:**
```
✅ Show statistics:
   - Total Usaha: 2-3
   - Lulus: 1-2 (if applicable)
   - Total Skor: Sum of all attempts
   - Rata-rata: Average score
✅ Table shows all attempts with columns:
   - Quiz name
   - Module
   - Score (X/100)
   - Correct/Wrong count
   - Time taken
   - Status (✓ Lulus / ✗ Belum)
   - Date completed
```

---

### Test 16: Leaderboard
**Step:**
1. Go to /leaderboard page

**Expected Result:**
```
✅ Show top 20 players
✅ Ranking by XP (highest first)
✅ Display:
   - Rank (1, 2, 3... with medals 🥇🥈🥉)
   - Name & Class
   - Level badge
   - XP count
   - Quiz count
✅ Responsive design (works on mobile)
```

---

### Test 17: Mobile Responsiveness
**Step:**
1. Open quiz page on mobile (or DevTools mobile view)
2. Test 320px, 768px, and 1024px widths

**Expected Result:**
```
✅ 320px (small phone):
   - Cards stack vertically
   - Timer/Progress/Score: vertical or horizontal scroll
   - Options: full width
   - Text readable

✅ 768px (tablet):
   - 2-column grid for quizzes
   - Cards properly sized

✅ 1024px+ (desktop):
   - 3-column grid for quizzes
   - Full layout
```

---

### Test 18: Data Persistence
**Step:**
1. Start quiz, answer 3 questions
2. Close browser without completing
3. Reopen and go back to same quiz

**Expected Result:**
```
✅ Quiz attempt still in progress
✅ Timer reflects elapsed time
✅ All 3 previous answers still there
✅ Can continue from where left off
```

---

### Test 19: Answer Validation
**Step:**
1. Open DevTools console
2. Try to manually submit invalid answer:
   ```javascript
   fetch('/quizzes/answer/store', {
       method: 'POST',
       body: JSON.stringify({
           quiz_id: 1,
           question_id: 1,
           answer: 'INVALID',
           time_spent: 10
       })
   })
   ```

**Expected Result:**
```
✅ Server validates answer format
✅ If invalid: 422 error response
✅ Error message: "answer" validation error
✅ No incorrect data saved to database
```

---

### Test 20: XP & Level System
**Step:**
1. Note user current XP before quiz
2. Complete quiz with ≥70% score
3. Check user profile/dashboard

**Expected Result:**
```
✅ User XP increases by quiz max_score (default 100)
✅ Level calculated: floor(xp / 200) + 1
✅ If new level > old level: Level up!
✅ Dashboard shows updated XP & Level
✅ Leaderboard updates after few seconds
```

---

## 🔍 Browser DevTools Debugging

### Check Network Requests
```javascript
// In Console, watch all quiz requests:
fetch('http://localhost:8000/quizzes/1')
    .then(r => r.json())
    .then(console.log)
```

### Check LocalStorage
```javascript
// See all quiz answers
localStorage.getItem('quiz_1_answers')
// Output: {"1":"A","3":"C","5":"B"}
```

### Check Alpine Data
```javascript
// In Console:
// Find the Alpine component
let app = document.querySelector('[x-data]').__x;

// View current state
console.log('Time remaining:', app.timeRemaining);
console.log('Current score:', app.currentScore);
console.log('User answers:', app.userAnswers);
console.log('Timer interval:', app.timerInterval);
```

### Manually Trigger Auto-Submit
```javascript
// Set timer to 0 and trigger
let app = document.querySelector('[x-data]').__x;
app.timeRemaining = 0;
app.autoSubmitQuiz();
```

---

## 📊 Database Verification

### Check Quiz Data
```bash
php artisan tinker
> App\Models\Quiz::count() // Should be 10
> App\Models\QuizQuestion::count() // Should be 30
> App\Models\QuizAnswer::count() // Should increase as user answers
> App\Models\QuizAttempt::count() // Should increase as user submits
```

### View User Attempt
```bash
php artisan tinker
> App\Models\QuizAttempt::first()
> // Should show: user_id, quiz_id, score, max_score, correct_count, wrong_count, duration_seconds, completed_at
```

### View User Answers
```bash
php artisan tinker
> $user = App\Models\User::find(1)
> $user->quizAnswers()->first()
> // Should show: quiz_id, question_id, user_answer, is_correct, points_earned, time_spent_seconds
```

---

## ✅ Test Checklist

- [ ] Quiz page loads without errors
- [ ] 10 quizzes displayed in list
- [ ] Timer counts down correctly
- [ ] Can select answer options
- [ ] Score updates in real-time
- [ ] Progress bar fills correctly
- [ ] Auto-save works (check Network tab)
- [ ] Auto-save works (check localStorage)
- [ ] Manual submit works
- [ ] Result modal displays
- [ ] XP awarded correctly
- [ ] Can retry quiz
- [ ] Score history shows attempts
- [ ] Leaderboard displays
- [ ] Mobile responsive
- [ ] All validation works
- [ ] No console errors
- [ ] No 500 errors on server

---

## 🚀 Performance Testing

### Load Testing
```
- 30 questions load: < 1 second
- Each answer save: < 500ms
- Quiz submit: < 1 second
- Leaderboard load: < 500ms
```

### Browser Resource Usage
```
- Memory: < 50MB
- CPU during timer: < 5%
- Network requests per quiz: ~15 (10 answers + metadata)
```

---

## 🐛 Known Issues & Solutions

| Issue | Solution |
|-------|----------|
| Timer not starting | Reload page, check console |
| Score not updating | Check network response in DevTools |
| Auto-save not working | Check localStorage limit, clear cache |
| Modal not showing | Check `is_passing` calculation |
| XP not awarded | Verify `passing_score` >= 70 |
| Submit button stuck | Reload page, check browser console |

---

## 📝 Notes

- All times in seconds for backend, MM:SS for frontend
- Scores rounded to 1 decimal place in display
- XP is integer, no decimals
- Levels calculated server-side after quiz complete
- Timer is client-side but validated server-side

---

## 🎯 Ready for Manual Testing!

All tests can be done manually by:
1. Opening browser to `http://localhost:8000/quizzes`
2. Following the test cases above
3. Checking DevTools for network/console errors
4. Verifying database with `php artisan tinker`

Estimated time for full manual test: **30-45 minutes**

---

Enjoy testing! 🎉
