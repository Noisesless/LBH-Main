<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Court;
use App\Models\Gallery;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->seedUsers();
        $this->seedCourts();
        $this->seedArticles();
        $this->seedTeams();
        $this->seedGallery();
    }

    private function seedUsers(): void
    {
        $adminPassword = env('SEED_ADMIN_PASSWORD');
        if (! $adminPassword) {
            if (app()->isProduction()) {
                $this->command?->warn('SEED_ADMIN_PASSWORD tidak diset di .env production; pembuatan akun admin dilewati.');
                return;
            }
            $adminPassword = 'dev-admin-change-me';
        }

        User::firstOrCreate(
            ['username' => env('SEED_ADMIN_USERNAME', 'admin')],
            [
                'name' => 'Administrator',
                'full_name' => 'Administrator',
                'email' => env('SEED_ADMIN_EMAIL', 'admin@lbhpunggawa.sistemdata.id'),
                'role' => 'admin',
                'password' => Hash::make($adminPassword),
            ]
        );

        if ($lawyerPass = env('SEED_LAWYER_PASSWORD', app()->isProduction() ? null : 'dev-lawyer-change-me')) {
            User::firstOrCreate(
                ['username' => 'lawyer1'],
                [
                    'name' => 'Pengacara Senior, S.H.',
                    'full_name' => 'Pengacara Senior, S.H.',
                    'email' => 'lawyer1@lbhpunggawa.sistemdata.id',
                    'role' => 'lawyer',
                    'avatar' => 'uploads/avatars/u2_1766979119_law2.jpg',
                    'password' => Hash::make($lawyerPass),
                ]
            );
        }

        if ($clientPass = env('SEED_CLIENT_PASSWORD', app()->isProduction() ? null : 'dev-client-change-me')) {
            User::firstOrCreate(
                ['username' => 'client1'],
                [
                    'name' => 'Bapak Hartono',
                    'full_name' => 'Bapak Hartono',
                    'email' => 'hartono@example.com',
                    'role' => 'client',
                    'password' => Hash::make($clientPass),
                ]
            );
        }
    }

    private function seedCourts(): void
    {
        $courts = [
            'PN Jakarta Pusat',
            'PN Jakarta Selatan',
            'PA Jakarta Selatan',
            'Niaga Jakarta Pusat',
        ];

        foreach ($courts as $name) {
            Court::firstOrCreate(['name' => $name]);
        }
    }

    private function seedArticles(): void
    {
        if (Article::count() > 0) {
            return;
        }

        $articles = [
            [
                'category' => 'Hukum Pidana',
                'title' => 'Memahami Hak Tersangka dalam Proses Penyidikan Menurut KUHAP',
                'content' => "Setiap warga negara yang ditetapkan sebagai tersangka memiliki hak-hak fundamental yang dijamin oleh Kitab Undang-Undang Hukum Acara Pidana (KUHAP Pasal 50 hingga Pasal 68) serta asas praduga tak bersalah.\n\nBeberapa hak utama yang wajib dipahami masyarakat antara lain: hak untuk segera mendapat pemeriksaan oleh penyidik, hak diberitahukan dengan jelas sangkaan yang dikenakan dengan bahasa yang dimengerti, hak memberikan keterangan secara bebas tanpa tekanan atau paksaan, serta hak memperoleh pendampingan penasihat hukum pada setiap tingkat pemeriksaan.\n\nBagi masyarakat kurang mampu yang menghadapi ancaman pidana tertentu, Pasal 56 KUHAP dan UU No. 16 Tahun 2011 tentang Bantuan Hukum menjamin hak atas pendampingan advokat secara cuma-cuma. LBH Punggawa Keadilan siap mendampingi agar proses hukum berjalan objektif dan adil.",
                'image' => 'artikel/artikel-pidana.jpg',
                'published_at' => '2026-10-05',
            ],
            [
                'category' => 'Penyelesaian Sengketa',
                'title' => 'Menyelesaikan Sengketa Waris Secara Damai Melalui Mediasi',
                'content' => "Konflik pembagian harta warisan seringkali memicu keretakan hubungan keluarga jika langsung ditempuh melalui gugatan litigasi yang panjang. Jalur non-litigasi melalui musyawarah dan mediasi merupakan solusi yang lebih cepat, hemat biaya, serta menjaga keutuhan silaturahmi.\n\nDalam sistem hukum Indonesia, penyelesaian waris dapat merujuk pada KUH Perdata, Kompilasi Hukum Islam (KHI), maupun hukum adat setempat sesuai kesepakatan para ahli waris. Hasil kesepakatan pembagian harta bersama sebaiknya dituangkan ke dalam akta kesepakatan damai atau akta notaris agar memiliki kekuatan hukum mengikat dan mencegah sengketa berulang.\n\nApabila keluarga membutuhkan pihak ketiga yang netral untuk memfasilitasi negosiasi maupun menyusun draf perjanjian pembagian waris, tim mediator dan advokat LBH Punggawa Keadilan dapat mendampingi secara profesional.",
                'image' => '43d381da0b5c54bc3719ab5de058d2fb.jpg',
                'published_at' => '2026-10-02',
            ],
            [
                'category' => 'Hukum Ketenagakerjaan',
                'title' => 'Langkah Hukum Pekerja Saat Menghadapi PHK Sepihak',
                'content' => "Pemutusan Hubungan Kerja (PHK) yang dilakukan secara sepihak tanpa alasan sah, surat pemberitahuan resmi, maupun pemenuhan hak kompensasi bertentangan dengan UU Ketenagakerjaan beserta perubahan dalam UU Cipta Kerja dan PP No. 35 Tahun 2021.\n\nPekerja yang mengalami PHK sepihak disarankan melakukan langkah terstruktur: pertama, mengumpulkan seluruh bukti hubungan kerja (perjanjian kerja, slip gaji, absensi, dan surat PHK); kedua, menempuh perundingan bipartit dengan perusahaan secara tertulis; ketiga, mengajukan pencatatan perselisihan ke Dinas Ketenagakerjaan (Disnaker) untuk mediasi tripartit.\n\nJika mediasi tidak mencapai kesepakatan, pekerja berhak mengajukan gugatan ke Pengadilan Hubungan Industrial (PHI) guna menuntut uang pesangon, uang penghargaan masa kerja, dan uang penggantian hak sesuai ketentuan perundang-undangan.",
                'image' => 'artikel/artikel-ketenagakerjaan.jpg',
                'published_at' => '2026-09-28',
            ],
            [
                'category' => 'Hukum Bisnis',
                'title' => 'Pentingnya Perjanjian Kerahasiaan (NDA) dalam Kerja Sama Usaha',
                'content' => "Dalam setiap kemitraan bisnis, pembukaan data keuangan, daftar klien, strategi pemasaran, hingga formula produk mengandung risiko kebocoran apabila tidak dilindungi kontrak yang memadai. Non-Disclosure Agreement (NDA) atau Perjanjian Kerahasiaan menjadi instrumen hukum preventif pertama untuk menjaga informasi strategis tersebut.\n\nBerdasarkan UU No. 30 Tahun 2000 tentang Rahasia Dagang serta asas kebebasan berkontrak (Pasal 1338 KUH Perdata), NDA yang baik wajib merumuskan secara tegas batasan informasi rahasia, jangka waktu kewajiban kerahasiaan, pengecualian yang sah, serta sanksi ganti rugi bila terjadi wanprestasi.\n\nLBH Punggawa Keadilan melayani penyusunan dan peninjauan kontrak kerja sama usaha serta NDA bagi pelaku UMKM maupun badan usaha agar terhindar dari sengketa komersial di kemudian hari.",
                'image' => 'artikel/artikel-bisnis.jpg',
                'published_at' => '2026-09-24',
            ],
            [
                'category' => 'Hukum Keluarga',
                'title' => 'Prosedur Perceraian, Mediasi Wajib, dan Hak Asuh Anak',
                'content' => "Pengajuan gugatan atau permohonan perceraian di Indonesia diajukan melalui Pengadilan Agama bagi pasangan beragama Islam dan Pengadilan Negeri bagi pasangan non-Muslim sesuai domisili yang ditentukan peraturan perundang-undangan.\n\nSesuai PERMA No. 1 Tahun 2016, setiap perkara perceraian wajib menempuh tahapan mediasi terlebih dahulu sebelum memasuki pemeriksaan pokok perkara. Dalam hal terjadi perceraian yang melibatkan anak di bawah umur, penetapan hak asuh (hadhanah) dan nafkah anak tetap mengedepankan prinsip kepentingan terbaik bagi anak sesuai UU Perlindungan Anak.\n\nMelalui layanan gugatan perceraian dan konseling keluarga, LBH Punggawa Keadilan memberikan pendampingan hukum yang berempati, tertib administrasi, dan fokus pada perlindungan hak perempuan serta anak.",
                'image' => 'WhatsApp Image 2026-08-21 at 17.03.20.jpeg',
                'published_at' => '2026-09-20',
            ],
            [
                'category' => 'Hukum Agraria',
                'title' => 'Sengketa Tanah & Agraria: Memahami SHM vs HGU',
                'content' => "Persoalan pertanahan dan tumpang tindih lahan masih menjadi salah satu sengketa paling banyak dihadapi masyarakat di daerah pedesaan maupun kawasan perkebunan. Pemahaman perbedaan status hak atas tanah berdasarkan UU Pokok Agraria (UUPA No. 5 Tahun 1960) sangat penting sebelum mengambil langkah hukum.\n\nSertifikat Hak Milik (SHM) merupakan hak turun-temurun, terkuat, dan terpenuh yang dapat dimiliki warga negara Indonesia tanpa batas waktu. Sebaliknya, Hak Guna Usaha (HGU) bersifat sementara dan diberikan oleh negara untuk usaha pertanian, perikanan, atau peternakan dengan jangka waktu tertentu yang wajib diperbarui.\n\nLBH Punggawa Keadilan memberikan pendampingan advokasi agraria dan sumber daya alam, mulai dari penelusuran riwayat tanah di BPN, mediasi dengan pihak perusahaan atau instansi, hingga pembelaan di pengadilan demi kepastian hak masyarakat.",
                'image' => 'galeri/WhatsApp Image 2026-09-21 at 19.12.05 (2).jpeg',
                'published_at' => '2026-09-15',
            ],
        ];

        foreach ($articles as $article) {
            Article::create($article);
        }
    }

    private function seedTeams(): void
    {
        if (Team::count() > 0) {
            return;
        }

        $teams = [
            ['name' => 'Irawansyah', 'position' => 'Dewan Pembina', 'region' => 'Prov. Sumsel & Lampung', 'image' => 'tim/tim9.jpeg'],
            ['name' => 'Nur Susanto', 'position' => 'Regional Manager', 'region' => 'Prov. Sumatera Selatan', 'image' => 'tim/tim 7.jpeg'],
            ['name' => 'Nur Susanto', 'position' => 'Regional Manager', 'region' => 'Prov. Lampung', 'image' => 'tim/tim0.jpeg'],
            ['name' => 'Angga Endarko', 'position' => 'Sekretaris', 'region' => 'DPD Sumatera Selatan', 'image' => 'tim/tim3.jpeg'],
            ['name' => 'Benny Hartawan, S.E, M.M', 'position' => 'Bendahara', 'region' => 'DPD Sumatera Selatan', 'image' => 'tim/tim1.jpeg'],
            ['name' => 'Junaidi', 'position' => 'Sekretaris', 'region' => 'Korwil II OKU Raya', 'image' => 'tim/tim10.jpeg'],
            ['name' => 'Agus Suherman', 'position' => 'Bendahara', 'region' => 'Korwil II OKU Raya', 'image' => 'tim/tim4.jpeg'],
            ['name' => 'Hendra Yulianto, S.H, M.H', 'position' => 'Divisi Litigasi', 'region' => '', 'image' => 'tim/tim.jpeg'],
            ['name' => 'Torik Musadat', 'position' => 'Divisi Non Litigasi', 'region' => '', 'image' => 'tim/tim6.jpeg'],
            ['name' => 'Wengky Fernando', 'position' => 'Divisi Humas', 'region' => '', 'image' => 'tim/tim5.jpeg'],
        ];

        foreach ($teams as $index => $team) {
            Team::create([...$team, 'sort_order' => $index + 1]);
        }
    }

    private function seedGallery(): void
    {
        if (Gallery::count() > 0) {
            return;
        }

        $gallery = [
            ['image' => 'galeri/WhatsApp Image 2026-09-21 at 19.12.05 (2).jpeg', 'css_class' => 'md:col-span-2 md:row-span-2'],
            ['image' => 'galeri/WhatsApp Image 2026-08-21 at 17.03.20 (1).jpeg', 'css_class' => ''],
            ['image' => 'galeri/WhatsApp Image 2026-09-21 at 19.12.05 (1).jpeg', 'css_class' => ''],
            ['image' => 'galeri/WhatsApp Image 2026-08-21 at 17.03.20 (2).jpeg', 'css_class' => ''],
            ['image' => 'WhatsApp Image 2026-08-21 at 17.03.20.jpeg', 'css_class' => ''],
        ];

        foreach ($gallery as $index => $item) {
            Gallery::create([...$item, 'sort_order' => $index + 1]);
        }
    }
}
