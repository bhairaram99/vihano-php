<?php

// Writing-team homepage copy. Layout, images, and destinations remain in the saved page.
return [
    'hero' => [
        'eyebrow' => '',
        'heading' => "Go Beyond\nthe Dreams!",
        'description' => 'Leading Study-abroad Consultant in Gandhinagar',
        'button_text' => 'Begin your journey',
        'trust' => '',
    ],
    'intro' => [
        'eyebrow' => 'We offer more than just counseling!',
        'heading' => 'Renowned Study Abroad Consultant in Gandhinagar',
        'subheading' => '',
        'paragraphs' => [
            'Vihaan Overseas is one prominent study-abroad consultant in Gandhinagar - facilitating inclusive study-abroad services and the best IELTS coaching centre for study aspirants. We actively assist our students to pursue their education in their dream countries. From the preparation of standardized tests to enrollment to the desired universities and to having their first step in the country - we take care of everything!',
            'Vihaan Overseas is an ICEF-accredited agency where you are guided by the IDP-certified mentors and advisors for your IELTS preparation - helping you achieve the required scores. By choosing us, you get more than just consulting!',
        ],
        'badge_text' => 'ICEF Accredited',
        'button_text' => 'Know More',
    ],
    'destinations' => [
        'eyebrow' => 'Top Study Abroad Destinations',
        'heading' => 'You Can Fly To…',
        'description' => '',
    ],
    'consultation' => [
        'heading' => 'Book Your Free Counselling',
        'description' => 'Our dedicated team of counselors is ready to assist you promptly. Reach out today to book your free consultation.',
        'form_title' => 'Book Your Free Counselling',
        'form_subtitle' => '',
        'button_text' => 'Send a message',
        'contact_badge' => '',
        'contact_steps' => [],
        'contact_location' => '',
    ],
    'home_services' => [
        'eyebrow' => '',
        'heading' => 'Comprehensive Study Abroad Services',
        'heading_accent' => 'Study Abroad Services',
        'description' => '',
    ],
    'coaching' => [
        'eyebrow' => 'Over 5000+ Students',
        'heading' => 'Trust Us For Best IELTS & PTE Coaching Centre in Gandhinagar',
        'description' => '',
        'button_text' => 'Best IELTS and PTE Coaching in Gandhinagar',
        'courses' => [
            ['title' => 'IELTS Top-picks', 'items' => ['Progress Check Reports', 'Weekly Mock Tests', '1:1 Practice Sessions', 'IDP & British Council Certified Mentors']],
            ['title' => 'Score Sharp in PTE', 'items' => ['Structured Preparation', 'Latest Practice Materials', 'Daily Interactive Lectures', 'Periodic Assessment']],
        ],
    ],
    'country_reviews' => [
        'eyebrow' => '',
        'heading' => 'The Ones Who Truly Believed in Us!',
        'description' => 'Vihaan Overseas Pvt. Ltd. - Overseas Education Consultants, IELTS & PTE Classes in Gandhinagar | USA, Canada, UK & More',
        'items' => array_map(function ($review) {
            if ($review['name'] === 'Suresh Parikh') $review['review'] .= ' 👍👍👍👍';
            return $review;
        }, require __DIR__.'/coaching-reviews.php'),
    ],
    'cta' => [
        'heading' => 'Give Your Study Abroad Dreams a Wings!',
        'description' => '',
        'button_text' => 'Connect with us',
    ],
    'faqs' => [
        'eyebrow' => '',
        'heading' => 'FAQs',
        'description' => '',
        // Retain the original answers already supplied with the website content.
        'items' => [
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
        ],
    ],
];
