# Gemini AI Integration - Auto Generate Content

## Overview

Sistem ini menggunakan Google Gemini API untuk secara otomatis menghasilkan konten pelajaran dan quiz setiap minggu. Fitur ini membantu menjaga konten tetap fresh dan menarik tanpa perlu input manual.

## Features

✅ **Auto-Generate Lesson**: Membuat pelajaran matematika baru dengan konten lengkap
✅ **Auto-Generate Quiz**: Membuat quiz dengan 10 soal pilihan ganda
✅ **Weekly Schedule**: Otomatis berjalan setiap minggu
✅ **Manual Trigger**: Bisa dijalankan manual kapan saja
✅ **Topic Selection**: Bisa menentukan topik spesifik atau random

## Setup

### 1. Dapatkan Gemini API Key

1. Kunjungi [Google AI Studio](https://makersuite.google.com/app/apikey)
2. Login dengan akun Google Anda
3. Buat API key baru
4. Copy API key yang diberikan

### 2. Konfigurasi Environment

Tambahkan ke file `.env`:

```env
GEMINI_API_KEY=your_api_key_here
GEMINI_MODEL=gemini-1.5-flash
```

**Model Options (Free Tier)**:
- `gemini-1.5-flash` - Recommended untuk free tier (cepat, efisien)
- `gemini-pro` - Lebih powerful tapi lebih lambat
- Default: `gemini-1.5-flash`

### 3. Install Dependencies (jika diperlukan)

Tidak ada dependency tambahan yang diperlukan, karena menggunakan HTTP client bawaan Laravel.

## Usage

### Manual Command

#### Generate Lesson + Quiz (Weekly Content)
```bash
php artisan content:generate-weekly
```

#### Generate dengan Topik Spesifik
```bash
php artisan content:generate-weekly --topic="Persamaan Linear"
```

#### Generate Lesson Saja
```bash
php artisan content:generate-weekly --lesson-only
```

#### Generate Quiz Saja
```bash
php artisan content:generate-weekly --quiz-only
```

### Automatic Schedule (Weekly)

Tambahkan ke `bootstrap/app.php`:

```php
use Illuminate\Console\Scheduling\Schedule;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withSchedule(function (Schedule $schedule) {
        // Generate weekly content every Monday at 2:00 AM
        $schedule->command('content:generate-weekly')
            ->weekly()
            ->mondays()
            ->at('02:00')
            ->timezone('Asia/Jakarta');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
```

## How It Works

### 1. GeminiService

Service ini menangani komunikasi dengan Gemini API:

- `generateContent()`: Generate konten umum
- `generateLesson()`: Generate konten pelajaran dengan format JSON
- `generateQuiz()`: Generate quiz dengan 10 soal pilihan ganda

### 2. ContentGeneratorService

Service ini mengelola proses generate dan save ke database:

- `generateLesson()`: Generate dan save lesson ke database
- `generateQuiz()`: Generate dan save quiz dengan questions ke database
- `generateWeeklyContent()`: Generate lesson + quiz sekaligus

### 3. GenerateWeeklyContentCommand

Artisan command untuk menjalankan proses generate:

- Support untuk generate lesson saja, quiz saja, atau keduanya
- Support untuk menentukan topik spesifik
- Error handling dan logging

## Generated Content Structure

### Lesson Format

```json
{
    "title": "Judul pelajaran",
    "description": "Deskripsi singkat",
    "content": "Konten lengkap dalam HTML/Markdown"
}
```

### Quiz Format

```json
{
    "title": "Judul quiz",
    "description": "Deskripsi quiz",
    "questions": [
        {
            "question_text": "Pertanyaan",
            "option_a": "Pilihan A",
            "option_b": "Pilihan B",
            "option_c": "Pilihan C",
            "option_d": "Pilihan D",
            "correct_option": "A",
            "score": 10
        }
    ]
}
```

## Default Topics

Jika tidak menentukan topik, sistem akan memilih secara random dari:

- Persamaan Linear Satu Variabel
- Sistem Persamaan Linear Dua Variabel
- Fungsi Kuadrat
- Trigonometri Dasar
- Statistika dan Peluang
- Geometri Bangun Datar
- Geometri Bangun Ruang
- Logaritma
- Barisan dan Deret
- Limit dan Turunan

## Error Handling

- Jika API key tidak ditemukan, akan throw exception
- Jika API gagal, akan log error dan return null
- Database transaction untuk memastikan data konsisten
- Rollback jika ada error saat save

## Logging

Semua aktivitas di-log ke Laravel log:

- Success: `Log::info()`
- Error: `Log::error()`

Cek log di `storage/logs/laravel.log`

## Testing

### Test Manual

```bash
# Test generate lesson
php artisan content:generate-weekly --lesson-only --topic="Aljabar"

# Test generate quiz
php artisan content:generate-weekly --quiz-only --topic="Geometri"

# Test full weekly content
php artisan content:generate-weekly --topic="Trigonometri"
```

### Test Schedule

Untuk test schedule tanpa menunggu:

```bash
php artisan schedule:work
```

Ini akan menjalankan scheduler setiap menit (untuk development).

## Troubleshooting

### Error: "Gemini API key is not configured"

**Solusi**: Pastikan `GEMINI_API_KEY` sudah ditambahkan di `.env` dan jalankan:
```bash
php artisan config:clear
```

### Error: "Failed to generate content"

**Kemungkinan**:
1. API key tidak valid
2. Quota API habis
3. Network issue

**Solusi**:
1. Cek API key di Google AI Studio
2. Cek quota usage
3. Cek koneksi internet
4. Cek log untuk detail error

### Content tidak sesuai format

**Solusi**: Gemini API kadang mengembalikan format yang sedikit berbeda. Service sudah handle ini dengan `extractJson()` method.

## Cost Estimation (Free Tier)

Google AI Studio Free Tier:
- **gemini-1.5-flash**: 15 requests per minute (RPM), 1M tokens per day
- **gemini-pro**: 2 requests per minute (RPM), 50K tokens per day
- Untuk 1 generate per minggu (lesson + quiz), sangat aman dan tidak akan melebihi quota

**Rekomendasi**: Gunakan `gemini-1.5-flash` untuk free tier karena:
- Quota lebih besar (15 RPM vs 2 RPM)
- Lebih cepat
- Cukup untuk generate konten edukasi

## Future Enhancements

- [ ] Support untuk multiple languages
- [ ] Custom prompt templates
- [ ] Content quality validation
- [ ] Auto-review sebelum publish
- [ ] Support untuk generate video/image content
- [ ] Integration dengan notification system

