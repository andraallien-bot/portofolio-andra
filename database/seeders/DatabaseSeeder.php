<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\About;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Contact;
use App\Models\Project;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. USER
        $user = User::create([
            'name' => 'Andra',
            'username' => 'andra08',
            'email' => 'andra@example.com',
            'password' => Hash::make('password123'),
            'photo_profile' => 'andra_profile.jpg',
            'short_bio' => 'Web Developer & Student | Passionate about creating amazing web experiences'
        ]);

        // 2. ABOUT
        About::create([
            'user_id' => $user->id,
            'description' => 'Halo! Saya Andra, seorang web developer yang antusias dalam membangun aplikasi web modern dan responsif. Saya memiliki ketertarikan besar di bidang front-end dan back-end development.',
            'professional_vision' => 'Menjadi full-stack developer profesional yang mampu menciptakan solusi digital inovatif dan berdampak positif bagi masyarakat luas.',
            'mission' => "1. Terus belajar dan mengikuti perkembangan teknologi terbaru\n2. Berbagi pengetahuan melalui blog dan komunitas\n3. Membangun aplikasi yang bermanfaat bagi banyak orang\n4. Menginspirasi generasi muda untuk berkecimpung di dunia IT",
            'location' => 'Tasikmalaya, Jawa Barat, Indonesia',
            'date_of_birth' => '2008-05-08'
        ]);

        // 3. SKILLS (8 data)
        $skills = [
            ['skill_name' => 'HTML5', 'proficiency_level' => '85%', 'category' => 'Frontend'],
            ['skill_name' => 'CSS3', 'proficiency_level' => '80%', 'category' => 'Frontend'],
            ['skill_name' => 'JavaScript', 'proficiency_level' => '75%', 'category' => 'Frontend'],
            ['skill_name' => 'PHP', 'proficiency_level' => '70%', 'category' => 'Backend'],
            ['skill_name' => 'Laravel', 'proficiency_level' => '65%', 'category' => 'Framework'],
            ['skill_name' => 'MySQL', 'proficiency_level' => '70%', 'category' => 'Database'],
            ['skill_name' => 'Bootstrap', 'proficiency_level' => '75%', 'category' => 'Frontend'],
            ['skill_name' => 'Git', 'proficiency_level' => '60%', 'category' => 'Tools'],
        ];
        foreach ($skills as $skill) {
            Skill::create(array_merge($skill, ['user_id' => $user->id]));
        }

        // 4. EXPERIENCES (3 data)
        $experiences = [
            [
                'position_title' => 'Web Developer',
                'organization_name' => 'PT Digital Solusi Indonesia',
                'start_date' => '2023-01-01',
                'end_date' => null,
                'is_current' => true,
                'description' => 'Mengembangkan dan memelihara website perusahaan, berkolaborasi dengan tim desain, melakukan debugging dan optimasi performa website.'
            ],
            [
                'position_title' => 'Intern Web Developer',
                'organization_name' => 'Startup Kreasi Muda',
                'start_date' => '2021-06-01',
                'end_date' => '2022-12-31',
                'is_current' => false,
                'description' => 'Belajar dasar-dasar pengembangan web, membantu tim dalam pembuatan landing page, melakukan testing dan debugging sederhana.'
            ],
            [
                'position_title' => 'Freelance Web Designer',
                'organization_name' => 'Upwork',
                'start_date' => '2022-01-01',
                'end_date' => '2023-12-31',
                'is_current' => false,
                'description' => 'Mendesain website responsif untuk berbagai klien, mencapai 15+ proyek selesai dengan rating 4.9/5.'
            ],
        ];
        foreach ($experiences as $exp) {
            Experience::create(array_merge($exp, ['user_id' => $user->id]));
        }

        // 5. CONTACTS (4 publik, 1 private)
        $contacts = [
            ['contact_type' => 'WhatsApp', 'contact_value' => '+62 857-1234-5678', 'is_public' => true],
            ['contact_type' => 'Email', 'contact_value' => 'andra@example.com', 'is_public' => true],
            ['contact_type' => 'LinkedIn', 'contact_value' => 'linkedin.com/in/andra', 'is_public' => true],
            ['contact_type' => 'GitHub', 'contact_value' => 'github.com/andra', 'is_public' => true],
            ['contact_type' => 'Instagram', 'contact_value' => '@andra_private', 'is_public' => false],
        ];
        foreach ($contacts as $contact) {
            Contact::create(array_merge($contact, ['user_id' => $user->id]));
        }

        // 6. PROJECTS (3 data)
        $projects = [
            [
                'project_title' => 'Sistem Informasi Perpustakaan Digital',
                'project_type' => 'Web Application',
                'client_name' => 'SMK Negeri 4 Tasikmalaya',
                'role' => 'Fullstack Developer',
                'start_date' => '2024-01-01',
                'end_date' => '2024-06-30',
                'is_ongoing' => false,
                'description' => 'Aplikasi manajemen perpustakaan digital lengkap dengan fitur peminjaman, pengembalian, katalog buku online, laporan, dan manajemen anggota.',
                'technologies' => 'Laravel, MySQL, Bootstrap, JavaScript',
                'project_url' => 'https://perpustakaan.demo.com',
                'github_url' => 'https://github.com/andra/library-system',
                'thumbnail' => 'project1.jpg'
            ],
            [
                'project_title' => 'Aplikasi Kurir & Tracking Pengiriman',
                'project_type' => 'Delivery App',
                'client_name' => 'PT Logistik Express',
                'role' => 'Backend Developer',
                'start_date' => '2024-07-01',
                'end_date' => null,
                'is_ongoing' => true,
                'description' => 'Sistem tracking pengiriman barang real-time dengan fitur notifikasi WhatsApp, generate invoice otomatis, dan dashboard admin.',
                'technologies' => 'PHP, MySQL, JavaScript, REST API',
                'project_url' => 'https://kurir.demo.com',
                'github_url' => 'https://github.com/andra/courier-tracking',
                'thumbnail' => 'project2.jpg'
            ],
            [
                'project_title' => 'Website Portofolio Pribadi',
                'project_type' => 'Website Portfolio',
                'client_name' => 'Personal Project',
                'role' => 'UI/UX Designer & Developer',
                'start_date' => '2025-01-01',
                'end_date' => '2025-03-15',
                'is_ongoing' => false,
                'description' => 'Website portofolio modern dengan multi page architecture. Menampilkan profil, skills, pengalaman, projects, dan kontak. Fully responsive.',
                'technologies' => 'Laravel, Tailwind CSS, JavaScript, MySQL',
                'project_url' => 'https://andra-portofolio.demo',
                'github_url' => 'https://github.com/andra/portofolio-laravel',
                'thumbnail' => 'project3.jpg'
            ],
        ];
        foreach ($projects as $project) {
            Project::create(array_merge($project, ['user_id' => $user->id]));
        }
    }
}