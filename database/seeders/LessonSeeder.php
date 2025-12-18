<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lessons = [
            // Module 1: Bilangan Bulat
            [
                'module_id' => 1,
                'title' => 'Pengenalan Bilangan Bulat',
                'description' => 'Memahami pengertian dan karakteristik bilangan bulat',
                'content' => "Bilangan bulat adalah himpunan bilangan yang terdiri dari bilangan positif, negatif, dan nol. Kita sering menemukannya dalam konteks suhu di bawah nol, hutang dan piutang, atau perpindahan posisi pada garis bilangan.\n\nVisualisasikan garis bilangan: semakin ke kanan nilainya makin besar, ke kiri makin kecil. Nol menjadi titik tengah yang memisahkan bilangan positif dan negatif. Pemahaman ini penting agar operasi dasar seperti penjumlahan dan pengurangan lebih mudah dipahami.",
                'order' => 1,
            ],
            [
                'module_id' => 1,
                'title' => 'Operasi Penjumlahan',
                'description' => 'Belajar cara menjumlahkan bilangan bulat dengan benar',
                'content' => "Penjumlahan bilangan bulat mengikuti aturan tanda: positif + positif hasilnya makin besar, negatif + negatif makin kecil, sedangkan positif + negatif harus dibandingkan besar absolutnya.\n\nGunakan garis bilangan: melangkah ke kanan untuk penjumlahan dengan bilangan positif dan ke kiri untuk bilangan negatif. Contoh: 7 + (-3) = 4 karena langkah ke kanan 7 lalu mundur 3 satuan.",
                'order' => 2,
            ],
            [
                'module_id' => 1,
                'title' => 'Operasi Pengurangan',
                'description' => 'Mengurangi bilangan bulat dan memahami konsepnya',
                'content' => "Pengurangan dapat dipandang sebagai penjumlahan dengan bilangan negatif: a - b = a + (-b). Dengan cara ini kita bisa memakai aturan penjumlahan yang sama.\n\nContoh: 5 - 9 = 5 + (-9) = -4. Pada garis bilangan, mulai dari 5 dan bergerak 9 langkah ke kiri sehingga melewati nol dan berakhir di -4.",
                'order' => 3,
            ],
            [
                'module_id' => 1,
                'title' => 'Operasi Perkalian',
                'description' => 'Mengalikan bilangan bulat positif dan negatif',
                'content' => "Perkalian bilangan bulat mengikuti aturan tanda: positif × positif = positif, negatif × negatif = positif, dan hasil negatif muncul jika hanya satu faktor yang negatif.\n\nContoh: (-3) × 4 = -12, sedangkan (-3) × (-4) = 12. Aturan ini juga berlaku pada pembagian bilangan bulat.",
                'order' => 4,
            ],

            // Module 2: Pecahan
            [
                'module_id' => 2,
                'title' => 'Pengertian Pecahan',
                'description' => 'Memahami konsep dasar pecahan dan jenisnya',
                'content' => "Pecahan menyatakan bagian dari keseluruhan dengan bentuk pembilang/penyebut. Pecahan bisa senilai meski bentuknya berbeda, misal 1/2 = 2/4.\n\nKenali jenis pecahan: murni (pembilang < penyebut), campuran, serta pecahan desimal. Pemahaman ini memudahkan konversi dan operasi pecahan.",
                'order' => 1,
            ],
            [
                'module_id' => 2,
                'title' => 'Menyederhanakan Pecahan',
                'description' => 'Mengubah pecahan ke bentuk paling sederhana',
                'content' => "Menyederhanakan pecahan dilakukan dengan membagi pembilang dan penyebut dengan FPB (faktor persekutuan terbesar). Tujuannya mendapatkan bentuk paling sederhana tanpa mengubah nilai.\n\nLangkah: cari FPB, lalu bagi kedua bagian. Contoh: 18/24 dibagi 6 menjadi 3/4.",
                'order' => 2,
            ],
            [
                'module_id' => 2,
                'title' => 'Operasi Pecahan',
                'description' => 'Penjumlahan, pengurangan, perkalian, dan pembagian pecahan',
                'content' => "Operasi pecahan:\n- Penjumlahan/pengurangan: samakan penyebut, lalu operasikan pembilang.\n- Perkalian: kalikan pembilang dengan pembilang, penyebut dengan penyebut.\n- Pembagian: balik pecahan kedua (resiprokal), lalu kalikan.\n\nSetelah operasi, sederhanakan hasil agar lebih mudah dibaca.",
                'order' => 3,
            ],

            // Module 3: Persentase
            [
                'module_id' => 3,
                'title' => 'Konsep Persentase',
                'description' => 'Memahami apa itu persentase dan cara menghitungnya',
                'content' => "Persentase menyatakan perbandingan per seratus. Notasi 35% berarti 35 dari setiap 100 bagian. Persentase memudahkan perbandingan skala berbeda, misalnya diskon, tingkat keberhasilan, atau pertumbuhan.\n\nPersentase bisa dikonversi ke pecahan atau desimal: 35% = 35/100 = 0,35.",
                'order' => 1,
            ],
            [
                'module_id' => 3,
                'title' => 'Menghitung Persentase',
                'description' => 'Cara menghitung persentase dari suatu nilai',
                'content' => "Rumus dasar: Persentase = (bagian / keseluruhan) × 100%. Sebaliknya, Bagian = (persentase × keseluruhan) / 100.\n\nContoh: 15% dari 200 adalah (15/100) × 200 = 30. Gunakan langkah sistematis: identifikasi bagian dan total, substitusi ke rumus, hitung.",
                'order' => 2,
            ],

            // Module 4: Aljabar
            [
                'module_id' => 4,
                'title' => 'Variabel dan Ekspresi Aljabar',
                'description' => 'Pengenalan variabel dan cara menulis ekspresi aljabar',
                'content' => "Variabel adalah simbol (biasanya huruf) yang mewakili nilai yang belum diketahui. Ekspresi aljabar menggabungkan variabel, konstanta, dan operasi.\n\nContoh: 3x + 5 artinya 3 dikali suatu nilai x lalu ditambah 5. Menyusun ekspresi membantu memodelkan masalah nyata.",
                'order' => 1,
            ],
            [
                'module_id' => 4,
                'title' => 'Persamaan Linear',
                'description' => 'Memahami dan menyelesaikan persamaan linear satu variabel',
                'content' => "Persamaan linear adalah persamaan berpangkat satu dengan bentuk umum ax + b = 0. Penyelesaian berarti mencari nilai x yang membuat persamaan benar.\n\nLangkah: pindahkan konstanta ke sisi kanan, bagi dengan koefisien x. Contoh: 2x - 6 = 0 ⇒ 2x = 6 ⇒ x = 3.",
                'order' => 2,
            ],

            // Module 5: Geometri
            [
                'module_id' => 5,
                'title' => 'Bangun Datar',
                'description' => 'Mempelajari berbagai bangun datar dan sifat-sifatnya',
                'content' => "Bangun datar adalah bentuk geometri dua dimensi (panjang dan lebar) seperti persegi, persegi panjang, segitiga, dan lingkaran.\n\nSetiap bangun memiliki sifat unik: jumlah sudut, kesamaan sisi, dan simetri. Memahami sifat ini memudahkan perhitungan luas/keliling.",
                'order' => 1,
            ],
            [
                'module_id' => 5,
                'title' => 'Luas dan Keliling',
                'description' => 'Menghitung luas dan keliling berbagai bangun datar',
                'content' => "Luas mengukur seberapa besar permukaan bangun, keliling mengukur panjang tepi keseluruhan. Rumus berbeda untuk tiap bangun: persegi (s², 4s), persegi panjang (p×l, 2(p+l)), segitiga (½ alas×tinggi), lingkaran (πr², 2πr).\n\nSertakan satuan: cm² untuk luas, cm untuk keliling.",
                'order' => 2,
            ],
            [
                'module_id' => 5,
                'title' => 'Bangun Ruang',
                'description' => 'Mempelajari bentuk tiga dimensi dan propertinya',
                'content' => "Bangun ruang memiliki tiga dimensi: panjang, lebar, tinggi. Contoh: kubus, balok, prisma, tabung.\n\nVolume mengukur kapasitas (ruang yang diisi), luas permukaan mengukur total area sisi. Contoh volume kubus: s³; volume balok: p×l×t.",
                'order' => 3,
            ],

            // Module 6: Statistika
            [
                'module_id' => 6,
                'title' => 'Pengumpulan dan Penyajian Data',
                'description' => 'Cara mengumpulkan dan menyajikan data dengan benar',
                'content' => "Data dikumpulkan melalui observasi atau survei, lalu disajikan agar mudah dibaca: tabel frekuensi, diagram batang, diagram garis, diagram lingkaran.\n\nPilih bentuk sesuai tujuan: diagram garis untuk tren waktu, batang untuk perbandingan kategori, lingkaran untuk proporsi.",
                'order' => 1,
            ],
            [
                'module_id' => 6,
                'title' => 'Ukuran Pemusatan Data',
                'description' => 'Belajar mean, median, modus, dan kuartil',
                'content' => "Ukuran pemusatan merangkum data dengan satu nilai perwakilan: mean (rata-rata), median (nilai tengah), modus (nilai paling sering), serta kuartil untuk membagi data menjadi empat bagian.\n\nContoh: data 2, 4, 4, 5, 9 memiliki mean 4,8; median 4; modus 4.",
                'order' => 2,
            ],
        ];

        foreach ($lessons as $lesson) {
            DB::table('lessons')->insert([
                'module_id' => $lesson['module_id'],
                'title' => $lesson['title'],
                'description' => $lesson['description'],
                'content' => $lesson['content'],
                'order' => $lesson['order'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        $this->command->info('Lessons seeded successfully! (' . count($lessons) . ' lessons created)');
    }
}
