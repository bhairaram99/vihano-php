<?php

$block = fn ($type, $data) => ['type' => $type, 'enabled' => true, 'data' => $data];
return ['blocks' => [
    $block('medical_hero', [
        'title' => 'Study MBBS Abroad', 'eyebrow' => 'YOUR FUTURE IN MEDICINE STARTS HERE',
        'description' => 'Receive your medical degree from the most popular countries of Europe with the best guidance of Vihaan Overseas',
        'image' => 'assets/medical/Study-MBBS-in-Europe-2.webp', 'button_text' => 'Apply Now', 'button_url' => '#consultation-form',
    ]),
    $block('intro', [
        'eyebrow' => 'STUDY MBBS IN EUROPE', 'heading' => 'Why Indian Students should study MBBS Abroad?', 'subheading' => 'Learn the Medical Magic Abroad!',
        'paragraphs' => ['Indian Students with a dream of pursuing an MBBS have a great opportunity in foreign countries like Poland, Georgia, Kazakhstan, and Vietnam where there is no need to crack any exams or face challenges to enter schools due to limited seats. MBBS abroad comes with affordability and safety, especially for Indian students. Foreign medical colleges equip you with modern infrastructure, latest medical technology, and modern laboratories.'],
        'image' => 'assets/medical/Study-MBBS-in-Europe-2.webp', 'image_position' => 'left',
    ]),
    $block('medical_destinations', [
        'heading' => 'Four destinations. One ambition.', 'eyebrow' => 'EXPLORE YOUR MEDICAL FUTURE',
        'items' => [
            ['title' => 'Why Choose Poland for MBBS?', 'country' => 'Poland', 'image' => 'assets/medical/Study-MBBS-in-Poland.webp',
                'description' => 'Poland is a popular destination for studying MBBS abroad due to its affordable tuition, high-quality medical education, and English-language courses. The universities in Poland are equipped with the latest clinical equipment and have a European infrastructure.',
                'benefits' => ['Affordability', 'High-quality Education', 'Recognition and Licensing', 'English-taught Programs', 'Modern Facilities & Internship']],
            ['title' => 'Why Choose Georgia for MBBS?', 'country' => 'Georgia', 'image' => 'assets/medical/Study-MBBS-in-Georgia.webp',
                'description' => 'Georgia has become a sought-after destination for Indian students who wish to study MBBS abroad. The MBBS course in Georgia lasts for six years, including one year of internship. The first five years of the course are focused on theoretical studies, with advanced classroom and laboratory sessions.',
                'benefits' => ['Globally Recognized Degrees', 'Focus on Practical Training', 'Highly Affordable', 'MCI-approved Medical Universities', 'Straightforward Admission Process']],
            ['title' => 'Why Choose Kazakhstan for MBBS?', 'country' => 'Kazakhstan', 'image' => 'assets/medical/1671-min.jpg',
                'description' => 'Kazakhstan is one of the most budget-friendly option for Indian students to study MBBS abroad. Medical universities in Kazakhstan are widely recognized by organizations such as WHO, NMC, FAIMER, and WFME that offer high-quality medical care education without any compromise. The total duration of MBBS course in Kazakhstan is 6 years.',
                'benefits' => ['Low Fees Structure', 'One-to-one Faculty Interaction', 'Equipped with Modern Technology', 'Internationally Standardized Program', 'Globally Recognized Universities']],
            ['title' => 'Why Choose Vietnam for MBBS?', 'country' => 'Vietnam', 'image' => 'assets/medical/Study-MBBS-in-Vietnam.jpg',
                'description' => 'MBBS in Vietnam can be very rewarding for Indian students as the path to it is all cleared without any NEET complexities. The entrance exam elimination simplifies the process of studying MBBS in Vietnam. Moreover, Vietnam’s medical education curriculum is aligned with global standards to make your education recognized worldwide.',
                'benefits' => ['Elimination of NEET Exam', 'Easy Admission process', 'Lower Tuition and Living Costs', 'Great Job Prospects', 'WHO Accredited Universities']],
        ],
    ]),
    $block('medical_support', [
        'heading' => 'Start Your Medical Journey of MBBS Abroad with Vihaan Overseas',
        'items' => [
            ['title' => 'Career Counseling', 'image' => 'assets/medical/icon/Study-Materials.png'],
            ['title' => '100% Visa Success', 'image' => 'assets/medical/icon/weekly-mock-test.png'],
            ['title' => 'Documentation Support', 'image' => 'assets/medical/icon/Exam-Registration.png'],
            ['title' => 'Guaranteed Admission', 'image' => 'assets/medical/icon/Flexible-Regular-Batches.png'],
            ['title' => 'Standardized Test Preparation', 'image' => 'assets/medical/icon/personalized-Guidance.png'],
        ],
    ]),
    $block('stats', ['items' => [
        ['setting' => 'stat_visa_approvals', 'label' => 'Visa Approvals', 'image' => 'assets/medical/icon/university-1.png'],
        ['setting' => 'stat_years_experience', 'label' => 'Years of Experience', 'image' => 'assets/medical/icon/Experience.png'],
        ['setting' => 'stat_students_counseled', 'label' => 'Students Success', 'image' => 'assets/medical/icon/Students-Counseled.png'],
        ['setting' => 'stat_success_rate', 'label' => 'Success Rate', 'image' => 'assets/medical/icon/Success-rate.png'],
    ]]),
    $block('consultation', [
        'heading' => 'Enter the World of Medicine with us!', 'description' => 'Tell us about your medical study plans. Our team will help you explore destinations and prepare your next steps.',
        'form_title' => 'Start Your MBBS Journey', 'form_subtitle' => 'Share your goals. Let’s plan your medical education together.', 'button_text' => 'Send a message',
        'preferred_country' => 'MBBS Abroad', 'contact_location' => 'Medical education guidance at our Gandhinagar centre',
        'contact_steps' => [
            ['title' => 'Share your ambition', 'description' => 'Tell us about your academic background and medical career goals.'],
            ['title' => 'Explore your destinations', 'description' => 'Discuss universities, course options, and your study budget.'],
            ['title' => 'Prepare your application', 'description' => 'Get guidance on documentation, admission, and visa preparation.'],
        ],
    ]),
]];
