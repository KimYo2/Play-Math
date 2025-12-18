# Gemini AI Quick Start Guide

## Setup Cepat (5 Menit)

### 1. Dapatkan API Key

1. Buka [Google AI Studio](https://makersuite.google.com/app/apikey)
2. Login dengan Google account
3. Klik "Create API Key"
4. Copy API key yang diberikan

### 2. Tambahkan ke .env

Buka file `.env` dan tambahkan:

```env
GEMINI_API_KEY=your_api_key_here
GEMINI_MODEL=gemini-1.5-flash
```

**Catatan**: 
- `gemini-1.5-flash` adalah model untuk free tier (lebih cepat, lebih murah)
- `gemini-pro` juga tersedia di free tier (lebih powerful tapi lebih lambat)
- Jika tidak di-set, default menggunakan `gemini-1.5-flash`

### 3. Clear Config Cache

```bash
php artisan config:clear
```

### 4. Test Generate Content

```bash
# Generate lesson + quiz
php artisan content:generate-weekly

# Atau generate dengan topik spesifik
php artisan content:generate-weekly --topic="Persamaan Linear"
```

## Cara Kerja

### Automatic (Recommended)

Sistem akan otomatis generate konten setiap **Senin jam 2:00 pagi**.

Untuk development, jalankan:
```bash
php artisan schedule:work
```

### Manual

Jalankan kapan saja:
```bash
php artisan content:generate-weekly
```

## Options

```bash
# Generate lesson saja
php artisan content:generate-weekly --lesson-only

# Generate quiz saja
php artisan content:generate-weekly --quiz-only

# Dengan topik spesifik
php artisan content:generate-weekly --topic="Trigonometri"
```

## Hasil

Setelah berhasil, akan ada:
- ✅ **1 Lesson baru** dengan konten lengkap
- ✅ **1 Quiz baru** dengan 10 soal pilihan ganda
- ✅ Quiz otomatis terhubung dengan lesson

## Troubleshooting

**Error: API key not configured**
→ Pastikan `GEMINI_API_KEY` ada di `.env` dan jalankan `php artisan config:clear`

**Error: Failed to generate**
→ Cek API key valid, quota masih ada, dan koneksi internet stabil

**Content tidak muncul**
→ Cek log di `storage/logs/laravel.log`

## Next Steps

- Setup cron job untuk production (lihat dokumentasi lengkap)
- Customize topics di `ContentGeneratorService.php`
- Monitor log untuk tracking

