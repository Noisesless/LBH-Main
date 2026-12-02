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
                'title' => 'Memahami Hak Tersangka dalam Proses Penyidikan',
                'content' => 'Setiap warga negara yang ditetapkan sebagai tersangka memiliki hak-hak fundamental yang dijamin oleh KUHAP Pasal 50-68. Di antaranya adalah hak untuk segera diperiksa, hak mendapatkan bantuan hukum sejak tahap penyelidikan, hak untuk diberitahukan dakwaan, dan hak untuk tidak dipaksa mengakui kesalahan. Pemahaman terhadap hak-hak ini sangat penting agar proses peradilan berjalan adil dan berkeadilan bagi semua pihak.',
                'image' => 'uploads/team_6ab8ce59734491.10375775.png',
                'published_at' => '2026-09-20',
            ],
            [
                'category' => 'Hukum Perdata',
                'title' => 'Cara Menyelesaikan Sengketa Waris Tanpa Pengadilan',
                'content' => 'Mediasi keluarga seringkali menjadi jalan keluar terbaik untuk menghindari konflik berkepanjangan dalam pembagian harta warisan. Berdasarkan KUH Perdata dan Kompilasi Hukum Islam, pembagian waris dapat dilakukan secara musyawarah kekeluargaan yang kemudian dituangkan dalam akta notaris. Langkah ini jauh lebih hemat biaya, waktu, dan menjaga hubungan silaturahmi antar anggota keluarga.',
                'image' => 'Clover Leaf.avif',
                'published_at' => '2026-09-18',
            ],
            [
                'category' => 'Hukum Ketenagakerjaan',
                'title' => 'Langkah Hukum Jika Terkena PHK Sepihak',
                'content' => 'Pemutusan Hubungan Kerja (PHK) sepihak oleh perusahaan tanpa alasan yang sah merupakan pelanggaran UU Cipta Kerja dan PP No. 35 Tahun 2021. Pekerja yang menjadi korban PHK sepihak berhak menempuh jalur bipartit, mediasi Disnaker, hingga gugatan ke Pengadilan Hubungan Industrial (PHI). Hak pesangon, uang penghargaan masa kerja, dan uang penggantian hak wajib dibayarkan sesuai ketentuan yang berlaku.',
                'image' => 'vector-justice-lawyer-logo-and-symbols-template-icons-app.jpg',
                'published_at' => '2026-09-15',
            ],
            [
                'category' => 'Hukum Bisnis',
                'title' => 'Pentingnya Perjanjian Kerahasiaan (NDA) dalam Bisnis',
                'content' => 'Non-Disclosure Agreement (NDA) adalah instrumen hukum vital untuk melindungi rahasia dagang, formula bisnis, dan informasi strategis perusahaan. Berdasarkan UU No. 30 Tahun 2000 tentang Rahasia Dagang, pemilik informasi memiliki hak eksklusif untuk menggunakan sendiri atau memberikan lisensi kepada pihak lain. NDA yang disusun dengan baik menjadi tameng hukum pertama dalam setiap kolaborasi bisnis.',
                'image' => 'law2.jpg',
                'published_at' => '2026-09-12',
            ],
            [
                'category' => 'Hukum Keluarga',
                'title' => 'Prosedur Perceraian dan Hak Asuh Anak di Indonesia',
                'content' => 'Perceraian di Indonesia dapat dilakukan melalui Pengadilan Agama (bagi Muslim) atau Pengadilan Negeri (bagi non-Muslim). Proses dimulai dari pengajuan gugatan, mediasi wajib oleh hakim mediator, persidangan, hingga putusan hakim. Dalam hal hak asuh anak di bawah umur, pengadilan umumnya memberikan hak hadhanah kepada ibu dengan tetap mempertimbangkan kepentingan terbaik anak sesuai UU Perlindungan Anak.',
                'image' => '43d381da0b5c54bc3719ab5de058d2fb.jpg',
                'published_at' => '2026-09-10',
            ],
            [
                'category' => 'Hukum Agraria',
                'title' => 'Sengketa Tanah: Memahami Sertifikat Hak Milik vs HGU',
                'content' => 'Sertifikat Hak Milik (SHM) merupakan bukti kepemilikan tanah terkuat di Indonesia berdasarkan UUPA. Berbeda dengan Hak Guna Usaha (HGU) yang bersifat sementara dan diberikan untuk keperluan pertanian atau perkebunan. Banyak sengketa tanah muncul akibat tumpang tindih SHM dan HGU, terutama di daerah perkebunan. Penyelesaian sengketa ini memerlukan pendekatan hukum yang komprehensif melalui BPN, mediasi, atau litigasi.',
                'image' => 'Clover Leaf.avif',
                'published_at' => '2026-09-08',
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
