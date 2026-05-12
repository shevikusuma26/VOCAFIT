<?php

namespace Database\Seeders;

use App\Models\Update;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UpdateSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@vocafit.ac.id')->first();
        if (!$admin) return;

        $articles = [
            [
                'title'      => 'Tips Olahraga Pagi untuk Mahasiswa: Mulai Hari dengan Energi Penuh',
                'category'   => 'tips',
                'excerpt'    => 'Olahraga pagi terbukti meningkatkan konsentrasi belajar dan produktivitas. Temukan rutinitas terbaik 30 menit sebelum kuliah!',
                'content'    => "Memulai hari dengan olahraga ringan bisa memberikan dampak luar biasa bagi performa akademik dan kesehatan Anda secara keseluruhan.\n\n**Manfaat Olahraga Pagi:**\n- Meningkatkan aliran darah ke otak hingga 30%\n- Melepaskan hormon endorfin yang meningkatkan mood positif\n- Membantu tubuh lebih bugar dan fokus sepanjang hari\n- Membakar kalori lebih efisien\n\n**Rutinitas 30 Menit yang Direkomendasikan:**\n1. **5 menit** pemanasan ringan (jalan di tempat, stretching)\n2. **10 menit** cardio ringan (treadmill VOCAFIT atau lari)\n3. **10 menit** latihan kekuatan dasar (push-up, squat)\n4. **5 menit** pendinginan dan stretching\n\nYuk manfaatkan fasilitas VOCAFIT yang buka mulai jam 06.00! Datang sebelum jam kuliah pertama dimulai dan rasakan bedanya.",
                'is_pinned'  => false,
            ],
            [
                'title'      => 'Program Boxing Baru VOCAFIT: Latihan Intensif untuk Kebugaran Total',
                'category'   => 'pengumuman',
                'excerpt'    => 'VOCAFIT kini membuka kelas Boxing intensif setiap Selasa & Kamis. Dilatih langsung oleh coach berpengalaman dengan sertifikasi nasional!',
                'content'    => "Kami dengan bangga mengumumkan pembukaan program kelas Boxing baru di VOCAFIT! Program ini dirancang khusus untuk melatih kebugaran tubuh secara menyeluruh.\n\n**Jadwal Kelas Boxing:**\n- Selasa & Kamis: 16.00 – 17.30 WIB\n- Kapasitas terbatas: 15 peserta per sesi\n- Lokasi: Studio B, Gedung K1 Lt.2\n\n**Yang Akan Anda Pelajari:**\n- Teknik dasar pukulan jab, cross, hook, dan uppercut\n- Footwork dan defensive movement\n- Kombinasi pukulan untuk kondisi kardiovaskular\n- Latihan speed bag dan heavy bag\n\n**Persyaratan:**\n✅ Member aktif VOCAFIT\n✅ Mengenakan pakaian olahraga dan sepatu\n✅ Booking melalui dashboard member\n\nTempat terbatas! Booking sekarang melalui menu Kelas di dashboard Anda.",
                'is_pinned'  => true,
            ],
            [
                'title'      => 'Nutrisi Pre-Workout: Apa yang Harus Dimakan Sebelum Latihan?',
                'category'   => 'tips',
                'excerpt'    => 'Asupan nutrisi yang tepat sebelum latihan dapat meningkatkan performa hingga 20%. Simak panduan lengkapnya!',
                'content'    => "Banyak orang masih bingung soal apa yang harus dikonsumsi sebelum berolahraga. Nutrisi pre-workout yang tepat adalah kunci untuk memaksimalkan performa dan hasil latihan.\n\n**Waktu Ideal Makan Sebelum Latihan:**\n- 2-3 jam sebelum: Makanan lengkap (karbohidrat + protein + lemak sehat)\n- 30-60 menit sebelum: Camilan ringan berenergi\n\n**Pilihan Makanan Terbaik:**\n🍌 **Pisang** – Karbohidrat cepat + potasium\n🍳 **Telur rebus** – Protein lengkap, mudah dicerna\n🥜 **Selai kacang + roti gandum** – Energi tahan lama\n🥤 **Smoothie buah** – Cepat diserap, menyegarkan\n\n**Yang Harus Dihindari:**\n❌ Makanan tinggi lemak jenuh\n❌ Makanan pedas atau bergas\n❌ Kafein berlebihan\n❌ Perut kosong total\n\nIngin konsultasi lebih lanjut? Tanyakan langsung kepada coach VOCAFIT kami saat sesi kelas!",
                'is_pinned'  => false,
            ],
            [
                'title'      => 'VOCAFIT Kini Hadir dengan Sistem Absensi QR Code Digital!',
                'category'   => 'berita',
                'excerpt'    => 'Mulai bulan ini, absensi masuk gym menggunakan QR Code digital yang aman dan cepat. Tidak perlu antri panjang lagi!',
                'content'    => "VOCAFIT terus berinovasi untuk memberikan pengalaman terbaik bagi semua member. Kami dengan bangga meluncurkan sistem absensi berbasis QR Code digital!\n\n**Cara Menggunakan QR Code:**\n1. Login ke akun VOCAFIT Anda di website\n2. Buka menu **QR Code Saya** di dashboard\n3. Tampilkan QR Code ke petugas di pintu masuk\n4. Petugas scan → Absensi otomatis tercatat!\n\n**Keunggulan Sistem Baru:**\n✅ Proses masuk lebih cepat (< 5 detik)\n✅ Riwayat kehadiran tersimpan otomatis\n✅ Bisa dipantau kapan saja dari dashboard\n✅ Tidak bisa disalahgunakan (token unik per member)\n✅ Data keamanan terenkripsi\n\n**Catatan Penting:**\n- QR Code hanya aktif jika membership masih berlaku\n- Jika membership expired, QR Code otomatis tidak bisa digunakan\n- Hubungi admin jika ada masalah dengan QR Code\n\nNikmati kemudahan teknologi di VOCAFIT! 🚀",
                'is_pinned'  => false,
            ],
            [
                'title'      => 'Panduan Lengkap Latihan Beban untuk Pemula di VOCAFIT',
                'category'   => 'tips',
                'excerpt'    => 'Baru pertama kali latihan beban? Jangan khawatir! Panduan ini akan membantu Anda memulai dengan aman dan efektif.',
                'content'    => "Latihan beban (resistance training) adalah salah satu cara paling efektif untuk membangun kekuatan, membentuk tubuh, dan meningkatkan metabolisme. Berikut panduan untuk pemula:\n\n**Prinsip Dasar yang Harus Dipahami:**\n1. **Progressive Overload** – Tingkatkan beban secara bertahap\n2. **Form Over Weight** – Teknik benar lebih penting dari beban berat\n3. **Rest & Recovery** – Otot tumbuh saat istirahat, bukan saat latihan\n4. **Konsistensi** – Hasil akan terlihat dalam 4-8 minggu latihan rutin\n\n**Program Latihan 3x Seminggu (Full Body):**\n\n**Hari 1 (Senin):**\n- Squat: 3 set × 10 reps\n- Bench Press: 3 set × 10 reps  \n- Bent-over Row: 3 set × 10 reps\n\n**Hari 2 (Rabu):**\n- Deadlift: 3 set × 8 reps\n- Overhead Press: 3 set × 10 reps\n- Lat Pulldown: 3 set × 10 reps\n\n**Hari 3 (Jumat):**\n- Leg Press: 3 set × 12 reps\n- Dumbbell Curl: 3 set × 12 reps\n- Tricep Pushdown: 3 set × 12 reps\n\nSemua peralatan tersedia di VOCAFIT! Tanyakan kepada coach kami untuk demonstrasi teknik yang benar.",
                'is_pinned'  => false,
            ],
            [
                'title'      => 'Event Senam Aerobik Bersama – Peringatan Hari Kesehatan Nasional',
                'category'   => 'event',
                'excerpt'    => 'VOCAFIT mengundang seluruh civitas akademika UNESA untuk mengikuti senam aerobik bersama dalam rangka Hari Kesehatan Nasional!',
                'content'    => "Dalam rangka memperingati Hari Kesehatan Nasional, VOCAFIT mengadakan event senam aerobik bersama yang terbuka untuk seluruh civitas akademika UNESA!\n\n**Detail Event:**\n📅 Tanggal: Sabtu, 15 November 2025\n⏰ Waktu: 07.00 – 09.00 WIB\n📍 Lokasi: Lapangan Depan Gedung K1, UNESA Ketintang\n\n**Siapa yang Bisa Ikut?**\n- Mahasiswa UNESA (semua fakultas)\n- Dosen dan karyawan UNESA\n- Keluarga civitas akademika\n- Masyarakat umum sekitar kampus\n\n**Fasilitas yang Disediakan:**\n✅ Instruktur senam profesional dari VOCAFIT\n✅ Sound system dan musik energik\n✅ Minuman mineral gratis\n✅ Doorprize menarik (member VOCAFIT 1 bulan gratis!)\n\n**Cara Daftar:**\nCukup hadir langsung di lokasi 15 menit sebelum acara dimulai. Tidak diperlukan registrasi online!\n\n**Dress Code:**\nPakaian olahraga nyaman berwarna cerah 🌟\n\nYuk ajak teman-teman dan keluarga untuk hidup sehat bersama VOCAFIT!",
                'is_pinned'  => false,
            ],
            [
                'title'      => 'Cara Memaksimalkan Workout dengan Cardio Zone VOCAFIT',
                'category'   => 'tips',
                'excerpt'    => 'Treadmill, sepeda statis, dan elliptical trainer tersedia di VOCAFIT. Berikut cara memanfaatkannya secara optimal!',
                'content'    => "Zona kardio VOCAFIT dilengkapi dengan berbagai peralatan modern untuk membakar kalori dan meningkatkan kesehatan jantung. Berikut panduan penggunaannya:\n\n**Peralatan Cardio di VOCAFIT:**\n🏃 **Treadmill Pro 3000** – 10 unit\n🚴 **Sepeda Statis** – 8 unit\n⚡ **Elliptical Trainer** – 4 unit\n🏊 **Rowing Machine** – 2 unit\n\n**Program Cardio Rekomendasi:**\n\n**HIIT (High Intensity Interval Training) – 20 Menit:**\n- 5 menit pemanasan (kecepatan rendah)\n- 1 menit sprint → 2 menit recovery (ulangi 4x)\n- 5 menit pendinginan\n\n**Low-Intensity Steady State (LISS) – 45 Menit:**\n- Jogging konstan pada kecepatan 6-8 km/jam\n- Detak jantung target: 65-75% maksimum\n- Cocok untuk pembakar lemak\n\n**Tips Penting:**\n⚠️ Selalu lakukan pemanasan 5 menit sebelum mulai\n⚠️ Jaga hidrasi – minum air setiap 15 menit\n⚠️ Monitor detak jantung dengan fitur di treadmill\n\nSemua peralatan cardio VOCAFIT telah dikalibrasi dan rutin diservis setiap minggu.",
                'is_pinned'  => false,
            ],
            [
                'title'      => 'Pembaruan Jam Operasional VOCAFIT – Semester Ganjil 2025/2026',
                'category'   => 'pengumuman',
                'excerpt'    => 'VOCAFIT menyesuaikan jam operasional dengan kalender akademik UNESA. Cek jadwal terbaru di sini!',
                'content'    => "Seiring dimulainya Semester Ganjil Tahun Akademik 2025/2026, VOCAFIT menyesuaikan jam operasional agar lebih sesuai dengan aktivitas akademik civitas UNESA.\n\n**Jam Operasional Terbaru:**\n\n| Hari | Jam Buka | Jam Tutup |\n|------|----------|----------|\n| Senin – Jumat | 05.30 | 21.00 |\n| Sabtu | 07.00 | 17.00 |\n| Minggu | Tutup | – |\n\n**Perubahan yang Berlaku:**\n- Jam buka Senin–Jumat dipercepat menjadi 05.30 WIB\n- Kelas pagi tersedia mulai 06.00 WIB\n- Hari Libur Nasional: VOCAFIT TUTUP\n\n**Lokasi:**\nGedung K1 Lantai 1 & 2, Kampus Vokasi UNESA Ketintang\nJl. Prof. Moch Yamin, Ketintang, Kec. Gayungan, Surabaya 60231\n\n**Kontak:**\n📱 WhatsApp: 085385561496\n📧 Email: vocafit.vokasi@unesa.ac.id\n📸 Instagram: @vocafit_unesa\n\nTerima kasih atas kepercayaan Anda kepada VOCAFIT!",
                'is_pinned'  => false,
            ],
            [
                'title'      => 'Manfaat Stretching Setelah Latihan yang Sering Diabaikan',
                'category'   => 'tips',
                'excerpt'    => 'Stretching pasca-latihan sama pentingnya dengan latihan itu sendiri. Ketahui manfaat dan cara melakukannya dengan benar!',
                'content'    => "Banyak orang langsung pulang setelah selesai berolahraga tanpa melakukan pendinginan dan stretching. Padahal, fase ini sangat penting untuk pemulihan dan mencegah cedera!\n\n**Mengapa Stretching Penting?**\n1. Mengurangi rasa nyeri otot keesokan hari (DOMS)\n2. Meningkatkan fleksibilitas jangka panjang\n3. Memperlancar sirkulasi darah ke otot yang lelah\n4. Mengembalikan detak jantung ke normal secara bertahap\n5. Mencegah kram dan cedera akibat otot tegang\n\n**Rutinitas Stretching 10 Menit Pasca-Latihan:**\n\n**Upper Body:**\n- Shoulder cross stretch (30 detik per sisi)\n- Neck tilt stretch (30 detik per sisi)\n- Tricep overhead stretch (30 detik per sisi)\n\n**Lower Body:**\n- Standing quad stretch (30 detik per kaki)\n- Hamstring stretch berbaring (30 detik per kaki)\n- Calf stretch di dinding (30 detik per kaki)\n- Hip flexor lunge stretch (30 detik per sisi)\n\n**Core:**\n- Child's pose (1 menit)\n- Cat-cow stretch (10 repetisi)\n\nLantai stretching tersedia di area Free Weight VOCAFIT. Lengkap dengan matras yoga gratis untuk semua member!",
                'is_pinned'  => false,
            ],
        ];

        foreach ($articles as $article) {
            Update::updateOrCreate(
                ['slug' => Str::slug($article['title']) . '-vocafit'],
                [
                    'author_id'    => $admin->id,
                    'title'        => $article['title'],
                    'slug'         => Str::slug($article['title']) . '-vocafit',
                    'excerpt'      => $article['excerpt'],
                    'content'      => $article['content'],
                    'category'     => $article['category'],
                    'status'       => 'published',
                    'is_pinned'    => $article['is_pinned'],
                    'published_at' => now()->subDays(rand(1, 30)),
                ]
            );
        }

        $this->command->info('✅ 9 artikel Update berhasil dibuat!');
    }
}
