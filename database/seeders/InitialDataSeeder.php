<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Pengguna Tambahan (Dosen & Koordinator)
        $penggunas = [
            [
                'politala_id' => 'DOS001',
                'nama'        => 'Dr. H. Ahmad, M.Kom',
                'email'       => 'ahmad@politala.ac.id',
                'role'        => 'dosen',
                'password'    => 'dosen123456',
            ],
            [
                'politala_id' => 'KOR001',
                'nama'        => 'Siti Rahmah, S.T., M.Cs',
                'email'       => 'koorprodi@politala.ac.id',
                'role'        => 'koordinator',
                'password'    => 'koor123456',
            ],
        ];

        foreach ($penggunas as $p) {
            DB::table('pengguna')->updateOrInsert(
                ['email' => $p['email']],
                $p
            );
        }

        // Hapus minat yang tidak ada di gambar (obsolete)
        $obsoleteNames = [
            'Web Development',
            'Mobile Development',
            'AI & Data Science',
            'UI/UX Design',
            'Cyber Security',
            'Robotika & IoT'
        ];
        $obsoleteIds = DB::table('minat')->whereIn('nama', $obsoleteNames)->pluck('id_Minat');
        if ($obsoleteIds->isNotEmpty()) {
            DB::table('skill')->whereIn('id_minat', $obsoleteIds)->delete();
            DB::table('rekomendasi')->whereIn('id_minat', $obsoleteIds)->delete();
            DB::table('minat')->whereIn('id_Minat', $obsoleteIds)->delete();
        }

        // Pemetaan perubahan nama lama ke nama baru yang persis di gambar
        $renameMap = [
            'Mobile App Development'              => 'Mobile App Development (Android/iOS)',
            'UI/UX Product Design'                => 'UI/UX & Product Design',
            'Desain Grafis & Ilustrasi'           => 'Desain Grafis & Ilustrasi (Poster / Branding)',
            'Content Creator & Media Sosial'      => 'Content Creator & Media Sosial (Reels/TikTok)',
            'Competitive Programming & Algoritma' => 'Competitive Programming & Algoritma (ICPC / LeetCode)',
            'Data Science & Data Analytics'       => 'Data Science & Data Analytics (Data Mining)',
            'Jaringan Komputer & Sistem Admin'    => 'Jaringan Komputer & System Admin',
            'Kewirausahaan & Digital Business'    => 'Kewirausahaan & Digital Business (Jualan, E-Commerce, Toko Online & Jasa)',
            'Debat & Bahasa Asing'                => 'Debat & Bahasa Asing (English Debate / Speech / NUDC)',
            'Seni Musik & Menyanyi'               => 'Seni Musik & Menyanyi (Solo/Vocal Group)',
            'Seni Tari (Traditional & Modern)'    => 'Seni Tari (Tradisional & Modern)',
            'Keagamaan, MTQ & Seni Hadry'         => 'Keagamaan, MTQ & Seni Habsyi (Tilawah, Tartil, Syarhil, Habsyi & Dakwah)',
            'E-Sport'                             => 'E-Sport (Mobile Legends, PUBG, Valorant)',
            'Olahraga Otak & Bridge'              => 'Olahraga Otak & Bridge (Bridge / Catur Lanjutan)',
            'Olahraga & Atletik'                  => 'Olahraga & Atletik (Futsal, Badminton, Basket, dll)',
        ];

        foreach ($renameMap as $old => $new) {
            DB::table('minat')->where('nama', $old)->update(['nama' => $new]);
        }

        // 2. Data Lengkap 30 Minat & Masing-Masing TEPAT 3 Skill Terkait Sesuai Sistem
        $minatSkillMap = [
            'Web Frontend Development' => [
                'deskripsi' => 'Pengembangan antarmuka visual website modern, responsif, dan interaktif.',
                'skills' => ['HTML5 & CSS3', 'JavaScript ES6+', 'React.js / Vue.js']
            ],
            'Web Backend & Cloud Development' => [
                'deskripsi' => 'Pengembangan logika server, database, arsitektur API, dan komputasi awan.',
                'skills' => ['PHP & Laravel', 'Node.js / Express', 'MySQL / PostgreSQL']
            ],
            'Mobile App Development (Android/iOS)' => [
                'deskripsi' => 'Pembuatan aplikasi mobile Android dan iOS berbasis multiplatform maupun natif.',
                'skills' => ['Flutter & Dart', 'React Native', 'Kotlin Android']
            ],
            'UI/UX & Product Design' => [
                'deskripsi' => 'Perancangan pengalaman pengguna, riset kebutuhan user, dan pembuatan prototype interaktif.',
                'skills' => ['Figma / Adobe XD', 'Wireframing & Prototyping', 'User Research & Usability Testing']
            ],
            'Desain Grafis & Ilustrasi (Poster / Branding)' => [
                'deskripsi' => 'Kreativitas visual, pembuatan aset grafis, poster, branding, dan ilustrasi digital.',
                'skills' => ['Adobe Illustrator / CorelDraw', 'Adobe Photoshop', 'Vector Art & Digital Illustration']
            ],
            'Videografi, Video Editing & Animasi' => [
                'deskripsi' => 'Produksi video, sinematografi, motion graphics, dan animasi 2D/3D.',
                'skills' => ['Adobe Premiere Pro', 'Adobe After Effects', 'Cinematography & Storyboarding']
            ],
            'Fotografi & Jurnalistik Konten' => [
                'deskripsi' => 'Teknik pengambilan foto jurnalistik, editorial, pemrosesan foto, dan penulisan berita.',
                'skills' => ['Komposisi & Manual Camera Control', 'Adobe Lightroom', 'Photojournalism Ethics']
            ],
            'Content Creator & Media Sosial (Reels/TikTok)' => [
                'deskripsi' => 'Penyusunan strategi konten digital, copy-writing, optimasi engagement medsos, dan personal branding.',
                'skills' => ['Copywriting & Storytelling', 'Social Media Strategy & Analytics', 'Short-form Video Creation (Reels/TikTok)']
            ],
            'Competitive Programming & Algoritma (ICPC / LeetCode)' => [
                'deskripsi' => 'Pemecahan masalah matematika/logika komputasi secara efisien dengan struktur data lanjutan.',
                'skills' => ['C++ / Java Programming', 'Struktur Data Kompleks (Graph/Tree)', 'Dynamic Programming & Algorithm']
            ],
            'Artificial Intelligence & Machine Learning' => [
                'deskripsi' => 'Pemodelan kecerdasan buatan, pelatihan model deep learning, dan computer vision.',
                'skills' => ['Python Machine Learning', 'TensorFlow / PyTorch', 'Computer Vision (OpenCV)']
            ],
            'Data Science & Data Analytics (Data Mining)' => [
                'deskripsi' => 'Pengolahan big data, analisis statistik, eksplorasi data, dan visualisasi dashboard analitik.',
                'skills' => ['SQL Query & Database Warehousing', 'Python Pandas & NumPy', 'Tableau / Power BI']
            ],
            'Cyber Security (Hacking & CTF)' => [
                'deskripsi' => 'Keamanan sistem komputer, analisis kerentanan, forensik digital, dan kompetisi Capture The Flag.',
                'skills' => ['Web Penetration Testing', 'Linux Terminal & Bash Scripting', 'Cryptography & Reverse Engineering']
            ],
            'Jaringan Komputer & System Admin' => [
                'deskripsi' => 'Konfigurasi infrastruktur jaringan LAN/WAN, routing, switching, dan administrasi server.',
                'skills' => ['Cisco CCNA Fundamentals', 'MikroTik RouterOS', 'Linux Server Administration']
            ],
            'Internet of Things (IoT) & Smart Device' => [
                'deskripsi' => 'Perancangan perangkat pintar terhubung internet dengan sensor dan mikrokontroler.',
                'skills' => ['ESP32 / ESP8266 Programming', 'Raspberry Pi', 'Sensor & MQTT Protocols']
            ],
            'Robotika, Drone & Otomasi Cerdas (KRI)' => [
                'deskripsi' => 'Rancang bangun sistem robot otonom, kendali motor presisi, drone, dan mekanika cerdas.',
                'skills' => ['C/C++ Embedded Control', 'Robot Operating System (ROS)', 'Kinematika Robotika & CAD']
            ],
            'DevOps & MLOps Infrastructure' => [
                'deskripsi' => 'Otomasi deployment software (CI/CD), pipeline machine learning, dan skalabilitas infrastruktur.',
                'skills' => ['Git & GitHub Actions (CI/CD)', 'Docker Containerization', 'Kubernetes & Server Monitoring']
            ],
            'Game Development & Design' => [
                'deskripsi' => 'Pembuatan gameplay, mekanika game, leveling design, dan pemrograman interaktif 2D/3D.',
                'skills' => ['Unity Engine & C#', 'Godot Engine', 'Game Physics & Level Design']
            ],
            'ICT Business Plan & Product Management' => [
                'deskripsi' => 'Penyusunan proposal bisnis teknologi, analisis pasar, perancangan MVP, dan monetisasi produk.',
                'skills' => ['Business Model Canvas (BMC)', 'Pitch Deck Presentation', 'Product Roadmap & MVP Planning']
            ],
            'Kewirausahaan & Digital Business (Jualan, E-Commerce, Toko Online & Jasa)' => [
                'deskripsi' => 'Pengembangan usaha rintisan (startup), strategi pemasaran digital, dan eksekusi jualan online.',
                'skills' => ['Digital Marketing & Ads', 'E-Commerce Management', 'Sales Strategy & Bookkeeping']
            ],
            'Karya Tulis Ilmiah & PKM Riset' => [
                'deskripsi' => 'Penulisan karya ilmiah bereputasi, metodologi penelitian empiris, sitasi, dan proposal PKM.',
                'skills' => ['Metodologi Penelitian Ilmiah', 'Manajemen Sitasi (Mendeley/Zotero)', 'Penulisan Format Proposal PKM']
            ],
            'Debat & Bahasa Asing (English Debate / Speech / NUDC)' => [
                'deskripsi' => 'Retorika argumen kritis, logika persuasi, debat kompetitif, dan penguasaan bahasa internasional.',
                'skills' => ['English Debate (Parliamentary Style)', 'Critical Thinking & Rebuttal', 'Argument Building (PEEL/AEL)']
            ],
            'Public Speaking (MC, Moderator, Presenter)' => [
                'deskripsi' => 'Keterampilan berbicara di depan publik, pemandu acara (MC), moderator seminar, dan presentasi formal.',
                'skills' => ['Vocal Coaching & Artikulasi', 'Stage Presence & Body Language', 'Cue Card & Rundown Management']
            ],
            'Seni Peran, Monolog & Stand Up Comedy' => [
                'deskripsi' => 'Eksplorasi karakter, komedi panggung tunggal, penulisan materi satir, dan monolog teater.',
                'skills' => ['Ekspresi & Olah Rasa Karakter', 'Penulisan Materi Stand Up', 'Penguasaan Panggung & Vokal']
            ],
            'Seni Musik & Menyanyi (Solo/Vocal Group)' => [
                'deskripsi' => 'Keterampilan vokal solo/paduan suara, aransemen musik, dan permainan instrumen musik.',
                'skills' => ['Teknik Vokal & Pitch Control', 'Penguasaan Alat Musik (Gitar/Keyboard)', 'Aransemen & Harmoni']
            ],
            'Seni Tari (Tradisional & Modern)' => [
                'deskripsi' => 'Penguasaan koreografi tari nusantara/tradisional daerah maupun tari modern/kontemporer.',
                'skills' => ['Wiraga (Ketepatan Gerak Tubuh)', 'Wirama (Ketukan & Tempo Musik)', 'Wirasa (Penghayatan Ekspresi Tari)']
            ],
            'Sastra (Baca/Cipta Puisi & Cerpen)' => [
                'deskripsi' => 'Penulisan karya sastra kreatif, deklamasi puisi, pembacaan prosa, dan interpretasi naskah.',
                'skills' => ['Diksi & Metafora Sastra', 'Penulisan Cerpen & Plotting', 'Deklamasi Puisi & Intonasi']
            ],
            'Keagamaan, MTQ & Seni Habsyi (Tilawah, Tartil, Syarhil, Habsyi & Dakwah)' => [
                'deskripsi' => 'Seni baca Al-Qur\'an berlagu (Tilawatil Qur\'an), fahmil qur\'an, syarhil qur\'an, dan kesenian hadrah.',
                'skills' => ['Tajwid & Makhorijul Huruf', 'Lagu Tilawah (Bayyati, Shoba, dll)', 'Syarhil Qur\'an & Pukulan Habsyi']
            ],
            'E-Sport (Mobile Legends, PUBG, Valorant)' => [
                'deskripsi' => 'Permainan game kompetitif berjenjang, komunikasi tim strategi, refleks cepat, dan makro/mikro gameplay.',
                'skills' => ['Game Kompetitif (MLBB/PUBGM/Valorant)', 'Team Communication & Shoutcalling', 'Makro Strategy & Mikro Mechanic']
            ],
            'Olahraga Otak & Bridge (Bridge / Catur Lanjutan)' => [
                'deskripsi' => 'Permainan strategi kartu bridge, catur, dan asah taktik analitis berpikir kritis.',
                'skills' => ['Taktik & Teori Catur (Opening/Endgame)', 'Strategi Kontrak Bridge', 'Kalkulasi Cepat & Probabilitas']
            ],
            'Olahraga & Atletik (Futsal, Badminton, Basket, dll)' => [
                'deskripsi' => 'Kebugaran fisik, cabang olahraga bola (futsal, basket, voli, bulutangkis) dan cabang atletik.',
                'skills' => ['Stamina & Daya Tahan Fisik', 'Kelincahan & Refleks Motorik', 'Kerjasama Tim & Teknik Cabor']
            ],
        ];

        foreach ($minatSkillMap as $namaMinat => $detail) {
            $minatId = DB::table('minat')->where('nama', $namaMinat)->value('id_Minat');
            if (!$minatId) {
                $minatId = DB::table('minat')->insertGetId([
                    'nama'      => $namaMinat,
                    'deskripsi' => $detail['deskripsi'],
                ]);
            } else {
                DB::table('minat')->where('id_Minat', $minatId)->update([
                    'deskripsi' => $detail['deskripsi'],
                ]);
            }

            // Selaraskan skills tepat 3 keahlian per minat
            DB::table('skill')->where('id_minat', $minatId)->delete();

            foreach ($detail['skills'] as $namaSkill) {
                DB::table('skill')->insert([
                    'id_minat' => $minatId,
                    'nama'     => $namaSkill,
                ]);
            }
        }

        // 2.1 Set Kategori Rumpun Bidang Minat
        $kategoriMapping = [
            'Teknologi & Perangkat Lunak' => [
                'Web Frontend Development',
                'Web Backend & Cloud Development',
                'Mobile App Development (Android/iOS)',
                'Competitive Programming & Algoritma (ICPC / LeetCode)',
                'Artificial Intelligence & Machine Learning',
                'Data Science & Data Analytics (Data Mining)',
                'Cyber Security (Hacking & CTF)',
                'Jaringan Komputer & System Admin',
                'Internet of Things (IoT) & Smart Device',
                'Robotika, Drone & Otomasi Cerdas (KRI)',
                'DevOps & MLOps Infrastructure',
                'Game Development & Design',
            ],
            'Desain & Multimedia Kreatif' => [
                'UI/UX & Product Design',
                'Desain Grafis & Ilustrasi (Poster / Branding)',
                'Videografi, Video Editing & Animasi',
                'Fotografi & Jurnalistik Konten',
                'Content Creator & Media Sosial (Reels/TikTok)',
            ],
            'Bisnis & Penalaran Ilmiah' => [
                'ICT Business Plan & Product Management',
                'Kewirausahaan & Digital Business (Jualan, E-Commerce, Toko Online & Jasa)',
                'Karya Tulis Ilmiah & PKM Riset',
                'Debat & Bahasa Asing (English Debate / Speech / NUDC)',
                'Public Speaking (MC, Moderator, Presenter)',
            ],
            'Seni, Olahraga & Bakat Khusus' => [
                'Seni Peran, Monolog & Stand Up Comedy',
                'Seni Musik & Menyanyi (Solo/Vocal Group)',
                'Seni Tari (Tradisional & Modern)',
                'Sastra (Baca/Cipta Puisi & Cerpen)',
                'Keagamaan, MTQ & Seni Habsyi (Tilawah, Tartil, Syarhil, Habsyi & Dakwah)',
                'E-Sport (Mobile Legends, PUBG, Valorant)',
                'Olahraga Otak & Bridge (Bridge / Catur Lanjutan)',
                'Olahraga & Atletik (Futsal, Badminton, Basket, dll)',
            ],
        ];

        foreach ($kategoriMapping as $kat => $minatList) {
            DB::table('minat')->whereIn('nama', $minatList)->update(['kategori' => $kat]);
        }

        // 3. Data Mahasiswa Politala (Format: [Angkatan] + 013010 + [Nomor Urut])
        $mahasiswas = [
            ['nim' => '24013010101', 'nama' => 'Muhammad Rizki Pratama', 'email' => 'rizkipratama@mhs.politala.ac.id'],
            ['nim' => '24013010102', 'nama' => 'Siti Nur Aisyah',         'email' => 'sitinuraisyah@mhs.politala.ac.id'],
            ['nim' => '24013010103', 'nama' => 'Budi Santoso',            'email' => 'budisantoso@mhs.politala.ac.id'],
            ['nim' => '24013010104', 'nama' => 'Dina Mariana',            'email' => 'dinamariana@mhs.politala.ac.id'],
            ['nim' => '24013010105', 'nama' => 'Fajar Nugraha',           'email' => 'fajarnugraha@mhs.politala.ac.id'],
            ['nim' => '24013010106', 'nama' => 'Rina Wijayanti',          'email' => 'rinawijayanti@mhs.politala.ac.id'],
        ];

        foreach ($mahasiswas as $m) {
            DB::table('mahasiswa')->updateOrInsert(
                ['nim' => $m['nim']],
                $m
            );
        }

        // 4. Data Lomba Akademik & Non-Akademik
        $lombas = [
            [
                'nama'            => 'GEMASTIK XIX 2026',
                'tingkat'         => 'Nasional',
                'deskripsi'       => 'Pagelaran Mahasiswa Nasional Bidang Teknologi Informasi dan Komunikasi yang diselenggarakan oleh Puspresnas.',
                'penyelenggara'   => 'Puspresnas / BPTI Kemendikbud',
                'kuota_peserta'   => 15,
                'tanggal_mulai'   => '2026-08-01',
                'tanggal_selesai' => '2026-08-14',
                'jenis_lomba'     => 'Akademik',
            ],
            [
                'nama'            => 'KMIPN VI 2026',
                'tingkat'         => 'Nasional',
                'deskripsi'       => 'Kompetisi Mahasiswa Informatika Politeknik Nasional untuk seluruh mahasiswa politeknik se-Indonesia.',
                'penyelenggara'   => 'Bakorma Politeknik Se-Indonesia',
                'kuota_peserta'   => 12,
                'tanggal_mulai'   => '2026-07-15',
                'tanggal_selesai' => '2026-08-05',
                'jenis_lomba'     => 'Akademik',
            ],
            [
                'nama'            => 'PKM & PIMNAS 39',
                'tingkat'         => 'Nasional',
                'deskripsi'       => 'Program Kreativitas Mahasiswa dalam bidang riset, karya inovatif, dan penerapan iptek.',
                'penyelenggara'   => 'Ditjen Diktiristek',
                'kuota_peserta'   => 30,
                'tanggal_mulai'   => '2026-06-01',
                'tanggal_selesai' => '2026-08-09',
                'jenis_lomba'     => 'Akademik',
            ],
            [
                'nama'            => 'Kontes Robot Indonesia (KRI) 2026',
                'tingkat'         => 'Nasional',
                'deskripsi'       => 'Kompetisi rancang bangun dan rekayasa robotika untuk mahasiswa tingkat nasional.',
                'penyelenggara'   => 'BPTI Kemendikbudristek',
                'kuota_peserta'   => 10,
                'tanggal_mulai'   => '2026-07-20',
                'tanggal_selesai' => '2026-08-21',
                'jenis_lomba'     => 'Akademik',
            ],
        ];

        foreach ($lombas as $l) {
            DB::table('lomba')->updateOrInsert(
                ['nama' => $l['nama']],
                $l
            );
        }

        // 5. Data Aspek Asesmen (Kriteria AHP)
        $aspeks = [
            [
                'nama_aspek'    => 'Minat Mahasiswa',
                'bobot_default' => 40,
                'tipe_aspek'    => 'Minat',
            ],
            [
                'nama_aspek'    => 'Keterampilan / Skill Teknis',
                'bobot_default' => 40,
                'tipe_aspek'    => 'Skill',
            ],
            [
                'nama_aspek'    => 'Peluang & Komitmen (Opportunity)',
                'bobot_default' => 20,
                'tipe_aspek'    => 'Opportunity',
            ],
        ];

        foreach ($aspeks as $a) {
            DB::table('aspek_asesmen')->updateOrInsert(
                ['nama_aspek' => $a['nama_aspek']],
                $a
            );
        }
    }
}
