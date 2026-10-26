<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\MediaFile;
use App\Models\NavigationMenu;
use App\Models\NavigationMenuItem;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\SeoMeta;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Administrators with Roles
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@vihaanoverseas.com'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('VihaanAdmin@2026!'),
                'role' => User::ROLE_SUPER_ADMIN,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@vihaanoverseas.com'],
            [
                'name' => 'Content Editor',
                'password' => Hash::make('VihaanEditor@2026!'),
                'role' => User::ROLE_EDITOR,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $seoManager = User::updateOrCreate(
            ['email' => 'seo@vihaanoverseas.com'],
            [
                'name' => 'SEO Specialist',
                'password' => Hash::make('VihaanSeo@2026!'),
                'role' => User::ROLE_SEO_MANAGER,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. Global Site Settings
        $settings = [
            // General
            ['group' => 'general', 'key' => 'site_name', 'value' => 'Vihaan Overseas Pvt. Ltd.', 'type' => 'text'],
            ['group' => 'general', 'key' => 'site_tagline', 'value' => 'Your Flyover Friend For Study Abroad Journey', 'type' => 'text'],
            ['group' => 'general', 'key' => 'founded_year', 'value' => '2013', 'type' => 'text'],
            ['group' => 'general', 'key' => 'site_logo', 'value' => 'assets/Vihaan-Overseas-Logo___Secondary-scaled.png', 'type' => 'image'],
            ['group' => 'general', 'key' => 'site_logo_white', 'value' => 'assets/vihaan-logo-white.png', 'type' => 'image'],
            ['group' => 'general', 'key' => 'site_favicon', 'value' => 'assets/Vihaan-Overseas-New-Logo.jpg', 'type' => 'image'],
            ['group' => 'general', 'key' => 'founder_name', 'value' => 'Dipalkumar Chavelikar', 'type' => 'text'],
            ['group' => 'general', 'key' => 'founder_title', 'value' => 'Founder - Vihaan Overseas Pvt. Ltd.', 'type' => 'text'],

            // Contact
            ['group' => 'contact', 'key' => 'contact_address', 'value' => 'A-314, Pramukh Arcade, Nr. Reliance Cross Road, Kudasan, Gandhinagar - 382421, Gujarat, India', 'type' => 'textarea'],
            ['group' => 'contact', 'key' => 'contact_phone_1', 'value' => '+91 9898487038', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'contact_phone_2', 'value' => '+91 9898487058', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'contact_email', 'value' => 'info@vihaanoverseas.com', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'office_hours', 'value' => 'Monday to Saturday: 10:00 AM – 7:00 PM', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'google_map_embed', 'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3667.6256242392477!2d72.63721957602621!3d23.183863410300438!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395c2b0b462f4477%3A0xc3191f6305aee7dc!2sVihaan%20Overseas%20Pvt.%20Ltd.%20-%20Overseas%20Education%20Consultants%2C%20IELTS%20%26%20PTE%20Classes%20in%20Gandhinagar!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin', 'type' => 'textarea'],

            // Social & Trust
            ['group' => 'social', 'key' => 'google_reviews_count', 'value' => '741 Google reviews', 'type' => 'text'],
            ['group' => 'social', 'key' => 'google_rating', 'value' => '4.9', 'type' => 'text'],
            ['group' => 'social', 'key' => 'stat_visa_approvals', 'value' => '5200+', 'type' => 'text'],
            ['group' => 'social', 'key' => 'stat_years_experience', 'value' => '10+', 'type' => 'text'],
            ['group' => 'social', 'key' => 'stat_students_counseled', 'value' => '14200+', 'type' => 'text'],
            ['group' => 'social', 'key' => 'stat_success_rate', 'value' => '97%', 'type' => 'text'],
            ['group' => 'social', 'key' => 'accreditation_icef', 'value' => 'ICEF Accredited Agency', 'type' => 'text'],
            ['group' => 'social', 'key' => 'accreditation_idp', 'value' => 'IDP Certified Mentors & Advisors', 'type' => 'text'],
            ['group' => 'social', 'key' => 'accreditation_bc', 'value' => 'British Council Certified Mentors', 'type' => 'text'],
            ['group' => 'social', 'key' => 'facebook_url', 'value' => 'https://facebook.com/vihaanoverseas', 'type' => 'text'],
            ['group' => 'social', 'key' => 'instagram_url', 'value' => 'https://instagram.com/vihaanoverseas', 'type' => 'text'],
            ['group' => 'social', 'key' => 'linkedin_url', 'value' => 'https://linkedin.com/company/vihaanoverseas', 'type' => 'text'],
            ['group' => 'social', 'key' => 'youtube_url', 'value' => 'https://youtube.com/@vihaanoverseas', 'type' => 'text'],

            // Appearance & Footer
            ['group' => 'appearance', 'key' => 'footer_copyright', 'value' => '© ' . date('Y') . ' Vihaan Overseas Pvt. Ltd. All Rights Reserved.', 'type' => 'text'],
            ['group' => 'appearance', 'key' => 'cookie_consent_text', 'value' => 'We use cookies to ensure you get the best experience on our website. By continuing to browse, you agree to our privacy policy.', 'type' => 'textarea'],

            // SEO Site-wide Defaults
            ['group' => 'seo', 'key' => 'default_meta_title', 'value' => 'Vihaan Overseas | Best Study Abroad Consultant & IELTS/PTE Coaching in Gandhinagar', 'type' => 'text'],
            ['group' => 'seo', 'key' => 'default_meta_description', 'value' => 'Vihaan Overseas Pvt. Ltd. is an ICEF-accredited study abroad consultant and top IELTS/PTE coaching centre in Gandhinagar with 5200+ visa approvals and 10+ years of excellence.', 'type' => 'textarea'],
            ['group' => 'seo', 'key' => 'default_og_image', 'value' => 'assets/home/Slider-BG.jpg', 'type' => 'image'],
            ['group' => 'seo', 'key' => 'robots_txt_content', 'value' => "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /api/\n\nSitemap: " . url('/sitemap.xml'), 'type' => 'textarea'],
            ['group' => 'seo', 'key' => 'google_site_verification', 'value' => '', 'type' => 'text'],
            ['group' => 'seo', 'key' => 'bing_site_verification', 'value' => '', 'type' => 'text'],
        ];

        foreach ($settings as $s) {
            SiteSetting::updateOrCreate(['key' => $s['key']], $s);
        }

        // 3. Media Library Seeding with real supplied files
        $mediaList = [
            ['name' => 'Vihaan Overseas Secondary Logo', 'file' => 'assets/Vihaan-Overseas-Logo___Secondary-scaled.png', 'mime' => 'image/png'],
            ['name' => 'Vihaan Overseas Square Logo', 'file' => 'assets/Vihaan-Overseas-New-Logo.jpg', 'mime' => 'image/jpeg'],
            ['name' => 'Vihaan Logo White', 'file' => 'assets/vihaan-logo-white.png', 'mime' => 'image/png'],
            ['name' => 'ICEF Accreditation Badge', 'file' => 'assets/home/0010J00002C7xhOQAR_badge (1).png', 'mime' => 'image/png'],
            ['name' => 'Hero Slider Background', 'file' => 'assets/home/Slider-BG.jpg', 'mime' => 'image/jpeg'],
            ['name' => 'Career Guidance Banner', 'file' => 'assets/home/Career-Guidance-min.png', 'mime' => 'image/png'],
            ['name' => 'Countries Megamenu Banner', 'file' => 'assets/home/Countries-megamenu-vihaan.png', 'mime' => 'image/png'],
            ['name' => 'Student Visa Consultant Highlight', 'file' => 'assets/home/Student-Visa-Consultant-2.png', 'mime' => 'image/png'],
            ['name' => 'Study Abroad Feature Image', 'file' => 'assets/home/Study-abroad-min.png', 'mime' => 'image/png'],
            ['name' => 'IELTS & PTE Coaching Class', 'file' => 'assets/home/Vihaan-IELTS-and-PTE-Coaching.webp', 'mime' => 'image/webp'],
            ['name' => 'Study in USA Banner', 'file' => 'assets/home/Study-in-USA-2.jpg', 'mime' => 'image/jpeg'],
            ['name' => 'Study in UK Banner', 'file' => 'assets/home/Study-in-UK.jpg', 'mime' => 'image/jpeg'],
            ['name' => 'Study in Canada Banner', 'file' => 'assets/home/Study-in-Canada.jpg', 'mime' => 'image/jpeg'],
            ['name' => 'Study in Australia Banner', 'file' => 'assets/home/Study-in-Australia.jpg', 'mime' => 'image/jpeg'],
            ['name' => 'Study in Germany Banner', 'file' => 'assets/home/Study-in-Germany.jpg', 'mime' => 'image/jpeg'],
            ['name' => 'Study in Ireland Banner', 'file' => 'assets/home/Study-in-Ireland.jpg', 'mime' => 'image/jpeg'],
            ['name' => 'Study in France Banner', 'file' => 'assets/home/Study-in-France.jpg', 'mime' => 'image/jpeg'],
            ['name' => 'Study in Finland Banner', 'file' => 'assets/home/Study-in-Finland.jpg', 'mime' => 'image/jpeg'],
            ['name' => 'Study in Poland Banner', 'file' => 'assets/home/Study-in-poland.jpg', 'mime' => 'image/jpeg'],
            ['name' => 'Study in Malta Banner', 'file' => 'assets/home/Study-in-Malta.jpg', 'mime' => 'image/jpeg'],
            ['name' => 'Study in New Zealand Banner', 'file' => 'assets/home/Study-in-Newzealand.jpg', 'mime' => 'image/jpeg'],
        ];

        foreach ($mediaList as $m) {
            $fullPath = public_path($m['file']);
            $size = file_exists($fullPath) ? filesize($fullPath) : 102400;
            MediaFile::updateOrCreate(
                ['file_path' => $m['file']],
                [
                    'user_id' => $superAdmin->id,
                    'original_name' => basename($m['file']),
                    'file_name' => basename($m['file']),
                    'disk' => 'public',
                    'mime_type' => $m['mime'],
                    'file_size' => $size,
                    'alt_text' => $m['name'],
                    'caption' => $m['name'],
                ]
            );
        }

        // 4. Navigation Menus
        $headerMenu = NavigationMenu::updateOrCreate(
            ['location' => 'header_main'],
            ['name' => 'Main Header Navigation']
        );

        $headerItems = [
            ['title' => 'Home', 'url' => '/', 'sort_order' => 1],
            ['title' => 'About Us', 'url' => '/about-us', 'sort_order' => 2],
            ['title' => 'Countries', 'url' => '/study-abroad', 'sort_order' => 3, 'children' => [
                ['title' => 'Study in USA', 'url' => '/study-abroad/usa', 'sort_order' => 1],
                ['title' => 'Study in UK', 'url' => '/study-abroad/uk', 'sort_order' => 2],
                ['title' => 'Study in Canada', 'url' => '/study-abroad/canada', 'sort_order' => 3],
                ['title' => 'Study in Australia', 'url' => '/study-abroad/australia', 'sort_order' => 4],
                ['title' => 'Study in Germany', 'url' => '/study-abroad/germany', 'sort_order' => 5],
                ['title' => 'Study in Ireland', 'url' => '/study-abroad/ireland', 'sort_order' => 6],
                ['title' => 'Study in France', 'url' => '/study-abroad/france', 'sort_order' => 7],
                ['title' => 'Study in Finland', 'url' => '/study-abroad/finland', 'sort_order' => 8],
                ['title' => 'Study in Poland', 'url' => '/study-abroad/poland', 'sort_order' => 9],
                ['title' => 'Study in Malta', 'url' => '/study-abroad/malta', 'sort_order' => 10],
                ['title' => 'Study in New Zealand', 'url' => '/study-abroad/new-zealand', 'sort_order' => 11],
            ]],
            ['title' => 'MBBS Abroad', 'url' => '/study-mbbs-abroad', 'sort_order' => 4],
            ['title' => 'Services', 'url' => '/services', 'sort_order' => 5, 'children' => [
                ['title' => 'Career Counseling', 'url' => '/services/career-counseling', 'sort_order' => 1],
                ['title' => 'Student Accommodation', 'url' => '/services/student-accommodation', 'sort_order' => 2],
                ['title' => 'Pre-departure Support', 'url' => '/services/pre-departure-support', 'sort_order' => 3],
                ['title' => 'Visa Guidance', 'url' => '/services/visa-guidance', 'sort_order' => 4],
                ['title' => 'University Admission', 'url' => '/services/university-admission', 'sort_order' => 5],
                ['title' => 'Education Loan Support', 'url' => '/services/education-loan', 'sort_order' => 6],
            ]],
            ['title' => 'Coaching', 'url' => '/coaching', 'sort_order' => 6],
            ['title' => 'Contact Us', 'url' => '/contact-us', 'sort_order' => 7],
        ];

        NavigationMenuItem::where('menu_id', $headerMenu->id)->delete();
        foreach ($headerItems as $item) {
            $parent = NavigationMenuItem::create([
                'menu_id' => $headerMenu->id,
                'title' => $item['title'],
                'url' => $item['url'],
                'sort_order' => $item['sort_order'],
                'is_active' => true,
            ]);

            if (!empty($item['children'])) {
                foreach ($item['children'] as $child) {
                    NavigationMenuItem::create([
                        'menu_id' => $headerMenu->id,
                        'parent_id' => $parent->id,
                        'title' => $child['title'],
                        'url' => $child['url'],
                        'sort_order' => $child['sort_order'],
                        'is_active' => true,
                    ]);
                }
            }
        }

        // Footer Menus
        $footerDestinations = NavigationMenu::updateOrCreate(
            ['location' => 'footer_destinations'],
            ['name' => 'Footer Study Abroad Destinations']
        );
        NavigationMenuItem::where('menu_id', $footerDestinations->id)->delete();
        $destList = [
            'Study in USA' => '/study-abroad/usa',
            'Study in UK' => '/study-abroad/uk',
            'Study in Canada' => '/study-abroad/canada',
            'Study in Australia' => '/study-abroad/australia',
            'Study in France' => '/study-abroad/france',
            'Study in Finland' => '/study-abroad/finland',
            'Study in Poland' => '/study-abroad/poland',
            'Study in Malta' => '/study-abroad/malta',
            'Study in New Zealand' => '/study-abroad/new-zealand',
            'Study in Germany' => '/study-abroad/germany',
            'Study in Ireland' => '/study-abroad/ireland',
        ];
        $i = 1;
        foreach ($destList as $title => $url) {
            NavigationMenuItem::create([
                'menu_id' => $footerDestinations->id,
                'title' => $title,
                'url' => $url,
                'sort_order' => $i++,
                'is_active' => true,
            ]);
        }

        $footerQuick = NavigationMenu::updateOrCreate(
            ['location' => 'footer_quick_links'],
            ['name' => 'Footer Quick Links']
        );
        NavigationMenuItem::where('menu_id', $footerQuick->id)->delete();
        $quickList = [
            'About Us' => '/about-us',
            'Countries' => '/study-abroad',
            'Coaching' => '/coaching',
            'Contact Us' => '/contact-us',
            'Privacy Policy' => '/privacy-policy',
            'Terms & Conditions' => '/terms-and-conditions',
        ];
        $i = 1;
        foreach ($quickList as $title => $url) {
            NavigationMenuItem::create([
                'menu_id' => $footerQuick->id,
                'title' => $title,
                'url' => $url,
                'sort_order' => $i++,
                'is_active' => true,
            ]);
        }

        $footerServices = NavigationMenu::updateOrCreate(
            ['location' => 'footer_services'],
            ['name' => 'Footer Services']
        );
        NavigationMenuItem::where('menu_id', $footerServices->id)->delete();
        $servList = [
            'Financial Aid & Loan' => '/services/education-loan',
            'University Admission' => '/services/university-admission',
            'Visa Assistance' => '/services/visa-guidance',
            'Student Accommodation' => '/services/student-accommodation',
            'Pre-departure Support' => '/services/pre-departure-support',
            'Career Counseling' => '/services/career-counseling',
        ];
        $i = 1;
        foreach ($servList as $title => $url) {
            NavigationMenuItem::create([
                'menu_id' => $footerServices->id,
                'title' => $title,
                'url' => $url,
                'sort_order' => $i++,
                'is_active' => true,
            ]);
        }

        // 5. Shared Testimonials Data (from real Google Reviews in prompt)
        $googleReviews = [
            [
                'name' => 'Harshal Patel',
                'stars' => 5,
                'review' => 'Recently i was able to secure very applausable marks via Vihaan Overseas in my PTE exam under the guidance of the PTE faculty Angel Lydia Benjamin, along with that i was also prepared for my university exam that was for Coventry University, one of the utmost difficulty levels, yet with the perfect guidance i was able to crack it.',
            ],
            [
                'name' => 'Krunal Patel',
                'stars' => 5,
                'review' => 'My experience with vihaan overseas was best so far. All the members are very kind and helpful. Thank you so much for your guidance and constant support.',
            ],
            [
                'name' => 'Suresh Parikh',
                'stars' => 5,
                'review' => 'Great service. Always helpful on time. Got our visa in very short time. 👍👍👍👍',
            ],
            [
                'name' => 'Deep Patel',
                'stars' => 5,
                'review' => 'Friendly staff and nice communication with students and suggest best way for student future.',
            ],
            [
                'name' => 'Jay Prajapati',
                'stars' => 5,
                'review' => "I'm really thankful to Vihan Overseas for making my abroad process so easy and smooth. The entire team was very professional and supportive throughout the journey. Specially Foram Ma'am and Dipal sir they helped me with everything — from university selection and application to visa guidance and documentation. If you're planning to go abroad, I highly recommend Vihan Overseas for their reliable and excellent service.",
            ],
            [
                'name' => 'Ravina Shah',
                'stars' => 5,
                'review' => 'Amazing experience! The team was super supportive, responsive, and made the whole process so much easier. Really grateful for their guidance. Highly recommended!',
            ],
            [
                'name' => 'Sachin Darji',
                'stars' => 5,
                'review' => 'It was a great experience, the staff and my mentor were really patient and welcoming, they guided me just right and helped me reach my goal in the best way possible.',
            ],
            [
                'name' => 'Krishna Vaghela',
                'stars' => 5,
                'review' => 'I had a pleasing experience with Vihaan Overseas !! The IELTS mocks were smooth, with expert faculties who provided particular attention to everybody and assessed feedbacks that significantly improved the skills in all my test segments. The VISA processing is also apt and the counsellor requests the documents that are required before time.',
            ],
        ];

        // Shared FAQ Data
        $homeFaqs = [
            [
                'question' => 'What overseas education consultants in Gandhinagar can provide?',
                'answer' => 'An overseas education consultant provides students with profile evaluation, career counseling, the right university and course selection, education loan assistance, and everything else that comes under the study-abroad procedure with updated opportunities.',
            ],
            [
                'question' => 'Can study abroad consultants near me help with language proficiency tests?',
                'answer' => 'Yes, study abroad consultants help students with language proficiency tests. They help you improve your language skills and prepare for IELTS and PTE exams with daily practice sessions and weekly mock tests.',
            ],
            [
                'question' => 'What are the benefits of studying abroad?',
                'answer' => 'Studying abroad comes with quality education, new experiences, adventures, personal growth, and career opportunities. To know all the sides, you can contact a study abroad consultant.',
            ],
            [
                'question' => 'How much it will cost to study abroad?',
                'answer' => 'The cost of studying abroad depends on the country, university, and course you choose. The cost of living, tuition fees, and other expenses also play a decisive role in overall cost.',
            ],
            [
                'question' => 'When should I start planning my study abroad procedure?',
                'answer' => 'We recommend you start planning for a study-abroad program at least one year or intake in advance. This time is enough to prepare and process applications. However, a study abroad consultant can help you throughout the process.',
            ],
        ];

        // 6. Create Seed Pages

        // PAGE 1: Home Page
        $homePage = Page::updateOrCreate(
            ['slug' => 'home'],
            [
                'title' => 'Home',
                'template' => 'home',
                'status' => 'published',
                'published_at' => now(),
                'author_id' => $superAdmin->id,
                'content_json' => [
                    'hero_headline' => 'Go Beyond the Dreams!',
                    'hero_subheading' => 'Leading Study-abroad Consultant in Gandhinagar',
                    'hero_cta_text' => 'Begin your journey',
                    'hero_cta_url' => '#consultation-form',
                    'hero_bg_image' => 'assets/home/Slider-BG.jpg',
                ],
            ]
        );

        SeoMeta::updateOrCreate(
            ['page_id' => $homePage->id],
            [
                'seo_title' => 'Vihaan Overseas | Best Study Abroad Consultant & IELTS/PTE Coaching in Gandhinagar',
                'meta_description' => 'Vihaan Overseas is the leading study-abroad consultant in Gandhinagar offering end-to-end foreign education consulting, ICEF accredited guidance, and best IELTS/PTE coaching.',
                'canonical_url' => url('/'),
                'robots_index' => true,
                'robots_follow' => true,
                'og_title' => 'Go Beyond the Dreams! Vihaan Overseas - Leading Study-Abroad Consultant in Gandhinagar',
                'og_description' => 'ICEF-accredited study abroad consultant in Gandhinagar with 5200+ visa approvals, 97% success rate, and expert IELTS/PTE coaching.',
                'og_image' => 'assets/home/Slider-BG.jpg',
                'sitemap_include' => true,
                'sitemap_priority' => 1.0,
                'json_ld_schema' => [
                    '@context' => 'https://schema.org',
                    '@type' => 'EducationalOrganization',
                    'name' => 'Vihaan Overseas Pvt. Ltd.',
                    'url' => url('/'),
                    'logo' => url('assets/Vihaan-Overseas-Logo___Secondary-scaled.png'),
                    'image' => url('assets/home/Slider-BG.jpg'),
                    'description' => 'Prominent study-abroad consultant in Gandhinagar facilitating inclusive study-abroad services and best IELTS & PTE coaching centre.',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'A-314, Pramukh Arcade, Nr. Reliance Cross Road, Kudasan',
                        'addressLocality' => 'Gandhinagar',
                        'postalCode' => '382421',
                        'addressRegion' => 'Gujarat',
                        'addressCountry' => 'IN',
                    ],
                    'telephone' => '+91 9898487038',
                    'aggregateRating' => [
                        '@type' => 'AggregateRating',
                        'ratingValue' => '4.9',
                        'reviewCount' => '741',
                    ],
                ],
            ]
        );

        // Sections for Home Page
        PageSection::where('page_id', $homePage->id)->delete();

        // Section 1: Hero
        PageSection::create([
            'page_id' => $homePage->id,
            'section_type' => 'hero',
            'section_title' => 'Hero Banner',
            'sort_order' => 1,
            'is_active' => true,
            'data' => [
                'tagline' => 'Go Beyond the Dreams!',
                'heading' => 'Leading Study-abroad Consultant in Gandhinagar',
                'description' => 'We offer more than just counseling! Renowned Study Abroad Consultant in Gandhinagar with personalized guidance, ICEF accreditation, and IDP certified mentors.',
                'button_text' => 'Begin your journey',
                'button_url' => '#consultation-form',
                'secondary_button_text' => 'Explore Countries',
                'secondary_button_url' => '/study-abroad',
                'bg_image' => 'assets/home/Slider-BG.jpg',
                'badge' => 'ICEF Accredited Agency',
            ],
        ]);

        // Section 2: Intro & ICEF Accreditation
        PageSection::create([
            'page_id' => $homePage->id,
            'section_type' => 'intro_icef',
            'section_title' => 'Renowned Study Abroad Consultant in Gandhinagar',
            'sort_order' => 2,
            'is_active' => true,
            'data' => [
                'badge' => 'ICEF Accredited',
                'subheading' => 'We offer more than just counseling!',
                'heading' => 'Renowned Study Abroad Consultant in Gandhinagar',
                'content' => 'Vihaan Overseas is one prominent study-abroad consultant in Gandhinagar - facilitating inclusive study-abroad services and the best IELTS coaching centre for study aspirants. We actively assist our students to pursue their education in their dream countries. From the preparation of standardized tests to enrollment to the desired universities and to having their first step in the country - we take care of everything!\n\nVihaan Overseas is an ICEF-accredited agency where you are guided by the IDP-certified mentors and advisors for your IELTS preparation - helping you achieve the required scores. By choosing us, you get more than just consulting!',
                'know_more_url' => '/about-us',
                'badge_image' => 'assets/home/0010J00002C7xhOQAR_badge (1).png',
                'side_image' => 'assets/home/Study-abroad-min.png',
            ],
        ]);

        // Section 3: Destinations Grid
        PageSection::create([
            'page_id' => $homePage->id,
            'section_type' => 'destinations_grid',
            'section_title' => 'Top Study Abroad Destinations You Can Fly To…',
            'sort_order' => 3,
            'is_active' => true,
            'data' => [
                'heading' => 'Top Study Abroad Destinations You Can Fly To…',
                'subtitle' => 'Explore the world’s leading educational hubs with guaranteed guidance and proven visa success.',
                'countries' => [
                    ['name' => 'USA', 'slug' => 'usa', 'image' => 'assets/home/Study-in-USA-2.jpg', 'flag' => 'assets/country/country-flags/united-states.png', 'desc' => 'Home to Ivy League institutions, world-renowned faculties, and flexible STEM programs.'],
                    ['name' => 'UK', 'slug' => 'uk', 'image' => 'assets/home/Study-in-UK.jpg', 'flag' => 'assets/country/country-flags/united-kingdom.png', 'desc' => 'Globally acclaimed universities, 1-year master’s courses, and vibrant multicultural student life.'],
                    ['name' => 'Canada', 'slug' => 'canada', 'image' => 'assets/home/Study-in-Canada.jpg', 'flag' => 'assets/country/country-flags/Canada.png', 'desc' => 'High quality of life, post-graduation work permits (PGWP), and pathways to permanent residency.'],
                    ['name' => 'Australia', 'slug' => 'australia', 'image' => 'assets/home/Study-in-Australia.jpg', 'flag' => 'assets/country/country-flags/australia.png', 'desc' => 'Group of Eight institutions, cutting-edge research, and exciting post-study work opportunities.'],
                    ['name' => 'Germany', 'slug' => 'germany', 'image' => 'assets/home/Study-in-Germany.jpg', 'flag' => 'assets/country/country-flags/germany.png', 'desc' => 'Tuition-free public education, powerhouse engineering programs, and strong job markets.'],
                    ['name' => 'Ireland', 'slug' => 'ireland', 'image' => 'assets/home/Study-in-Ireland.jpg', 'flag' => 'assets/country/country-flags/ireland.png', 'desc' => 'Europe’s leading tech and financial hub with generous 2-year post-study work visas.'],
                    ['name' => 'France', 'slug' => 'france', 'image' => 'assets/home/Study-in-France.jpg', 'flag' => 'assets/country/country-flags/france.png', 'desc' => 'Renowned business and fashion schools, subsidized tuition, and rich cultural heritage.'],
                    ['name' => 'Finland', 'slug' => 'finland', 'image' => 'assets/home/Study-in-Finland.jpg', 'flag' => 'assets/country/country-flags/finland.png', 'desc' => 'Ranked #1 happiest country in the world with world-class innovation and research universities.'],
                    ['name' => 'Poland', 'slug' => 'poland', 'image' => 'assets/home/Study-in-poland.jpg', 'flag' => 'assets/country/country-flags/poland.png', 'desc' => 'Affordable European degrees, English-taught programs, and outstanding medical courses.'],
                    ['name' => 'Malta', 'slug' => 'malta', 'image' => 'assets/home/Study-in-Malta.jpg', 'flag' => 'assets/country/country-flags/malta.png', 'desc' => 'English-speaking Schengen destination with pocket-friendly fees and Mediterranean lifestyle.'],
                    ['name' => 'New Zealand', 'slug' => 'new-zealand', 'image' => 'assets/home/Study-in-Newzealand.jpg', 'flag' => 'assets/country/country-flags/new-zealand.png', 'desc' => 'Peaceful nation with all eight universities ranked in the QS global top 3%.'],
                ],
            ],
        ]);

        // Section 4: Key Stats
        PageSection::create([
            'page_id' => $homePage->id,
            'section_type' => 'stats_counter',
            'section_title' => 'Proven Track Record',
            'sort_order' => 4,
            'is_active' => true,
            'data' => [
                'stats' => [
                    ['number' => '5200+', 'label' => 'Visa Approvals', 'icon' => 'passport'],
                    ['number' => '10+', 'label' => 'Years of Experience', 'icon' => 'calendar'],
                    ['number' => '14200+', 'label' => 'Students Success', 'icon' => 'academic-cap'],
                    ['number' => '97%', 'label' => 'Success Rate', 'icon' => 'chart-bar'],
                ],
            ],
        ]);

        // Section 5: Comprehensive Services
        PageSection::create([
            'page_id' => $homePage->id,
            'section_type' => 'services_list',
            'section_title' => 'Comprehensive Study Abroad Services',
            'sort_order' => 5,
            'is_active' => true,
            'data' => [
                'heading' => 'Comprehensive Study Abroad Services',
                'subtitle' => 'From initial counseling to landing in your dream country, we walk with you every step of the way.',
                'services' => [
                    ['title' => 'Career Counseling', 'url' => '/services/career-counseling', 'icon' => 'user-group', 'desc' => 'Personalized profile evaluation and roadmap aligned with your strengths and ambitions.'],
                    ['title' => 'University Admission', 'url' => '/services/university-admission', 'icon' => 'academic-cap', 'desc' => 'Strategic shortlisting and flawless application processing across top global institutions.'],
                    ['title' => 'Visa Guidance', 'url' => '/services/visa-guidance', 'icon' => 'document-check', 'desc' => 'Rigorous documentation assistance and mock interview preparation for 97% visa success.'],
                    ['title' => 'Student Accommodation', 'url' => '/services/student-accommodation', 'icon' => 'home', 'desc' => 'Safe, verified, and affordable housing options including homestays, apartments, and PGs.'],
                    ['title' => 'Pre Departure Support', 'url' => '/services/pre-departure-support', 'icon' => 'paper-airplane', 'desc' => 'Cultural briefing, essential legal guidelines, packing checklists, and currency exchange.'],
                    ['title' => 'Education Loan Support', 'url' => '/services/education-loan', 'icon' => 'banknotes', 'desc' => 'Tie-ups with leading nationalized and private banks for collateral-free education loans.'],
                    ['title' => 'Health Insurance', 'url' => '/services', 'icon' => 'shield-check', 'desc' => 'Comprehensive overseas student health cover complying with country-specific visa mandates.'],
                ],
            ],
        ]);

        // Section 6: IELTS & PTE Coaching Highlight
        PageSection::create([
            'page_id' => $homePage->id,
            'section_type' => 'coaching_highlight',
            'section_title' => 'Best IELTS & PTE Coaching Centre in Gandhinagar',
            'sort_order' => 6,
            'is_active' => true,
            'data' => [
                'heading' => 'Trust Us For Best IELTS & PTE Coaching Centre in Gandhinagar',
                'subheading' => 'Over 5000+ Students',
                'image' => 'assets/home/Vihaan-IELTS-and-PTE-Coaching.webp',
                'ielts_title' => 'IELTS Top-picks:',
                'ielts_items' => [
                    'Progress Check Reports',
                    'Weekly Mock Tests',
                    '1:1 Practice Sessions',
                    'IDP & British Council Certified Mentors',
                ],
                'pte_title' => 'Score Sharp in PTE:',
                'pte_items' => [
                    'Structured Preparation',
                    'Latest Practice Materials',
                    'Daily Interactive Lectures',
                    'Periodic Assessment',
                ],
                'cta_text' => 'Explore Coaching Details',
                'cta_url' => '/coaching',
            ],
        ]);

        // Section 7: Google Reviews / Testimonials
        PageSection::create([
            'page_id' => $homePage->id,
            'section_type' => 'testimonials',
            'section_title' => 'The Ones Who Truly Believed in Us!',
            'sort_order' => 7,
            'is_active' => true,
            'data' => [
                'heading' => 'The Ones Who Truly Believed in Us!',
                'subheading' => 'Vihaan Overseas Pvt. Ltd. - Overseas Education Consultants, IELTS & PTE Classes in Gandhinagar | USA, Canada, UK & More',
                'badge' => 'Google 741 Google reviews',
                'reviews' => $googleReviews,
            ],
        ]);

        // Section 8: CTA Banner
        PageSection::create([
            'page_id' => $homePage->id,
            'section_type' => 'cta_banner',
            'section_title' => 'Give Your Study Abroad Dreams a Wings!',
            'sort_order' => 8,
            'is_active' => true,
            'data' => [
                'heading' => 'Give Your Study Abroad Dreams a Wings!',
                'subheading' => 'Connect with our expert mentors today and secure your seat in your dream university.',
                'button_text' => 'Connect with us',
                'button_url' => '#consultation-form',
            ],
        ]);

        // Section 9: FAQs
        PageSection::create([
            'page_id' => $homePage->id,
            'section_type' => 'faqs',
            'section_title' => 'Frequently Asked Questions',
            'sort_order' => 9,
            'is_active' => true,
            'data' => [
                'heading' => 'FAQs',
                'faqs' => $homeFaqs,
            ],
        ]);

        // PAGE 2: About Us Page
        $aboutPage = Page::updateOrCreate(
            ['slug' => 'about-us'],
            [
                'title' => 'About Us',
                'template' => 'about',
                'status' => 'published',
                'published_at' => now(),
                'author_id' => $superAdmin->id,
                'content_json' => [
                    'banner_title' => 'About Vihaan Overseas',
                    'tagline' => 'Your Flyover Friend For Study Abroad Journey',
                ],
            ]
        );

        SeoMeta::updateOrCreate(
            ['page_id' => $aboutPage->id],
            [
                'seo_title' => 'About Us | Vihaan Overseas Pvt. Ltd. - Study Abroad Leaders Since 2013',
                'meta_description' => 'Learn about Vihaan Overseas Pvt. Ltd., Gandhinagar’s leading overseas education consultancy established in 2013 under the visionary leadership of Dipalkumar Chavelikar.',
                'canonical_url' => url('/about-us'),
                'robots_index' => true,
                'robots_follow' => true,
                'og_title' => 'About Vihaan Overseas - Your Flyover Friend For Study Abroad Journey',
                'og_description' => 'Founded in 2013, Vihaan Overseas has helped thousands of students achieve international education success with ICEF accreditation and certified mentors.',
                'og_image' => 'assets/home/Study-abroad-min.png',
                'sitemap_include' => true,
                'sitemap_priority' => 0.9,
            ]
        );

        PageSection::where('page_id', $aboutPage->id)->delete();
        PageSection::create([
            'page_id' => $aboutPage->id,
            'section_type' => 'about_story',
            'section_title' => 'Taking Leadership in Assisting Students For Abroad Education',
            'sort_order' => 1,
            'is_active' => true,
            'data' => [
                'title' => 'Vihaan Overseas Pvt. Ltd.',
                'tagline' => 'Your Flyover Friend For Study Abroad Journey',
                'subheading' => 'Taking Leadership in Assisting Students For Abroad Education',
                'paragraphs' => [
                    'Vihaan Overseas Pvt. Ltd. is an unrivaled study abroad consultant for guiding students toward their study abroad dreams. As a team, we take pride in supporting the study aspirants like you throughout the procedure.',
                    'Our end-to-end support leads students to the right path. We take a stand in providing students with what is right for them and open doors to the other side of life.',
                    'Since our establishment in 2013, we have helped hundreds of students navigate the complex process of overseas education and achieve their academic and career goals.',
                    'Our mission is to provide personalized guidance and end-to-end support throughout the study abroad journey. From selecting the right country, course, and institution to assisting with admissions, visa applications, accommodation, and pre-departure preparations, we ensure that every student receives professional and reliable assistance at every stage.',
                    'Our experienced team of education counselors carefully evaluates each student\'s academic background, career aspirations, financial profile, and personal preferences to recommend the most suitable study destinations and institutions. We believe that every student is unique, and therefore, every study abroad plan should be tailored to their individual goals.',
                    'In addition to overseas education consulting, Vihaan Overseas offers comprehensive IELTS and PTE preparation through experienced and qualified trainers. Our coaching programs are designed to help students achieve their target scores with confidence through structured learning, regular assessments, and personalized mentoring.',
                    'We continuously stay informed about global education trends, immigration policies, scholarship opportunities, and changing admission requirements to provide students with accurate and up-to-date guidance. Our commitment to professionalism, integrity, and student success has made us a trusted name in overseas education consulting.',
                    'At Vihaan Overseas Private Limited, we do more than process applications—we help shape futures. Whether you are planning to study in Canada, the United Kingdom, Australia, New Zealand, the United States, Europe, or other leading study destinations, our team is here to guide you every step of the way.',
                ],
                'closing' => 'Your Global Education Partner Since 2013.',
                'image' => 'assets/home/Study-abroad-min.png',
                'badge_image' => 'assets/home/0010J00002C7xhOQAR_badge (1).png',
            ],
        ]);

        PageSection::create([
            'page_id' => $aboutPage->id,
            'section_type' => 'founder_spotlight',
            'section_title' => 'Meet the Founder',
            'sort_order' => 2,
            'is_active' => true,
            'data' => [
                'name' => 'Dipalkumar Chavelikar',
                'title' => 'Founder - Vihaan Overseas Pvt. Ltd.',
                'bio' => [
                    'Dipalkumar Chavelikar is the visionary Founder of Vihaan Overseas Pvt. Ltd., a leading consultancy dedicated to helping students achieve their dreams of international education. With years of hands-on experience and deep knowledge of global university systems, he has successfully guided hundreds of aspirants through the complex processes of admissions, visas, and career planning.',
                    'His student-first approach, ethical practices, and result-oriented counselling have established Vihaan Overseas as a trusted name among students and parents alike. Under his leadership, the organisation has built strong networks with reputed institutions across countries like the USA, UK, Canada, Australia, and more.',
                    'Beyond just education consulting, Dipalkumar is passionate about empowering young individuals to make informed choices that align with their long-term goals. His dedication to transparency, excellence, and personalised guidance continues to inspire both his team and the students he mentors.',
                ],
                'image' => 'assets/Vihaan-Overseas-New-Logo.jpg',
            ],
        ]);

        PageSection::create([
            'page_id' => $aboutPage->id,
            'section_type' => 'stats_counter',
            'section_title' => 'Key Milestones',
            'sort_order' => 3,
            'is_active' => true,
            'data' => [
                'stats' => [
                    ['number' => '5200+', 'label' => 'Visa Approvals', 'icon' => 'passport'],
                    ['number' => '10+', 'label' => 'Years of Experience', 'icon' => 'calendar'],
                    ['number' => '14200+', 'label' => 'Students Success', 'icon' => 'academic-cap'],
                    ['number' => '97%', 'label' => 'Success Rate', 'icon' => 'chart-bar'],
                ],
            ],
        ]);

        PageSection::create([
            'page_id' => $aboutPage->id,
            'section_type' => 'testimonials',
            'section_title' => 'Client Testimonials',
            'sort_order' => 4,
            'is_active' => true,
            'data' => [
                'heading' => 'The Ones Who Truly Believed in Us!',
                'subheading' => 'Vihaan Overseas Pvt. Ltd. - Overseas Education Consultants, IELTS & PTE Classes in Gandhinagar | USA, Canada, UK & More',
                'badge' => 'Google 741 Google reviews',
                'reviews' => $googleReviews,
            ],
        ]);

        // PAGE 3: Study MBBS Abroad Page
        $mbbsPage = Page::updateOrCreate(
            ['slug' => 'study-mbbs-abroad'],
            [
                'title' => 'Study MBBS Abroad',
                'template' => 'mbbs',
                'status' => 'published',
                'published_at' => now(),
                'author_id' => $superAdmin->id,
                'content_json' => [
                    'hero_headline' => 'Receive your medical degree from the most popular countries of Europe with the best guidance of Vihaan Overseas',
                ],
            ]
        );

        SeoMeta::updateOrCreate(
            ['page_id' => $mbbsPage->id],
            [
                'seo_title' => 'Study MBBS Abroad in Europe | Poland, Georgia, Kazakhstan, Vietnam - Vihaan Overseas',
                'meta_description' => 'Pursue MBBS in Europe & Asia with low tuition fees, WHO/NMC recognized degrees, and no entrance complexities. Apply for MBBS in Poland, Georgia, Kazakhstan, and Vietnam.',
                'canonical_url' => url('/study-mbbs-abroad'),
                'robots_index' => true,
                'robots_follow' => true,
                'og_title' => 'Study MBBS Abroad | Poland, Georgia, Kazakhstan & Vietnam Medical Universities',
                'og_description' => 'Receive your medical degree from top European & Asian medical colleges with 100% visa success and guaranteed admission assistance.',
                'og_image' => 'assets/home/Study-in-poland.jpg',
                'sitemap_include' => true,
                'sitemap_priority' => 0.9,
            ]
        );

        PageSection::where('page_id', $mbbsPage->id)->delete();
        PageSection::create([
            'page_id' => $mbbsPage->id,
            'section_type' => 'mbbs_hero',
            'section_title' => 'MBBS Abroad Hero',
            'sort_order' => 1,
            'is_active' => true,
            'data' => [
                'breadcrumb' => 'Home / Study MBBS Abroad',
                'title' => 'Study MBBS Abroad',
                'subtitle' => 'Receive your medical degree from the most popular countries of Europe with the best guidance of Vihaan Overseas',
                'button_text' => 'Apply Now',
                'button_url' => '#consultation-form',
            ],
        ]);

        PageSection::create([
            'page_id' => $mbbsPage->id,
            'section_type' => 'mbbs_intro',
            'section_title' => 'Why Indian Students should study MBBS Abroad?',
            'sort_order' => 2,
            'is_active' => true,
            'data' => [
                'heading' => 'Study MBBS in Europe',
                'subheading' => 'Why Indian Students should study MBBS Abroad?',
                'tagline' => 'Learn the Medical Magic Abroad!',
                'content' => 'Indian Students with a dream of pursuing an MBBS have a great opportunity in foreign countries like Poland, Georgia, Kazakhstan, and Vietnam where there is no need to crack any exams or face challenges to enter schools due to limited seats. MBBS abroad comes with affordability and safety, especially for Indian students. Foreign medical colleges equip you with modern infrastructure, latest medical technology, and modern laboratories.',
            ],
        ]);

        PageSection::create([
            'page_id' => $mbbsPage->id,
            'section_type' => 'mbbs_countries',
            'section_title' => 'Top MBBS Destinations',
            'sort_order' => 3,
            'is_active' => true,
            'data' => [
                'countries' => [
                    [
                        'name' => 'Poland',
                        'heading' => 'Why Choose Poland for MBBS?',
                        'description' => 'Poland is a popular destination for studying MBBS abroad due to its affordable tuition, high-quality medical education, and English-language courses. The universities in Poland are equipped with the latest clinical equipment and have a European infrastructure.',
                        'features' => [
                            'Affordability',
                            'High-quality Education',
                            'Recognition and Licensing',
                            'English-taught Programs',
                            'Modern Facilities & Internship',
                        ],
                    ],
                    [
                        'name' => 'Georgia',
                        'heading' => 'Why Choose Georgia for MBBS?',
                        'description' => 'Georgia has become a sought-after destination for Indian students who wish to study MBBS abroad. The MBBS course in Georgia lasts for six years, including one year of internship. The first five years of the course are focused on theoretical studies, with advanced classroom and laboratory sessions.',
                        'features' => [
                            'Globally Recognized Degrees',
                            'Focus on Practical Training',
                            'Highly Affordable',
                            'MCI-approved Medical Universities',
                            'Straightforward Admission Process',
                        ],
                    ],
                    [
                        'name' => 'Kazakhstan',
                        'heading' => 'Why Choose Kazakhstan for MBBS?',
                        'description' => 'Kazakhstan is one of the most budget-friendly option for Indian students to study MBBS abroad. Medical universities in Kazakhstan are widely recognized by organizations such as WHO, NMC, FAIMER, and WFME that offer high-quality medical care education without any compromise. The total duration of MBBS course in Kazakhstan is 6 years.',
                        'features' => [
                            'Low Fees Structure',
                            'One-to-one Faculty Interaction',
                            'Equipped with Modern Technology',
                            'Internationally Standardized Program',
                            'Globally Recognized Universities',
                        ],
                    ],
                    [
                        'name' => 'Vietnam',
                        'heading' => 'Why Choose Vietnam for MBBS?',
                        'description' => 'MBBS in Vietnam can be very rewarding for Indian students as the path to it is all cleared without any NEET complexities. The entrance exam elimination simplifies the process of studying MBBS in Vietnam. Moreover, Vietnam’s medical education curriculum is aligned with global standards to make your education recognized worldwide.',
                        'features' => [
                            'Elimination of NEET Exam',
                            'Easy Admission process',
                            'Lower Tuition and Living Costs',
                            'Great Job Prospects',
                            'WHO Accredited Universities',
                        ],
                    ],
                ],
            ],
        ]);

        PageSection::create([
            'page_id' => $mbbsPage->id,
            'section_type' => 'mbbs_features',
            'section_title' => 'Start Your Medical Journey of MBBS Abroad with Vihaan Overseas',
            'sort_order' => 4,
            'is_active' => true,
            'data' => [
                'heading' => 'Start Your Medical Journey of MBBS Abroad with Vihaan Overseas',
                'features' => [
                    'Study Materials',
                    'Career Counseling',
                    '100% Visa Success',
                    'Exam Registration',
                    'Documentation Support',
                    'Flexible Regular Batches',
                    'Guaranteed Admission',
                    'Standardized Test Preparation',
                ],
            ],
        ]);

        PageSection::create([
            'page_id' => $mbbsPage->id,
            'section_type' => 'stats_counter',
            'section_title' => 'Medical Admission Stats',
            'sort_order' => 5,
            'is_active' => true,
            'data' => [
                'stats' => [
                    ['number' => '5200+', 'label' => 'Visa Approvals', 'icon' => 'passport'],
                    ['number' => '10+', 'label' => 'Years of Experience', 'icon' => 'calendar'],
                    ['number' => '14200+', 'label' => 'Students Success', 'icon' => 'academic-cap'],
                    ['number' => '97%', 'label' => 'Success Rate', 'icon' => 'chart-bar'],
                ],
            ],
        ]);

        // PAGE 4: Career Counseling Service Page
        $careerPage = Page::updateOrCreate(
            ['slug' => 'services/career-counseling'],
            [
                'title' => 'Career Counseling Service',
                'template' => 'service',
                'status' => 'published',
                'published_at' => now(),
                'author_id' => $superAdmin->id,
            ]
        );

        SeoMeta::updateOrCreate(
            ['page_id' => $careerPage->id],
            [
                'seo_title' => 'Career Counseling for Abroad Studies | Vihaan Overseas Gandhinagar',
                'meta_description' => 'For your bright future, we counsel! 7500+ students chose Vihaan Overseas for expert career counseling, tailored courses, university recommendations, and SOP preparation.',
                'canonical_url' => url('/services/career-counseling'),
                'robots_index' => true,
                'robots_follow' => true,
                'og_title' => 'For Your Bright Future, We Counsel! Career Counseling Service',
                'og_description' => 'Meet experienced mentors at Vihaan Overseas for detailed profile evaluation, compelling SOPs, and visa interview preparation.',
                'og_image' => 'assets/home/Career-Guidance-min.png',
                'sitemap_include' => true,
                'sitemap_priority' => 0.8,
            ]
        );

        PageSection::where('page_id', $careerPage->id)->delete();
        PageSection::create([
            'page_id' => $careerPage->id,
            'section_type' => 'service_hero',
            'section_title' => 'Career Counseling Hero',
            'sort_order' => 1,
            'is_active' => true,
            'data' => [
                'headline_top' => 'For Your',
                'headline_highlight' => 'Bright Future,',
                'headline_bottom' => 'We Counsel!',
                'subtitle' => 'Expert career counseling for abroad studies that work just right for you!',
                'button_text' => 'Talk to Our Counselor',
                'button_url' => '#consultation-form',
                'image' => 'assets/home/Career-Guidance-min.png',
            ],
        ]);

        PageSection::create([
            'page_id' => $careerPage->id,
            'section_type' => 'service_detail',
            'section_title' => 'Best Study Abroad Counselors in Gandhinagar',
            'sort_order' => 2,
            'is_active' => true,
            'data' => [
                'badge' => 'Career Counseling Service',
                'heading' => 'Best Study Abroad Counselors in Gandhinagar',
                'tagline' => '7500+ students chose our counseling, chose the bright career!',
                'content' => "At Vihaan Overseas, you meet your mentors - an experienced team of professionals, each with a wealth of knowledge and expertise in different educational fields, providing detailed guidance at every step of the way.\n\nFrom tailored courses to university recommendations to your unique ambitions, we polish your application and prepare you for a visa interview. Our team helps with crafting compelling SOPs and assists with pre-departure essential tips.",
                'bullet_points_title' => 'Our Counselors Help You With…',
                'bullet_points' => [
                    ['title' => 'Test Preparation', 'desc' => 'Comprehensive IELTS & PTE training.'],
                    ['title' => 'Application Guidance', 'desc' => 'Error-free university application and SOP drafting.'],
                    ['title' => 'Visa Application Assistance', 'desc' => 'Complete documentation and mock interviews.'],
                    ['title' => 'Program and University Selection', 'desc' => 'Targeted shortlisting aligned with your career goals.'],
                    ['title' => 'Loan and Scholarship Guidance', 'desc' => 'Connecting you with funding and scholarship opportunities.'],
                    ['title' => 'Pre-departure and Arrival Support', 'desc' => 'Guidance to settle smoothly in your new country.'],
                ],
            ],
        ]);

        PageSection::create([
            'page_id' => $careerPage->id,
            'section_type' => 'stats_counter',
            'section_title' => 'Counseling Stats',
            'sort_order' => 3,
            'is_active' => true,
            'data' => [
                'stats' => [
                    ['number' => '5200+', 'label' => 'Visa Approvals', 'icon' => 'passport'],
                    ['number' => '10+', 'label' => 'Years of Experience', 'icon' => 'calendar'],
                    ['number' => '14200+', 'label' => 'Students Success', 'icon' => 'academic-cap'],
                    ['number' => '97%', 'label' => 'Success Rate', 'icon' => 'chart-bar'],
                ],
            ],
        ]);

        PageSection::create([
            'page_id' => $careerPage->id,
            'section_type' => 'testimonials',
            'section_title' => 'Student Testimonials',
            'sort_order' => 4,
            'is_active' => true,
            'data' => [
                'heading' => 'The Ones Who Truly Believed in Us!',
                'subheading' => 'Vihaan Overseas Pvt. Ltd. - Overseas Education Consultants, IELTS & PTE Classes in Gandhinagar | USA, Canada, UK & More',
                'badge' => 'Google 741 Google reviews',
                'reviews' => $googleReviews,
            ],
        ]);

        // PAGE 5: Student Accommodation Service Page
        $accPage = Page::updateOrCreate(
            ['slug' => 'services/student-accommodation'],
            [
                'title' => 'Student Accommodation Service',
                'template' => 'service',
                'status' => 'published',
                'published_at' => now(),
                'author_id' => $superAdmin->id,
            ]
        );

        SeoMeta::updateOrCreate(
            ['page_id' => $accPage->id],
            [
                'seo_title' => 'Student Accommodation Support Abroad | Vihaan Overseas Gandhinagar',
                'meta_description' => 'Find safe, affordable, and convenient student accommodation abroad. We provide private rooms, rental apartments, paying guest facilities, and local homestays.',
                'canonical_url' => url('/services/student-accommodation'),
                'robots_index' => true,
                'robots_follow' => true,
                'og_title' => 'Make a Home Away From Home | Student Accommodation Service',
                'og_description' => 'Reliable accommodation partners providing safe student apartments, paying guest facilities with Indian families, and verified homestays.',
                'og_image' => 'assets/home/Study-abroad-min.png',
                'sitemap_include' => true,
                'sitemap_priority' => 0.8,
            ]
        );

        PageSection::where('page_id', $accPage->id)->delete();
        PageSection::create([
            'page_id' => $accPage->id,
            'section_type' => 'service_hero',
            'section_title' => 'Accommodation Hero',
            'sort_order' => 1,
            'is_active' => true,
            'data' => [
                'headline_top' => 'Make a Home',
                'headline_highlight' => 'Away From Home',
                'headline_bottom' => '',
                'subtitle' => 'We’ll help you choose a place to study abroad with affordability and convenience - to feel like home!',
                'button_text' => 'Get Accommodation Options',
                'button_url' => '#consultation-form',
                'image' => 'assets/home/Study-abroad-min.png',
            ],
        ]);

        PageSection::create([
            'page_id' => $accPage->id,
            'section_type' => 'service_detail',
            'section_title' => 'Get Best Abroad Accommodation Options',
            'sort_order' => 2,
            'is_active' => true,
            'data' => [
                'badge' => 'Student-Accommodation Service',
                'heading' => 'Get Best Abroad Accommodation Options',
                'content' => "We’ve seen students struggling to find affordable and convenient stay options in abroad countries. To wipe out the accommodation worries, we help students with our easily accessible accommodations.\n\nWe are partnered with some of the most reliable accommodations to get you a safe place to stay in foreign countries. We offer multiple stay options such as homestays, student rental apartments, paying guest facilities with Indian families, etc with basic furnishing, internet connectivity, and security measures to make you feel less familiar.",
                'bullet_points_title' => 'Best Student Accommodation Options We Provide…',
                'bullet_points' => [
                    ['title' => 'Private Rooms', 'desc' => 'Individual dedicated student rooms offering quiet study spaces and full privacy.'],
                    ['title' => 'Rental Apartments', 'desc' => 'Shared or independent apartments with modern kitchenettes and student amenities.'],
                    ['title' => 'Paying Guest Facilities', 'desc' => 'Comfortable PG stays often with warm Indian families and homestyle meals.'],
                    ['title' => 'Local Home Stays', 'desc' => 'Cultural immersion stays with verified native families near your university campus.'],
                ],
            ],
        ]);

        PageSection::create([
            'page_id' => $accPage->id,
            'section_type' => 'stats_counter',
            'section_title' => 'Accommodation Stats',
            'sort_order' => 3,
            'is_active' => true,
            'data' => [
                'stats' => [
                    ['number' => '5200+', 'label' => 'Visa Approvals', 'icon' => 'passport'],
                    ['number' => '10+', 'label' => 'Years of Experience', 'icon' => 'calendar'],
                    ['number' => '14200+', 'label' => 'Students Success', 'icon' => 'academic-cap'],
                    ['number' => '97%', 'label' => 'Success Rate', 'icon' => 'chart-bar'],
                ],
            ],
        ]);

        PageSection::create([
            'page_id' => $accPage->id,
            'section_type' => 'testimonials',
            'section_title' => 'Accommodation Testimonials',
            'sort_order' => 4,
            'is_active' => true,
            'data' => [
                'heading' => 'The Ones Who Truly Believed in Us!',
                'subheading' => 'Vihaan Overseas Pvt. Ltd. - Overseas Education Consultants, IELTS & PTE Classes in Gandhinagar | USA, Canada, UK & More',
                'badge' => 'Google 741 Google reviews',
                'reviews' => $googleReviews,
            ],
        ]);

        // PAGE 6: Pre-departure Support Service Page
        $prepPage = Page::updateOrCreate(
            ['slug' => 'services/pre-departure-support'],
            [
                'title' => 'Pre-departure Support',
                'template' => 'service',
                'status' => 'published',
                'published_at' => now(),
                'author_id' => $superAdmin->id,
            ]
        );

        SeoMeta::updateOrCreate(
            ['page_id' => $prepPage->id],
            [
                'seo_title' => 'Pre-departure Student Support & Briefing | Vihaan Overseas Gandhinagar',
                'meta_description' => 'Complete pre-departure briefing with strict guidelines, cultural training, document checklists, banking tips, and packing essentials for a smooth overseas transition.',
                'canonical_url' => url('/services/pre-departure-support'),
                'robots_index' => true,
                'robots_follow' => true,
                'og_title' => 'Stressed About Settling in New Country? Pre-departure Support',
                'og_description' => 'Side the stress of settling in a new country with our complete pre-departure briefing and essential post-arrival tips.',
                'og_image' => 'assets/home/Student-Visa-Consultant-2.png',
                'sitemap_include' => true,
                'sitemap_priority' => 0.8,
            ]
        );

        PageSection::where('page_id', $prepPage->id)->delete();
        PageSection::create([
            'page_id' => $prepPage->id,
            'section_type' => 'service_hero',
            'section_title' => 'Pre-departure Hero',
            'sort_order' => 1,
            'is_active' => true,
            'data' => [
                'headline_top' => 'Stressed About',
                'headline_highlight' => 'Settling in New Country?',
                'headline_bottom' => '',
                'subtitle' => 'Side the stress of settling in a new country with our complete pre-departure briefing with strict guidelines and essential tips to follow.',
                'button_text' => 'Get Guidelines',
                'button_url' => '#consultation-form',
                'image' => 'assets/home/Student-Visa-Consultant-2.png',
            ],
        ]);

        PageSection::create([
            'page_id' => $prepPage->id,
            'section_type' => 'service_detail',
            'section_title' => 'Pre-departure Student Assistance For Best Post-arrival Experience!',
            'sort_order' => 2,
            'is_active' => true,
            'data' => [
                'badge' => 'Student-Pre-Departure-Service',
                'heading' => 'Pre-departure Student Assistance For Best Post-arrival Experience!',
                'content' => "Securing admission and obtaining your student visa - the process doesn’t end here. We think at the point where students face issues with settling in a new country with a different environment and culture, battling hard to blend themselves in a foreign country.\n\nWe at Vihaan Overseas, don’t just pass on the students after the admission and student visa process, we conduct pre-departure sessions with a detailed briefing on what they’re about to face in a journey and how can they make it a smooth transition to a new country with norms of any institute or university and country respective guidelines.",
                'bullet_points_title' => 'Our Pre-departure Briefing Sessions Are Filled With…',
                'bullet_points' => [
                    ['title' => 'Cultural Training', 'desc' => 'Understanding local customs, etiquette, and academic culture in your destination.'],
                    ['title' => 'Health & Safety Tips', 'desc' => 'Emergency protocols, local insurance procedures, and mental wellbeing resources.'],
                    ['title' => 'Student Life Insights', 'desc' => 'Part-time job regulations, campus clubs, public transport, and grocery shopping tips.'],
                    ['title' => 'Legalities of Country', 'desc' => 'Visa condition compliance, biometric registrations, and work hour restrictions.'],
                    ['title' => 'Documents Checklist', 'desc' => 'Immigration document packet, attested academic transcripts, and medical records.'],
                    ['title' => 'Money Exchange & Banking', 'desc' => 'Opening international bank accounts, forex cards, and cost-effective money transfers.'],
                    ['title' => 'Packing Essentials', 'desc' => 'Weather-appropriate clothing, adapters, approved medications, and culinary basics.'],
                ],
            ],
        ]);

        PageSection::create([
            'page_id' => $prepPage->id,
            'section_type' => 'stats_counter',
            'section_title' => 'Pre-departure Stats',
            'sort_order' => 3,
            'is_active' => true,
            'data' => [
                'stats' => [
                    ['number' => '5200+', 'label' => 'Visa Approvals', 'icon' => 'passport'],
                    ['number' => '10+', 'label' => 'Years of Experience', 'icon' => 'calendar'],
                    ['number' => '14200+', 'label' => 'Students Success', 'icon' => 'academic-cap'],
                    ['number' => '97%', 'label' => 'Success Rate', 'icon' => 'chart-bar'],
                ],
            ],
        ]);

        PageSection::create([
            'page_id' => $prepPage->id,
            'section_type' => 'testimonials',
            'section_title' => 'Testimonials',
            'sort_order' => 4,
            'is_active' => true,
            'data' => [
                'heading' => 'The Ones Who Truly Believed in Us!',
                'subheading' => 'Vihaan Overseas Pvt. Ltd. - Overseas Education Consultants, IELTS & PTE Classes in Gandhinagar | USA, Canada, UK & More',
                'badge' => 'Google 741 Google reviews',
                'reviews' => $googleReviews,
            ],
        ]);

        // PAGE 7: Coaching Page
        $coachPage = Page::updateOrCreate(
            ['slug' => 'coaching'],
            [
                'title' => 'IELTS & PTE Coaching in Gandhinagar',
                'template' => 'coaching',
                'status' => 'published',
                'published_at' => now(),
                'author_id' => $superAdmin->id,
            ]
        );

        SeoMeta::updateOrCreate(
            ['page_id' => $coachPage->id],
            [
                'seo_title' => 'Best IELTS & PTE Coaching Classes in Gandhinagar | Vihaan Overseas',
                'meta_description' => 'Prepare for IELTS and PTE with IDP and British Council certified mentors in Gandhinagar. Daily interactive sessions, weekly mock tests, 1:1 speaking practice.',
                'canonical_url' => url('/coaching'),
                'robots_index' => true,
                'robots_follow' => true,
                'og_title' => 'Best IELTS & PTE Coaching Centre in Gandhinagar | Vihaan Overseas',
                'og_description' => 'Over 5000+ students coached with proven band 7+ and 8+ results in IELTS and 70+ in PTE.',
                'og_image' => 'assets/home/Vihaan-IELTS-and-PTE-Coaching.webp',
                'sitemap_include' => true,
                'sitemap_priority' => 0.9,
            ]
        );

        // PAGE 8: Services Overview Page
        $servicesPage = Page::updateOrCreate(
            ['slug' => 'services'],
            [
                'title' => 'Our Services',
                'template' => 'default',
                'status' => 'published',
                'published_at' => now(),
                'author_id' => $superAdmin->id,
            ]
        );

        SeoMeta::updateOrCreate(
            ['page_id' => $servicesPage->id],
            [
                'seo_title' => 'Overseas Education Consulting Services | Vihaan Overseas Gandhinagar',
                'meta_description' => 'Explore end-to-end study abroad services: Career Counseling, University Admissions, Visa Guidance, Accommodation, Pre-Departure, and Loan Assistance.',
                'canonical_url' => url('/services'),
                'robots_index' => true,
                'robots_follow' => true,
                'sitemap_include' => true,
                'sitemap_priority' => 0.8,
            ]
        );

        // Additional Services: Visa Guidance, University Admission, Education Loan
        $extraServices = [
            'services/visa-guidance' => [
                'title' => 'Visa Guidance & Assistance',
                'meta_desc' => '97% student visa success rate. Professional visa documentation, financial file preparation, and mock interview coaching at Vihaan Overseas.',
                'hero_subtitle' => 'Comprehensive guidance and mock interview preparation for seamless visa approval.',
            ],
            'services/university-admission' => [
                'title' => 'University Admission & Course Selection',
                'meta_desc' => 'Find the perfect program and university matching your academic profile and budget. Direct ties with institutions across 15+ countries.',
                'hero_subtitle' => 'Personalized university shortlisting and error-free application processing.',
            ],
            'services/education-loan' => [
                'title' => 'Education Loan Support & Financial Aid',
                'meta_desc' => 'Hassle-free education loan assistance through partnerships with leading nationalized banks and NBFCs with low interest rates.',
                'hero_subtitle' => 'Unlocking your education financing with collateral and non-collateral loan options.',
            ],
        ];

        foreach ($extraServices as $slug => $data) {
            $p = Page::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $data['title'],
                    'template' => 'service',
                    'status' => 'published',
                    'published_at' => now(),
                    'author_id' => $superAdmin->id,
                ]
            );

            SeoMeta::updateOrCreate(
                ['page_id' => $p->id],
                [
                    'seo_title' => $data['title'] . ' | Vihaan Overseas Gandhinagar',
                    'meta_description' => $data['meta_desc'],
                    'canonical_url' => url('/' . $slug),
                    'robots_index' => true,
                    'robots_follow' => true,
                    'sitemap_include' => true,
                    'sitemap_priority' => 0.8,
                ]
            );

            PageSection::where('page_id', $p->id)->delete();
            PageSection::create([
                'page_id' => $p->id,
                'section_type' => 'service_hero',
                'section_title' => $data['title'],
                'sort_order' => 1,
                'is_active' => true,
                'data' => [
                    'headline_top' => 'Expert',
                    'headline_highlight' => $data['title'],
                    'headline_bottom' => '',
                    'subtitle' => $data['hero_subtitle'],
                    'button_text' => 'Get Free Consultation',
                    'button_url' => '#consultation-form',
                    'image' => 'assets/home/Student-Visa-Consultant-2.png',
                ],
            ]);

            PageSection::create([
                'page_id' => $p->id,
                'section_type' => 'stats_counter',
                'section_title' => 'Key Stats',
                'sort_order' => 2,
                'is_active' => true,
                'data' => [
                    'stats' => [
                        ['number' => '5200+', 'label' => 'Visa Approvals', 'icon' => 'passport'],
                        ['number' => '10+', 'label' => 'Years of Experience', 'icon' => 'calendar'],
                        ['number' => '14200+', 'label' => 'Students Success', 'icon' => 'academic-cap'],
                        ['number' => '97%', 'label' => 'Success Rate', 'icon' => 'chart-bar'],
                    ],
                ],
            ]);
        }

        // PAGE 9: Countries Hub & Specific Country Pages
        $destPage = Page::updateOrCreate(
            ['slug' => 'study-abroad'],
            [
                'title' => 'Study Abroad Destinations',
                'template' => 'default',
                'status' => 'published',
                'published_at' => now(),
                'author_id' => $superAdmin->id,
            ]
        );

        SeoMeta::updateOrCreate(
            ['page_id' => $destPage->id],
            [
                'seo_title' => 'Top Study Abroad Destinations | Study in USA, UK, Canada, Australia & Europe',
                'meta_description' => 'Explore premier overseas education destinations: USA, UK, Canada, Australia, Germany, Ireland, France, Finland, Poland, Malta, and New Zealand.',
                'canonical_url' => url('/study-abroad'),
                'robots_index' => true,
                'robots_follow' => true,
                'sitemap_include' => true,
                'sitemap_priority' => 0.9,
            ]
        );

        $countriesData = [
            'usa' => ['name' => 'USA', 'title' => 'Study in USA', 'image' => 'assets/home/Study-in-USA-2.jpg', 'flag' => 'assets/country/country-flags/united-states.png', 'desc' => 'The United States offers world-leading research universities, thousands of degree specializations, and post-study Optional Practical Training (OPT) for up to 3 years.'],
            'uk' => ['name' => 'United Kingdom', 'title' => 'Study in UK', 'image' => 'assets/home/Study-in-UK.jpg', 'flag' => 'assets/country/country-flags/united-kingdom.png', 'desc' => 'World-renowned historical institutions, intensive 1-year master’s courses saving you both tuition and living costs, and a 2-year Graduate Route work visa.'],
            'canada' => ['name' => 'Canada', 'title' => 'Study in Canada', 'image' => 'assets/home/Study-in-Canada.jpg', 'flag' => 'assets/country/country-flags/Canada.png', 'desc' => 'Consistently ranked among the best countries to live in, with affordable tuition, vibrant campus multiculturalism, and favorable Post-Graduation Work Permits (PGWP).'],
            'australia' => ['name' => 'Australia', 'title' => 'Study in Australia', 'image' => 'assets/home/Study-in-Australia.jpg', 'flag' => 'assets/country/country-flags/australia.png', 'desc' => 'Home to 7 of the world’s top 100 universities, generous post-study work rights, high standard of living, and thriving multinational industry hubs.'],
            'germany' => ['name' => 'Germany', 'title' => 'Study in Germany', 'image' => 'assets/home/Study-in-Germany.jpg', 'flag' => 'assets/country/country-flags/germany.png', 'desc' => 'Zero or negligible tuition fees in public universities, world-class engineering and STEM programs, and an 18-month job seeker visa for international graduates.'],
            'ireland' => ['name' => 'Ireland', 'title' => 'Study in Ireland', 'image' => 'assets/home/Study-in-Ireland.jpg', 'flag' => 'assets/country/country-flags/ireland.png', 'desc' => 'The Silicon Valley of Europe hosting European headquarters of Google, Apple, and Pfizer, with 2-year stay-back options for master’s degree holders.'],
            'france' => ['name' => 'France', 'title' => 'Study in France', 'image' => 'assets/home/Study-in-France.jpg', 'flag' => 'assets/country/country-flags/france.png', 'desc' => 'World-class Grand Écoles and universities offering English-taught programs in business, technology, culinary arts, and engineering with subsidized accommodation.'],
            'finland' => ['name' => 'Finland', 'title' => 'Study in Finland', 'image' => 'assets/home/Study-in-Finland.jpg', 'flag' => 'assets/country/country-flags/finland.png', 'desc' => 'World’s most acclaimed education model focusing on critical thinking, happiness, and high-tech research, paired with post-study residence permits.'],
            'poland' => ['name' => 'Poland', 'title' => 'Study in Poland', 'image' => 'assets/home/Study-in-poland.jpg', 'flag' => 'assets/country/country-flags/poland.png', 'desc' => 'High European academic standards with very low cost of living and tuition fees. Renowned for medical (MBBS), IT, and business management courses in English.'],
            'malta' => ['name' => 'Malta', 'title' => 'Study in Malta', 'image' => 'assets/home/Study-in-Malta.jpg', 'flag' => 'assets/country/country-flags/malta.png', 'desc' => 'English-speaking Mediterranean archipelago with an affordable fee structure, high safety ranking, and seamless Schengen travel privileges.'],
            'new-zealand' => ['name' => 'New Zealand', 'title' => 'Study in New Zealand', 'image' => 'assets/home/Study-in-Newzealand.jpg', 'flag' => 'assets/country/country-flags/new-zealand.png', 'desc' => 'Safe, welcoming, and scenic country where all 8 universities rank in the QS World Top 3%, with up to 3 years of post-study open work rights.'],
        ];

        foreach ($countriesData as $cSlug => $cData) {
            $p = Page::updateOrCreate(
                ['slug' => 'study-abroad/' . $cSlug],
                [
                    'title' => $cData['title'],
                    'template' => 'country',
                    'status' => 'published',
                    'published_at' => now(),
                    'author_id' => $superAdmin->id,
                    'content_json' => [
                        'country_name' => $cData['name'],
                        'image' => $cData['image'],
                        'flag' => $cData['flag'],
                        'description' => $cData['desc'],
                    ],
                ]
            );

            SeoMeta::updateOrCreate(
                ['page_id' => $p->id],
                [
                    'seo_title' => $cData['title'] . ' Consultants in Gandhinagar | Vihaan Overseas',
                    'meta_description' => 'Planning to ' . strtolower($cData['title']) . '? Get expert university shortlisting, documentation, scholarship advice, and visa approval support at Vihaan Overseas.',
                    'canonical_url' => url('/study-abroad/' . $cSlug),
                    'robots_index' => true,
                    'robots_follow' => true,
                    'og_title' => $cData['title'] . ' | Vihaan Overseas Pvt. Ltd.',
                    'og_description' => $cData['desc'],
                    'og_image' => $cData['image'],
                    'sitemap_include' => true,
                    'sitemap_priority' => 0.8,
                ]
            );
        }

        // PAGE 10: Contact Us Page
        $contactPage = Page::updateOrCreate(
            ['slug' => 'contact-us'],
            [
                'title' => 'Contact Us',
                'template' => 'contact',
                'status' => 'published',
                'published_at' => now(),
                'author_id' => $superAdmin->id,
            ]
        );

        SeoMeta::updateOrCreate(
            ['page_id' => $contactPage->id],
            [
                'seo_title' => 'Contact Us | Vihaan Overseas Pvt. Ltd. Gandhinagar Office',
                'meta_description' => 'Get in touch with Vihaan Overseas at Pramukh Arcade, Kudasan, Gandhinagar. Call +91 9898487038 or +91 9898487058 to book your free counseling session.',
                'canonical_url' => url('/contact-us'),
                'robots_index' => true,
                'robots_follow' => true,
                'og_title' => 'Contact Vihaan Overseas Pvt. Ltd. Gandhinagar',
                'og_description' => 'A-314, Pramukh Arcade, Nr. Reliance Cross Road, Kudasan, Gandhinagar - 382421. Reach out for expert study abroad counseling.',
                'sitemap_include' => true,
                'sitemap_priority' => 0.9,
            ]
        );

        // PAGE 11: Privacy Policy
        $privacyPage = Page::updateOrCreate(
            ['slug' => 'privacy-policy'],
            [
                'title' => 'Privacy Policy',
                'template' => 'legal',
                'status' => 'published',
                'published_at' => now(),
                'author_id' => $superAdmin->id,
                'content_json' => [
                    'body' => "At Vihaan Overseas Pvt. Ltd., accessible from vihaanoverseas.com, one of our main priorities is the privacy of our visitors. This Privacy Policy document contains types of information that is collected and recorded by Vihaan Overseas and how we use it.\n\nIf you have additional questions or require more information about our Privacy Policy, do not hesitate to contact us at info@vihaanoverseas.com.\n\nWe collect personal information such as Name, Email, Phone Number, City, Education details, and Country preference solely for the purpose of evaluating your profile and providing accurate study-abroad guidance and counseling.\n\nWe do not sell, trade, or otherwise transfer to outside parties your personally identifiable information.",
                ],
            ]
        );

        SeoMeta::updateOrCreate(
            ['page_id' => $privacyPage->id],
            [
                'seo_title' => 'Privacy Policy | Vihaan Overseas Pvt. Ltd.',
                'meta_description' => 'Read the official Privacy Policy of Vihaan Overseas Private Limited.',
                'canonical_url' => url('/privacy-policy'),
                'robots_index' => true,
                'robots_follow' => true,
                'sitemap_include' => true,
                'sitemap_priority' => 0.3,
            ]
        );

        // PAGE 12: Terms and Conditions
        $termsPage = Page::updateOrCreate(
            ['slug' => 'terms-and-conditions'],
            [
                'title' => 'Terms and Conditions',
                'template' => 'legal',
                'status' => 'published',
                'published_at' => now(),
                'author_id' => $superAdmin->id,
                'content_json' => [
                    'body' => "Welcome to Vihaan Overseas Pvt. Ltd. These terms and conditions outline the rules and regulations for the use of Vihaan Overseas Website.\n\nBy accessing this website we assume you accept these terms and conditions. Do not continue to use Vihaan Overseas if you do not agree to take all of the terms and conditions stated on this page.\n\nAll content, logos, course descriptions, and materials provided on this website are the intellectual property of Vihaan Overseas Pvt. Ltd. and protected by applicable copyright and trademark laws.\n\nVisa decisions and university admissions are at the sole discretion of respective foreign embassies, high commissions, and academic institutions.",
                ],
            ]
        );

        SeoMeta::updateOrCreate(
            ['page_id' => $termsPage->id],
            [
                'seo_title' => 'Terms and Conditions | Vihaan Overseas Pvt. Ltd.',
                'meta_description' => 'Terms of service and user agreements for Vihaan Overseas Private Limited.',
                'canonical_url' => url('/terms-and-conditions'),
                'robots_index' => true,
                'robots_follow' => true,
                'sitemap_include' => true,
                'sitemap_priority' => 0.3,
            ]
        );

        // 7. Audit log initial record
        AuditLog::create([
            'user_id' => $superAdmin->id,
            'user_name' => $superAdmin->name,
            'action' => 'initialized',
            'entity_type' => 'System',
            'entity_id' => 1,
            'description' => 'System seeded with full Vihaan Overseas content, assets, SEO metadata, menus, and administrator roles.',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Seeder',
            'created_at' => now(),
        ]);
    }
}
