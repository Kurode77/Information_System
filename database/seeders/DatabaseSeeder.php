<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Clear all tables
        $tables = [
            'users',
            'career_opportunities',
            'internship_programs',
            'internship_registrations',
            'news',
            'newsletter_subscribers',
            'about_page_contents',
            'contact_information',
            'job_applications',
            'site_settings',
            'cache',
            'cache_locks'
        ];

        foreach ($tables as $table) {
            DB::table($table)->truncate();
        }

        // Enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Seed users table
        $this->seedUsers();
        
        // Seed other tables
        $this->seedCareerOpportunities();
        $this->seedInternshipPrograms();
        $this->seedInternshipRegistrations();
        $this->seedNews();
        $this->seedNewsletterSubscribers();
        $this->seedAboutPageContents();
        $this->seedContactInformation();
        $this->seedJobApplications();
        $this->seedSiteSettings();
    }

    private function seedUsers(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@careerhub.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'phone' => '+6281122334455',
                'role' => 'super_admin',
                'is_active' => true,
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@careerhub.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'phone' => '+6281122334466',
                'role' => 'admin',
                'is_active' => true,
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Content Manager',
                'email' => 'content@careerhub.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'phone' => '+6281122334477',
                'role' => 'admin',
                'is_active' => true,
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('users')->insert($users);
    }

    private function seedCareerOpportunities(): void
    {
        $opportunities = [
            [
                'title' => 'Full Stack Developer',
                'company_name' => 'Tech Solutions Inc.',
                'company_email' => 'hr@techsolutions.com',
                'company_phone' => '+62215678901',
                'company_website' => 'https://techsolutions.com',
                'company_logo' => 'logos/tech-solutions.png',
                'type' => 'job',
                'location' => 'Jakarta, Indonesia',
                'work_type' => 'hybrid',
                'employment_type' => 'full_time',
                'description' => 'We are looking for a skilled Full Stack Developer to join our dynamic team. You will be responsible for developing and maintaining web applications using modern technologies.',
                'requirements' => json_encode([
                    'Bachelor\'s degree in Computer Science or related field',
                    '3+ years of experience with Laravel and Vue.js',
                    'Strong knowledge of MySQL and RESTful APIs',
                    'Experience with Git and Agile methodologies'
                ]),
                'benefits' => json_encode([
                    'Competitive salary',
                    'Health insurance',
                    'Flexible working hours',
                    'Professional development allowance'
                ]),
                'salary_range' => 'Rp 12.000.000 - Rp 18.000.000',
                'deadline' => Carbon::now()->addDays(30)->format('Y-m-d'),
                'application_type' => 'internal',
                'external_link' => null,
                'application_fields' => json_encode([
                    'full_name' => 'text',
                    'email' => 'email',
                    'phone' => 'tel',
                    'cover_letter' => 'textarea',
                    'cv' => 'file'
                ]),
                'is_active' => true,
                'is_featured' => true,
                'view_count' => 156,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Marketing Intern',
                'company_name' => 'Digital Marketing Agency',
                'company_email' => 'internship@dma.com',
                'company_phone' => '+62218765432',
                'company_website' => 'https://dma.com',
                'company_logo' => 'logos/dma.png',
                'type' => 'internship',
                'location' => 'Bandung, Indonesia',
                'work_type' => 'remote',
                'employment_type' => 'part_time',
                'description' => 'Great opportunity for marketing students to gain real-world experience in digital marketing campaigns.',
                'requirements' => json_encode([
                    'Currently pursuing Marketing/Communication degree',
                    'Basic knowledge of social media platforms',
                    'Good communication skills',
                    'Willing to learn and adapt'
                ]),
                'benefits' => json_encode([
                    'Monthly stipend',
                    'Certificate upon completion',
                    'Potential job offer',
                    'Mentorship program'
                ]),
                'salary_range' => 'Rp 2.000.000 - Rp 3.000.000',
                'deadline' => Carbon::now()->addDays(15)->format('Y-m-d'),
                'application_type' => 'external',
                'external_link' => 'https://forms.google.com/example',
                'application_fields' => null,
                'is_active' => true,
                'is_featured' => false,
                'view_count' => 89,
                'created_by' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('career_opportunities')->insert($opportunities);
    }

    private function seedInternshipPrograms(): void
    {
        $programs = [
            [
                'title' => 'Software Development Internship',
                'type' => 'internship',
                'company_name' => 'StartUp Tech',
                'company_email' => 'internship@startuptech.com',
                'company_logo' => 'logos/startup-tech.png',
                'description' => 'Hands-on experience in software development projects using cutting-edge technologies.',
                'requirements' => json_encode([
                    'Minimum GPA 3.00',
                    'Basic programming knowledge',
                    'Available for 3 months',
                    'Good teamwork skills'
                ]),
                'duration' => '3 bulan',
                'location' => 'Surabaya, Indonesia',
                'start_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(120)->format('Y-m-d'),
                'registration_deadline' => Carbon::now()->addDays(20)->format('Y-m-d'),
                'quota' => 10,
                'benefits' => json_encode([
                    'Mentorship from senior developers',
                    'Stipend provided',
                    'Certificate of completion',
                    'Networking opportunities'
                ]),
                'status' => 'open',
                'is_active' => true,
                'view_count' => 234,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'MBKM Data Science Program',
                'type' => 'mbkm',
                'company_name' => 'Data Analytics Corp',
                'company_email' => 'mbkm@datacorp.com',
                'company_logo' => 'logos/data-corp.png',
                'description' => 'Merdeka Belajar Kampus Merdeka program focused on data science and machine learning.',
                'requirements' => json_encode([
                    'Semester 5 or above',
                    'Basic statistics knowledge',
                    'Python programming skills',
                    'Available for 1 semester'
                ]),
                'duration' => '1 semester',
                'location' => 'Remote',
                'start_date' => Carbon::now()->addDays(45)->format('Y-m-d'),
                'end_date' => Carbon::now()->addDays(180)->format('Y-m-d'),
                'registration_deadline' => Carbon::now()->addDays(25)->format('Y-m-d'),
                'quota' => 15,
                'benefits' => json_encode([
                    'Academic credits',
                    'Industry certification',
                    'Project-based learning',
                    'Career guidance'
                ]),
                'status' => 'open',
                'is_active' => true,
                'view_count' => 167,
                'created_by' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('internship_programs')->insert($programs);
    }

    private function seedInternshipRegistrations(): void
    {
        $registrations = [
            [
                'internship_program_id' => 1,
                'student_name' => 'Ahmad Fauzi',
                'student_id' => '202151234',
                'email' => 'ahmad.fauzi@student.university.ac.id',
                'phone' => '+6285712345678',
                'department' => 'Computer Science',
                'semester' => '6',
                'gpa' => 3.75,
                'motivation_letter' => 'Saya sangat tertarik dengan program ini karena ingin mengembangkan skill programming saya di lingkungan profesional.',
                'cv_path' => 'cvs/ahmad-fauzi-cv.pdf',
                'portfolio_path' => 'portfolios/ahmad-fauzi-portfolio.pdf',
                'additional_documents' => json_encode(['transcript.pdf', 'certificates.zip']),
                'status' => 'pending',
                'notes' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'internship_program_id' => 2,
                'student_name' => 'Siti Rahayu',
                'student_id' => '202156789',
                'email' => 'siti.rahayu@student.university.ac.id',
                'phone' => '+6285798765432',
                'department' => 'Statistics',
                'semester' => '5',
                'gpa' => 3.60,
                'motivation_letter' => 'Saya ingin menerapkan ilmu statistik yang telah dipelajari dalam proyek data science yang nyata.',
                'cv_path' => 'cvs/siti-rahayu-cv.pdf',
                'portfolio_path' => 'portfolios/siti-rahayu-portfolio.pdf',
                'additional_documents' => json_encode(['transcript.pdf']),
                'status' => 'accepted',
                'notes' => 'Kandidat sangat qualified dengan portfolio yang impressive.',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('internship_registrations')->insert($registrations);
    }

    private function seedNews(): void
    {
        $news = [
            [
                'title' => 'Career Hub Resmi Diluncurkan',
                'slug' => 'career-hub-resmi-diluncurkan',
                'excerpt' => 'Platform Career Hub resmi diluncurkan untuk membantu mahasiswa menemukan peluang karir dan magang.',
                'content' => '<p>Career Hub, platform terbaru yang dirancang khusus untuk membantu mahasiswa dan fresh graduate dalam mencari peluang karir dan magang, akhirnya resmi diluncurkan. Platform ini menawarkan berbagai fitur menarik seperti...</p>',
                'featured_image' => 'news/career-hub-launch.jpg',
                'gallery_images' => json_encode(['news/gallery1.jpg', 'news/gallery2.jpg']),
                'status' => 'published',
                'is_featured' => true,
                'tags' => json_encode(['launch', 'career', 'internship']),
                'meta_title' => 'Career Hub Launch - Platform Karir untuk Mahasiswa',
                'meta_description' => 'Career Hub resmi diluncurkan sebagai platform karir dan magang untuk mahasiswa Indonesia.',
                'view_count' => 345,
                'published_at' => now(),
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Tips Sukses Interview Kerja',
                'slug' => 'tips-sukses-interview-kerja',
                'excerpt' => 'Berikut adalah beberapa tips yang dapat membantu Anda sukses dalam interview kerja.',
                'content' => '<p>Interview kerja merupakan tahap penting dalam proses rekrutmen. Berikut tips untuk sukses...</p>',
                'featured_image' => 'news/interview-tips.jpg',
                'gallery_images' => null,
                'status' => 'published',
                'is_featured' => false,
                'tags' => json_encode(['tips', 'interview', 'career']),
                'meta_title' => 'Tips Sukses Interview Kerja 2024',
                'meta_description' => 'Pelajari tips dan trik untuk sukses dalam interview kerja dengan perusahaan ternama.',
                'view_count' => 189,
                'published_at' => Carbon::now()->subDays(5),
                'created_by' => 2,
                'updated_by' => 1,
                'created_at' => Carbon::now()->subDays(5),
                'updated_at' => Carbon::now()->subDays(2),
            ]
        ];

        DB::table('news')->insert($news);
    }

    private function seedNewsletterSubscribers(): void
    {
        $subscribers = [
            [
                'email' => 'john.doe@email.com',
                'name' => 'John Doe',
                'status' => 'active',
                'subscribed_at' => now(),
                'unsubscribed_at' => null,
                'verification_token' => Str::random(32),
                'is_verified' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'email' => 'sarah.connor@email.com',
                'name' => 'Sarah Connor',
                'status' => 'active',
                'subscribed_at' => Carbon::now()->subDays(10),
                'unsubscribed_at' => null,
                'verification_token' => Str::random(32),
                'is_verified' => true,
                'created_at' => Carbon::now()->subDays(10),
                'updated_at' => Carbon::now()->subDays(10),
            ]
        ];

        DB::table('newsletter_subscribers')->insert($subscribers);
    }

    private function seedAboutPageContents(): void
    {
        $contents = [
            [
                'section_key' => 'what_is',
                'section_title' => 'Apa Itu Career Hub?',
                'content' => 'Career Hub adalah platform inovatif yang menghubungkan mahasiswa dengan peluang karir dan magang terbaik di berbagai perusahaan ternama.',
                'featured_image' => 'about/what-is-career-hub.jpg',
                'gallery_images' => json_encode(['about/gallery1.jpg', 'about/gallery2.jpg']),
                'sort_order' => 1,
                'is_active' => true,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'section_key' => 'vision',
                'section_title' => 'Visi Kami',
                'content' => 'Menjadi platform terdepan dalam memfasilitasi kesiapan karir mahasiswa Indonesia.',
                'featured_image' => null,
                'gallery_images' => null,
                'sort_order' => 2,
                'is_active' => true,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'section_key' => 'mission',
                'section_title' => 'Misi Kami',
                'content' => '1. Menyediakan akses ke peluang magang dan kerja terbaik\n2. Memberikan panduan dan resources pengembangan karir\n3. Membangun jaringan dengan perusahaan partner',
                'featured_image' => null,
                'gallery_images' => null,
                'sort_order' => 3,
                'is_active' => true,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('about_page_contents')->insert($contents);
    }

    private function seedContactInformation(): void
    {
        $contacts = [
            [
                'type' => 'email',
                'label' => 'Email Utama',
                'value' => 'info@careerhub.com',
                'description' => 'Email utama untuk informasi umum',
                'icon' => 'fas fa-envelope',
                'sort_order' => 1,
                'is_active' => true,
                'is_public' => true,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'phone',
                'label' => 'WhatsApp',
                'value' => '+6281122334455',
                'description' => 'Customer service WhatsApp',
                'icon' => 'fab fa-whatsapp',
                'sort_order' => 2,
                'is_active' => true,
                'is_public' => true,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'social_media',
                'label' => 'Instagram',
                'value' => 'https://instagram.com/careerhub',
                'description' => 'Follow kami di Instagram',
                'icon' => 'fab fa-instagram',
                'sort_order' => 3,
                'is_active' => true,
                'is_public' => true,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'address',
                'label' => 'Kantor Pusat',
                'value' => 'Jl. Contoh Alamat No. 123, Jakarta Selatan',
                'description' => 'Alamat kantor pusat Career Hub',
                'icon' => 'fas fa-map-marker-alt',
                'sort_order' => 4,
                'is_active' => true,
                'is_public' => true,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('contact_information')->insert($contacts);
    }

    private function seedJobApplications(): void
    {
        $applications = [
            [
                'career_opportunity_id' => 1,
                'application_data' => json_encode([
                    'full_name' => 'Budi Santoso',
                    'email' => 'budi.santoso@email.com',
                    'phone' => '+6285712345678',
                    'cover_letter' => 'Saya sangat tertarik dengan posisi Full Stack Developer di perusahaan Anda.'
                ]),
                'applicant_name' => 'Budi Santoso',
                'applicant_email' => 'budi.santoso@email.com',
                'applicant_phone' => '+6285712345678',
                'cv_path' => 'job-applications/cv-budi-santoso.pdf',
                'cover_letter_path' => 'job-applications/cover-budi-santoso.pdf',
                'additional_files' => json_encode(['portfolio-budi-santoso.pdf']),
                'status' => 'pending',
                'email_sent' => false,
                'email_sent_at' => null,
                'notes' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('job_applications')->insert($applications);
    }

    private function seedSiteSettings(): void
    {
        $settings = [
            [
                'key' => 'site_name',
                'label' => 'Nama Situs',
                'value' => 'Career Hub',
                'type' => 'text',
                'description' => 'Nama website yang ditampilkan di header dan title',
                'group' => 'general',
                'sort_order' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'site_description',
                'label' => 'Deskripsi Situs',
                'value' => 'Platform karir dan magang untuk mahasiswa Indonesia',
                'type' => 'textarea',
                'description' => 'Deskripsi meta tag untuk SEO',
                'group' => 'general',
                'sort_order' => 2,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'logo',
                'label' => 'Logo Situs',
                'value' => 'logos/logo.png',
                'type' => 'file',
                'description' => 'Logo utama website',
                'group' => 'appearance',
                'sort_order' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'favicon',
                'label' => 'Favicon',
                'value' => 'logos/favicon.ico',
                'type' => 'file',
                'description' => 'Icon kecil di browser tab',
                'group' => 'appearance',
                'sort_order' => 2,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'contact_email',
                'label' => 'Email Kontak',
                'value' => 'contact@careerhub.com',
                'type' => 'text',
                'description' => 'Email untuk menerima pesan kontak',
                'group' => 'contact',
                'sort_order' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('site_settings')->insert($settings);
    }
}