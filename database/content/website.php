<?php

// Installation content only. Public requests read the saved database records.
$block = fn (string $type, array $data) => ['type' => $type, 'enabled' => true, 'data' => $data];
$banner = fn ($title, $subtitle, $eyebrow = 'VIHAAN OVERSEAS') => $block('banner', compact('title', 'subtitle', 'eyebrow'));
$consultation = fn ($heading = 'Take a Step Forward in Right Direction!') => $block('consultation', [
    'heading' => $heading, 'description' => 'Tell us about your plans. Our team will help you explore your options and prepare your next steps.',
    'form_title' => 'Book your free counselling', 'form_subtitle' => 'Your ambition. Our guidance. Let’s make a plan.', 'button_text' => 'Send my enquiry',
]);
$reviews = $block('reviews', [
    'heading' => 'The Ones Who Truly Believed in Us!',
    'description' => 'Vihaan Overseas Pvt. Ltd. - Overseas Education Consultants, IELTS & PTE Classes in Gandhinagar | USA, Canada, UK & More',
    'items' => array_slice(require __DIR__.'/coaching-reviews.php', 0, 2),
]);
$stats = $block('stats', ['items' => [
    ['setting' => 'stat_visa_approvals', 'label' => 'Visa approvals', 'icon' => 'passport'],
    ['setting' => 'stat_years_experience', 'label' => 'Years of experience', 'icon' => 'globe'],
    ['setting' => 'stat_students_counseled', 'label' => 'Students counselled', 'icon' => 'graduate'],
    ['setting' => 'stat_success_rate', 'label' => 'Success rate', 'icon' => 'shield'],
]]);
$countries = [
    ['USA', 'usa', 'Study-in-USA-2.jpg', 'united-states.png', 'A place for big ideas and new perspectives.'],
    ['Australia', 'australia', 'Study-in-Australia.jpg', 'australia.png', 'Explore your education options in Australia.'],
    ['Poland', 'poland', 'Study-in-poland.jpg', 'poland.png', 'Find your next chapter in the heart of Europe.'],
    ['Canada', 'canada', 'Study-in-Canada.jpg', 'Canada.png', 'Bring your ambitions to a new learning environment.'],
    ['New Zealand', 'new-zealand', 'Study-in-Newzealand.jpg', 'new-zealand.png', 'Discover a fresh perspective on learning.'],
    ['Germany', 'germany', 'Study-in-Germany.jpg', 'germany.png', 'Make space for new ideas and possibilities.'],
    ['UK', 'uk', 'Study-in-UK.jpg', 'united-kingdom.png', 'Explore a new chapter in your academic journey.'],
    ['France', 'france', 'Study-in-France.jpg', 'france.png', 'Learn, explore, and broaden your perspective.'],
    ['Malta', 'malta', 'Study-in-Malta.jpg', 'malta.png', 'Explore your study options in the Mediterranean.'],
    ['Ireland', 'ireland', 'Study-in-Ireland.jpg', 'ireland.png', 'Take your next step with a clear study plan.'],
    ['Finland', 'finland', 'Study-in-Finland.jpg', 'finland.png', 'Discover an inspiring place to learn.'],
];
$countryCards = array_map(fn ($c) => ['title' => 'Study in '.$c[0], 'url' => '/study-abroad/'.$c[1], 'image' => 'assets/home/'.$c[2], 'flag' => 'assets/country/country-flags/'.$c[3], 'description' => $c[4]], $countries);
$serviceDefinitions = [
    ['Career Counselling', 'career-counseling', 'chat', 'Find the course and career path that feel right for you.', 'Your study plan should reflect your academic background, interests, budget, and long-term ambitions. We help you bring these together and identify practical next steps.'],
    ['Student Accommodation', 'student-accommodation', 'home', 'Prepare for a comfortable home away from home.', 'Explore accommodation choices, location, budget, and the practical questions to ask before arranging your stay abroad.'],
    ['Pre-departure Support', 'pre-departure-support', 'plane', 'Feel prepared for your first day in a new country.', 'Talk through travel preparation, important documents, packing, arrival arrangements, and the everyday details of your move.'],
    ['Health Insurance', 'health-insurance', 'shield', 'Understand your cover before you travel.', 'We help you identify the insurance questions to check for your study destination, institution, and circumstances, and understand the information you need before selecting cover.'],
    ['Visa Assistance', 'visa-guidance', 'passport', 'Approach your student visa application with clarity.', 'Our team helps you organise your application documents and understand the steps relevant to your destination. Requirements depend on your circumstances and the current official guidance; outcomes are decided by the relevant authorities.'],
    ['University Admission Process', 'university-admission', 'graduate', 'Bring your ambitions and application together.', 'We support course shortlisting, application preparation, document organisation, and communication about your admission process.'],
    ['Financial Aid', 'education-loan', 'bank', 'Build a realistic plan for your education costs.', 'Plan for tuition, accommodation, travel, insurance, and living costs. Discuss education funding options and the information needed to explore available financial support.'],
];
$serviceCards = array_map(fn ($s) => ['title' => $s[0], 'url' => '/services/'.$s[1], 'icon' => $s[2], 'description' => $s[3]], $serviceDefinitions);
$faqItems = [
    ['question' => 'How can a study abroad consultant help me?', 'answer' => 'We help you evaluate your profile, shortlist courses and universities, prepare applications, explore education funding, and navigate your student visa and departure. Your counsellor helps you understand each step and what to prepare.'],
    ['question' => 'Can you help me prepare for IELTS or PTE?', 'answer' => 'Yes. Our Gandhinagar centre offers IELTS and PTE preparation with practice materials, mock tests, individual feedback, and guidance from experienced mentors. Contact us to discuss your target score and a suitable batch.'],
    ['question' => 'Which country is right for my studies?', 'answer' => 'The right destination depends on your academic background, preferred course, budget, and career plans. We help you compare options and build a plan suited to your individual goals.'],
    ['question' => 'How much does it cost to study abroad?', 'answer' => 'Costs vary by destination, university, course, and lifestyle. Your budget should include tuition, accommodation, daily expenses, travel, and insurance. We can help you plan these costs and explore funding options.'],
    ['question' => 'When should I start planning my study abroad journey?', 'answer' => 'Ideally, begin around a year before your intended intake to allow time for research, language tests, applications, and visa preparation. If your intake is sooner, speak to us about your timeline.'],
];
$pages = [];
$add = function ($slug, $title, $blocks, $extra = [], $seo = []) use (&$pages) {
    $pages[$slug] = ['title' => $title, 'content' => array_merge(['blocks' => $blocks], $extra), 'seo' => $seo];
};
$add('home', 'Home', [
    $block('hero', ['eyebrow' => 'YOUR FUTURE, WITHOUT BORDERS', 'heading' => "Go beyond\nthe dreams.", 'description' => 'Big dreams deserve the right direction. Your journey from Gandhinagar to the world starts here.', 'image' => 'assets/home/Slider-BG.jpg', 'button_text' => 'Begin your journey', 'button_url' => '/contact-us#consultation-form', 'trust' => 'ICEF-accredited guidance. A little clarity. A world of possibilities.']),
    $block('pathways', ['items' => [
        ['title' => 'Study abroad', 'url' => '/study-abroad', 'image' => 'assets/home/hero/pathway-study-abroad.webp'],
        ['title' => 'Vihaan coaching', 'url' => '/coaching', 'image' => 'assets/home/hero/pathway-coaching.webp'],
        ['title' => 'Knowledge Center', 'url' => '/knowledge-center', 'image' => 'assets/home/hero/pathway-knowledge-centre.webp'],
        ['title' => 'Career guidance', 'url' => '/services/career-counseling', 'image' => 'assets/home/hero/pathway-career-guidance.webp'],
    ]]),
    $block('intro', ['eyebrow' => 'MORE THAN JUST COUNSELLING', 'heading' => 'A big future. A personal approach.', 'subheading' => 'Your trusted study abroad consultant in Gandhinagar.', 'paragraphs' => ['Studying abroad is a big step. We make it feel a little simpler. At Vihaan Overseas, we bring your ambitions, the right education, and a clear plan together.', 'From choosing your course to preparing for IELTS or PTE, from university applications to your first day abroad — we’re by your side through it all.'], 'image' => 'assets/home/Student-Visa-Consultant-2.png', 'image_position' => 'right', 'button_text' => 'Get to know Vihaan', 'button_url' => '/about-us']),
    $block('destinations', ['eyebrow' => 'A WORLD WAITING FOR YOU', 'heading' => 'Where will your ambition take you?', 'description' => 'World-class education. New perspectives. Find the place you’ll call your next chapter.', 'items' => $countryCards]),
    $consultation('Your next chapter starts with hello.'), $stats,
    $block('home_services', ['eyebrow' => 'EVERY STEP, TAKEN CARE OF', 'heading' => 'Comprehensive Study Abroad Services', 'heading_accent' => 'Study Abroad Services', 'description' => 'There’s a lot that goes into going abroad. That’s why we’re here for more than the application.', 'items' => require __DIR__.'/home-services.php']),
    $block('coaching', ['eyebrow' => 'PREPARE HERE. GO ANYWHERE.', 'heading' => 'Your dream score. Our shared goal.', 'description' => 'Build the skills and confidence for your next step with IELTS & PTE coaching in Gandhinagar.', 'image' => 'assets/home/hero/coaching-section.webp', 'button_text' => 'Find your coaching programme', 'button_url' => '/coaching', 'courses' => [
        ['title' => 'IELTS, made clearer.', 'items' => ['Weekly mock tests', 'One-to-one practice', 'Progress check reports', 'Experienced mentors']],
        ['title' => 'PTE, with a plan.', 'items' => ['Structured preparation', 'Latest practice materials', 'Interactive lectures', 'Personalised feedback']],
    ]]), $reviews,
    $block('cta', ['heading' => 'Give your study abroad dreams their wings.', 'description' => 'You dream it. We help you get there.', 'button_text' => 'Let’s make it happen', 'button_url' => '/contact-us#consultation-form']),
    $block('faqs', ['heading' => 'Big plans. Good questions.', 'description' => 'Wondering where to begin? Let’s clear a few things up.', 'items' => $faqItems]),
]);
$add('about-us', 'About Us', [
    $banner('Vihaan Overseas Pvt. Ltd.', 'Your Flyover Friend For Study Abroad Journey', 'ABOUT VIHAAN'),
    $block('intro', ['eyebrow' => 'YOUR GLOBAL EDUCATION PARTNER', 'heading' => 'Taking Leadership in Assisting Students For Abroad Education', 'subheading' => '', 'paragraphs' => [
        'Vihaan Overseas Pvt. Ltd. is an unrivaled study abroad consultant for guiding students toward their study abroad dreams. As a team, we take pride in supporting the study aspirants like you throughout the procedure.',
        'Our end-to-end support leads students to the right path. We take a stand in providing students with what is right for them and open doors to the other side of life.',
    ], 'image' => 'assets/home/Slider-BG.jpg', 'image_position' => 'left', 'button_text' => 'Meet your possibilities', 'button_url' => '#consultation-form']),
    $stats, $consultation(),
    $block('story', ['eyebrow' => 'SINCE 2013', 'heading' => 'Simplifying Study Abroad Dreams', 'paragraphs' => [
        'At Vihaan Overseas Private Limited, we are dedicated to making international education accessible, transparent, and successful for students aspiring to study abroad. Since our establishment in 2013, we have helped hundreds of students navigate the complex process of overseas education and achieve their academic and career goals.',
        'Our mission is to provide personalized guidance and end-to-end support throughout the study abroad journey. From selecting the right country, course, and institution to assisting with admissions, visa applications, accommodation, and pre-departure preparations, we ensure that every student receives professional and reliable assistance at every stage.',
        "Our experienced team of education counselors carefully evaluates each student's academic background, career aspirations, financial profile, and personal preferences to recommend the most suitable study destinations and institutions. We believe that every student is unique, and therefore, every study abroad plan should be tailored to their individual goals.",
        'In addition to overseas education consulting, Vihaan Overseas offers comprehensive IELTS and PTE preparation through experienced and qualified trainers. Our coaching programs are designed to help students achieve their target scores with confidence through structured learning, regular assessments, and personalized mentoring.',
        'We continuously stay informed about global education trends, immigration policies, scholarship opportunities, and changing admission requirements to provide students with accurate and up-to-date guidance. Our commitment to professionalism, integrity, and student success has made us a trusted name in overseas education consulting.',
        'At Vihaan Overseas Private Limited, we do more than process applications—we help shape futures. Whether you are planning to study in Canada, the United Kingdom, Australia, New Zealand, the United States, Europe, or other leading study destinations, our team is here to guide you every step of the way.',
    ], 'closing' => 'Your Global Education Partner Since 2013.', 'badge_image' => 'assets/home/0010J00002C7xhOQAR_badge (1).webp']),
    $reviews,
    $block('founder', ['heading' => 'Meet the Founder', 'name' => 'Dipalkumar Chavelikar', 'role' => 'Founder - Vihaan Overseas Pvt. Ltd.', 'image' => 'assets/About/Dipalkumar-Chavelikar.png', 'paragraphs' => [
        'Dipalkumar Chavelikar is the visionary Founder of Vihaan Overseas Pvt. Ltd., a leading consultancy dedicated to helping students achieve their dreams of international education. With years of hands-on experience and deep knowledge of global university systems, he has successfully guided hundreds of aspirants through the complex processes of admissions, visas, and career planning.',
        'His student-first approach, ethical practices, and result-oriented counselling have established Vihaan Overseas as a trusted name among students and parents alike. Under his leadership, the organisation has built strong networks with reputed institutions across countries like the USA, UK, Canada, Australia, and more.',
        'Beyond just education consulting, Dipalkumar is passionate about empowering young individuals to make informed choices that align with their long-term goals. His dedication to transparency, excellence, and personalised guidance continues to inspire both his team and the students he mentors.',
    ]]),
]);
$add('study-abroad', 'Study Abroad Destinations', [$banner('One ambition. A world of destinations.', 'Find the right country for your next chapter.'), $block('cards', ['heading' => 'Explore your study destinations', 'description' => 'Compare your options with personal guidance from our team.', 'items' => $countryCards]), $consultation()]);
foreach ($countries as [$name, $slug, $image, $flag, $description]) {
    $add('study-abroad/'.$slug, 'Study in '.$name, [
        $banner('Study in '.$name, $description, 'YOUR NEXT CHAPTER'),
        $block('intro', ['heading' => 'Plan your education in '.$name, 'subheading' => 'A study plan shaped around you.', 'eyebrow' => 'EXPLORE YOUR POSSIBILITIES', 'paragraphs' => ['Choosing a destination begins with understanding your goals. Our counsellors help you explore courses, compare institutions, plan your budget, and prepare your application.', 'Bring your academic background, preferred subject, intended intake, and questions. Together, we can build a shortlist and map out the documents and next steps for your individual plan.'], 'image' => 'assets/home/'.$image, 'image_position' => 'right', 'button_text' => 'Discuss studying in '.$name, 'button_url' => '#consultation-form']),
        $block('features', ['heading' => 'Your plan, from possibility to preparation', 'items' => [
            ['title' => 'Find your fit', 'description' => 'Compare courses and institutions against your academic profile and career interests.'],
            ['title' => 'Plan your budget', 'description' => 'Consider tuition, living expenses, travel, insurance, and available funding.'],
            ['title' => 'Prepare your application', 'description' => 'Organise academic records, language results, supporting documents, and application timelines.'],
        ]]), $consultation('Let’s plan your journey to '.$name),
    ], ['country' => $name, 'flag' => 'assets/country/country-flags/'.$flag]);
}
$coachingMenu = [];
foreach (['online' => ['IELTS', 'PTE', 'GRE', 'SAT', 'TOEFL'], 'offline' => ['IELTS', 'PTE', 'Spoken English']] as $mode => $courses) {
    $courseCards = [];
    foreach ($courses as $course) {
        $courseSlug = strtolower(str_replace(' ', '-', $course));
        $slug = "coaching/{$mode}/{$courseSlug}";
        $title = $course === 'Spoken English' ? 'Spoken English' : $course.' Classes';
        $courseCards[] = ['title' => $title, 'url' => '/'.$slug, 'icon' => 'graduate', 'description' => ucfirst($mode).' preparation with a structured approach and individual guidance.'];
        $add($slug, ucfirst($mode).' '.$title, [
            $banner(ucfirst($mode).' '.$title, 'Prepare with purpose. Build skills with confidence.', strtoupper($mode).' COACHING'),
            $block('intro', ['heading' => 'A clear plan for your '.$course.' preparation', 'eyebrow' => 'LEARN WITH VIHAAN', 'subheading' => ucfirst($mode).' learning that starts with your goals.', 'paragraphs' => ['Speak to our team about your current level, target, schedule, and preparation needs. We will help you understand the programme and discuss a suitable learning plan.', $mode === 'online' ? 'Ask about online session availability, learning materials, practice activities, feedback, and the technical setup you will need to participate.' : 'Visit our Gandhinagar centre to discuss available batches, classroom learning, practice activities, and individual feedback.'], 'image' => 'assets/home/Vihaan-IELTS-and-PTE-Coaching.webp', 'image_position' => 'right', 'button_text' => 'Ask about this programme', 'button_url' => '#consultation-form']),
            $block('features', ['heading' => 'Build a preparation routine', 'items' => [['title' => 'Understand your starting point', 'description' => 'Discuss the skills and areas you want to improve.'], ['title' => 'Practice with direction', 'description' => 'Build a consistent plan around learning and practice.'], ['title' => 'Review your progress', 'description' => 'Use feedback to identify your next areas of focus.']]]), $consultation(),
        ]);
    }
    $coachingMenu[] = ['title' => ucfirst($mode).' Coaching', 'url' => '/coaching/'.$mode, 'children' => array_map(fn ($c) => ['title' => $c['title'], 'url' => $c['url']], $courseCards)];
    $add('coaching/'.$mode, ucfirst($mode).' Coaching', [$banner(ucfirst($mode).' Coaching', 'Find a preparation programme for your next step.'), $block('cards', ['heading' => 'Explore our programmes', 'description' => 'Contact our team for current batches and availability.', 'items' => $courseCards]), $consultation()]);
}
$add('coaching', 'Coaching', [$banner('Prepare here. Go anywhere.', 'Explore online and offline coaching with Vihaan Overseas.'), $block('cards', ['heading' => 'Choose how you learn', 'description' => 'Find a programme suited to your learning needs.', 'items' => array_map(fn ($m) => ['title' => $m['title'], 'url' => $m['url'], 'icon' => 'book', 'description' => implode(', ', array_column($m['children'], 'title'))], $coachingMenu)]), $consultation()]);
$add('services', 'Study Abroad Services', [$banner('Support for every step.', 'From your first question to your next chapter abroad.'), $block('cards', ['heading' => 'Comprehensive study abroad services', 'description' => 'Explore how our team can help you prepare.', 'items' => $serviceCards]), $consultation()]);
foreach ($serviceDefinitions as [$title, $slug, $icon, $description, $body]) {
    $add('services/'.$slug, $title, [$banner($title, $description), $block('intro', ['eyebrow' => 'PERSONAL GUIDANCE', 'heading' => $title.', with a clear direction.', 'subheading' => $description, 'paragraphs' => [$body, 'Every student’s situation is different. Speak to our team about your destination, timeline, and requirements so that we can help you plan your next steps.'], 'image' => 'assets/home/Career-Guidance-min.png', 'image_position' => 'right', 'button_text' => 'Speak to a counsellor', 'button_url' => '#consultation-form']), $consultation()]);
}
$medicalCards = [];
foreach (['Poland', 'Georgia', 'Kazakhstan', 'Vietnam'] as $country) {
    $slug = 'medical/'.strtolower($country);
    $medicalCards[] = ['title' => 'Medical studies in '.$country, 'url' => '/'.$slug, 'icon' => 'shield', 'description' => 'Explore your options with an individual counselling session.'];
    $add($slug, 'Medical Studies in '.$country, [$banner('Medical studies in '.$country, 'Make an informed plan for your medical education.'), $block('story', ['eyebrow' => 'PLAN WITH CARE', 'heading' => 'Questions to explore before you apply', 'paragraphs' => ['A medical education plan needs careful research. Discuss your academic background, language, budget, course structure, clinical training, and long-term practice goals with our team.', 'Before selecting a programme, confirm current admission, recognition, licensing, and registration requirements with the institution and the relevant official authorities for the country where you intend to practise. Our counselling helps you organise the questions and documents for that research.'], 'closing' => 'Start with your goals. Build a clear research plan.', 'badge_image' => '']), $consultation()]);
}
$add('study-mbbs-abroad', 'Medical', [$banner('Your journey in medical education.', 'Explore medical study destinations with informed guidance.'), $block('cards', ['heading' => 'Explore medical study options', 'description' => 'We help you prepare the questions to ask before choosing a programme.', 'items' => $medicalCards]), $consultation()]);
$knowledgeCards = [
    ['title' => 'Study Abroad Guide', 'url' => '/knowledge-center/study-abroad-guide', 'icon' => 'book', 'description' => 'Turn a big ambition into a practical plan.'],
    ['title' => 'FAQs', 'url' => '/knowledge-center/faqs', 'icon' => 'chat', 'description' => 'Answers to questions about your next step.'],
    ['title' => 'Student Resources', 'url' => '/knowledge-center/student-resources', 'icon' => 'graduate', 'description' => 'A useful starting checklist for your study journey.'],
];
$add('knowledge-center', 'Knowledge Center', [$banner('A little knowledge. A confident next step.', 'Explore guides, useful resources, and answers to your questions.'), $block('cards', ['heading' => 'Start with a little clarity', 'description' => 'Explore our student resources.', 'items' => $knowledgeCards]), $block('faqs', ['heading' => 'Frequently asked questions', 'description' => 'Your questions, answered.', 'items' => $faqItems])]);
$add('knowledge-center/faqs', 'Frequently Asked Questions', [$banner('Good questions. Clearer next steps.', 'Answers to the questions we hear from students.'), $block('faqs', ['heading' => 'Study abroad FAQs', 'description' => 'Speak to a counsellor for advice specific to your situation.', 'items' => $faqItems]), $consultation()]);
foreach (['study-abroad-guide' => ['Study Abroad Guide', 'Start by identifying your interests, preferred subjects, budget, and career plans.', 'Compare destinations and courses, then prepare a shortlist with your counsellor.', 'Plan your language preparation, gather academic documents, and discuss your intended intake.', 'Review admission information and official visa requirements before making commitments.'], 'student-resources' => ['Student Resources', 'Gather academic transcripts, certificates, and identification documents.', 'Keep a record of your course shortlist, application deadlines, and communications.', 'Prepare a budget covering tuition, living costs, travel, and insurance.', 'List your questions about accommodation, arrival, and settling into your destination.']] as $slug => $resource) {
    $title = array_shift($resource);
    $add('knowledge-center/'.$slug, $title, [$banner($title, 'A practical starting point for your study abroad planning.'), $block('features', ['heading' => 'Your planning checklist', 'items' => array_map(fn ($text, $i) => ['title' => 'Step '.($i + 1), 'description' => $text], $resource, array_keys($resource))]), $consultation()]);
}
$add('contact-us', 'Contact Us', [$banner('Your next chapter starts with hello.', 'Visit us in Gandhinagar or get in touch with our team.'), $block('contact', ['heading' => 'Let’s talk about your plans.']), $consultation()]);
$add('thank-you', 'Thank You', [
    $banner('Thank You for Reaching Out', 'Your consultation request has been received. One of our counsellors will contact you shortly.', 'ENQUIRY RECEIVED'),
    $block('features', [
        'heading' => 'What Happens Next',
        'items' => [
            ['title' => 'Profile Review', 'description' => 'Our admissions team reviews your preferred destination, academic background, and intake timeline.'],
            ['title' => 'Counsellor Call', 'description' => 'A dedicated study-abroad counsellor contacts you on your phone or email to guide your next steps.'],
            ['title' => 'Personalised Plan', 'description' => 'Receive tailored university options, IELTS/PTE coaching advice, and a clear document checklist.'],
        ],
    ]),
    $block('cta', [
        'heading' => 'Explore Study Destinations While You Wait',
        'description' => 'Discover top universities, tuition details, and scholarship guides.',
        'button_text' => 'Explore Study Destinations',
        'button_url' => '/study-abroad',
    ]),
], [], [
    'seo_title' => 'Thank You | Vihaan Overseas',
    'meta_description' => 'Thank you for submitting your study abroad consultation request with Vihaan Overseas.',
    'robots_index' => false,
    'robots_follow' => true,
    'sitemap_include' => false,
]);
$pages = array_replace($pages, require __DIR__.'/countries.php');
return ['pages' => $pages, 'menu' => [
    ['title' => 'About Us', 'url' => '/about-us'],
    ['title' => 'Country', 'url' => '/study-abroad', 'children' => array_map(fn ($c) => ['title' => $c['title'], 'url' => $c['url']], $countryCards)],
    ['title' => 'Coaching', 'url' => '/coaching', 'children' => $coachingMenu],
    ['title' => 'Medical', 'url' => '/study-mbbs-abroad', 'children' => [['title' => 'Study MBBS Abroad', 'url' => '/study-mbbs-abroad']]],
    ['title' => 'Services', 'url' => '/services', 'children' => array_map(fn ($c) => ['title' => $c['title'], 'url' => $c['url']], $serviceCards)],
    ['title' => 'Knowledge Center', 'url' => '/knowledge-center', 'children' => [
        ['title' => 'Blogs', 'url' => '/blogs'], ['title' => 'MOI – Sample', 'url' => '/moi-sample'],
        ['title' => 'LOR – Sample', 'url' => '/lor-sample'], ['title' => 'SOP – Sample', 'url' => '/sop-sample'],
    ]],
]];
