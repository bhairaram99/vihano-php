<?php

$block = fn ($type, $data) => ['type' => $type, 'enabled' => true, 'data' => $data];
$website = require database_path('content/website.php');
$stats = collect($website['pages']['home']['content']['blocks'])->firstWhere('type', 'stats');
foreach ($stats['data']['items'] as &$item) {
    if ($item['setting'] === 'stat_students_counseled') $item['label'] = 'Students Success';
}
unset($item);

return ['blocks' => [
    $block('spoken_hero', [
        'title' => 'Certified Spoken English Classes in Gandhinagar',
        'description' => 'Enroll in Gandhinagar’s most trusted Spoken English classes and open doors to global career opportunities.',
        'image' => 'assets/coching/generated/ielts-hero.webp',
        'button_text' => 'Book A Demo', 'button_url' => '#consultation-form',
    ]),
    $block('intro', [
        'eyebrow' => 'SPEAK WITH CONFIDENCE', 'heading' => 'Your Journey to Fluent English Starts Here!',
        'paragraphs' => [
            'At Vihaan Overseas, our spoken English classes go beyond textbooks. We focus on helping you speak clearly, confidently, and correctly in real-life situations. Our goal isn’t just to help you learn the language but to make you feel at ease while using it in everyday conversations, interviews, or when interacting with people from around the world.',
            'With years of experience guiding students toward international opportunities, Vihaan Overseas understands the importance of effective communication. Our English-speaking course is designed for learners at all levels and provides you with the skills to express yourself with clarity, impact, and confidence in your career.',
        ],
        'image' => 'assets/coching/generated/ielts-study.webp', 'image_position' => 'left',
    ]),
    $stats,
    $block('spoken_features', [
        'heading' => 'Why Choose Vihaan Overseas for Spoken English Courses?',
        'items' => [
            ['icon' => 'graduate', 'title' => 'Small Batch Sizes', 'description' => 'Get personalized attention and active participation in every session, making it easier to improve your speaking skills quickly.'],
            ['icon' => 'shield', 'title' => 'Certified Trainers', 'description' => 'Learn from experienced trainers with international certifications who bring practical knowledge and global teaching techniques.'],
            ['icon' => 'chat', 'title' => 'Practice-based Learning', 'description' => 'Engage in real-life scenarios and activities that help you develop confidence and fluency in everyday English conversations.'],
            ['icon' => 'book', 'title' => 'Regular Feedback', 'description' => 'Stay on track with consistent assessments and constructive feedback that help you overcome language challenges with ease.'],
            ['icon' => 'globe', 'title' => 'Flexible Scheduling', 'description' => 'Choose from morning, evening, or weekend batches that fit comfortably into your daily or work routine.'],
            ['icon' => 'bank', 'title' => 'Projector-Equipped Classrooms', 'description' => 'Enhance your learning experience with visual aids and multimedia presentations during sessions.'],
            ['icon' => 'book', 'title' => 'Comprehensive Study Materials', 'description' => 'Access a wide range of up-to-date resources tailored to improve your English proficiency.'],
            ['icon' => 'home', 'title' => 'Adaptive Learning Modes', 'description' => 'Choose between in-person classes at our Gandhinagar center or online sessions to suit your convenience.'],
            ['icon' => 'chat', 'title' => 'Interview and Speaking Preparation Rooms', 'description' => 'Practice and refine your speaking skills in dedicated spaces designed for mock interviews and speaking exercises.'],
            ['icon' => 'graduate', 'title' => 'Post-Course Guidance', 'description' => 'Improve with access to practice sessions, group discussions, and expert support even after completing the course.'],
        ],
    ]),
    $block('spoken_method', [
        'heading' => 'Our Teaching Method For You to Master Speaking English',
        'image' => 'assets/coching/generated/pte-study.webp',
        'items' => [
            ['title' => 'Initial Assessment', 'description' => 'We begin by assessing your current speaking level to understand your strengths, gaps, and learning style.'],
            ['title' => 'Concept Building', 'description' => 'Our trainers guide you through foundational grammar, vocabulary, and sentence framing using interactive methods that keep learning engaging.'],
            ['title' => 'Practical Speaking Sessions', 'description' => 'You participate in daily speaking exercises, role-plays, and group discussions to build fluency in real-life conversations.'],
            ['title' => 'Progress Tracking', 'description' => 'We track your progress with regular feedback, helping you overcome hesitation, sharpen pronunciation, and speak with clarity.'],
            ['title' => 'Confidence Boosting', 'description' => 'Our sessions end with confidence-building activities and continuous practice, so you feel prepared to speak in any setting.'],
        ],
    ]),
    $block('spoken_curriculum', [
        'heading' => 'Our Comprehensive Spoken English Course Built for You!',
        'curriculum' => ['Introduction to Spoken English', 'Everyday Expressions', 'Vocabulary Building', 'Situational Role Practice', 'Grammar Foundation', 'Interactive Speaking Sessions', 'Sentence Framing', 'Group Discussions'],
        'skills' => ['Effective Public Speaking', 'Comprehensive Listening Skills', 'Fluent Conversations', 'Vocabulary Enrichment', 'Communication Confidence Drills'],
        'duration' => '3 months',
        'ideal_for' => 'Anyone who wants to expand their limited English exposure to greater English proficiency.',
    ]),
    $block('spoken_skills', [
        'heading' => 'Core Skills You Will Learn Through Our Spoken English Course',
        'image' => 'assets/coching/Web-graphic-01-2-1536x1177.jpg',
        'skills' => ['Natural Communication', 'Enhanced Vocabulary', 'Clear & Confident Speech', 'Direct Sentence Formation', 'Sharp Listening Skills', 'Fluent Thought Expression', 'Grammar Accuracy', 'Conversational Etiquette'],
    ]),
    $block('country_reviews', [
        'heading' => 'What Our Learners Say About Us!',
        'description' => 'Vihaan Overseas Pvt. Ltd. - Overseas Education Consultants, IELTS & PTE Classes in Gandhinagar | USA, Canada, UK & More',
        'items' => require database_path('content/coaching-reviews.php'),
    ]),
    $block('spoken_enrollment', [
        'heading' => 'Enrollment Process for Our Spoken English Courses',
        'items' => [
            ['icon' => 'book', 'title' => 'Submit Your Inquiry', 'description' => 'Fill out the course inquiry form online or visit our center for quick assistance.'],
            ['icon' => 'phone', 'title' => 'Get a Callback', 'description' => 'Our team will reach out to you to understand your goals and explain suitable course options.'],
            ['icon' => 'shield', 'title' => 'Take a Level Test', 'description' => 'Appear for a simple assessment to determine your current English-speaking proficiency and learning needs.'],
            ['icon' => 'globe', 'title' => 'Choose Your Batch', 'description' => 'Select a batch timing—morning, evening, or weekend—that fits your schedule and preferences.'],
            ['icon' => 'passport', 'title' => 'Complete Enrollment', 'description' => 'Confirm your registration by completing the formalities and receiving your course materials and batch details.'],
            ['icon' => 'graduate', 'title' => 'Start Learning', 'description' => 'Begin your journey with our expert trainers and interactive sessions designed for real-life speaking fluency.'],
        ],
    ]),
    $block('consultation', ['heading' => 'Enroll in Our Spoken English Courses Today!', 'description' => 'Build the confidence to express yourself. Talk to our team about your goals and find a batch that fits your schedule.', 'form_title' => 'Book Your Free Demo', 'form_subtitle' => 'Tell us about your learning goals and preferred batch.', 'button_text' => 'Send a message']),
    $block('faqs', [
        'heading' => 'FAQs', 'description' => 'A little clarity before your first conversation.',
        'items' => [
            ['question' => "Who can join Vihaan Overseas’ spoken English classes?", 'answer' => 'Our course is designed for learners at all levels who want to communicate with greater clarity, impact, and confidence in everyday life and their career.'],
            ['question' => 'How do I know which course level is right for me?', 'answer' => 'A simple initial assessment helps our trainers understand your current speaking level, strengths, gaps, and learning needs.'],
            ['question' => 'What is the duration of each course?', 'answer' => 'The Spoken English course lasts 3 months. Speak with our team about batch timings and the learning plan suited to your level.'],
            ['question' => 'Are the spoken English classes conducted online or offline?', 'answer' => 'You can choose in-person classes at our Gandhinagar center or online sessions. Contact our team to discuss the available options.'],
            ['question' => 'Will there be practice sessions after the course ends?', 'answer' => 'Post-course guidance includes access to practice sessions, group discussions, and expert support. Ask our team about arrangements for your batch.'],
            ['question' => 'What if I miss a class?', 'answer' => 'Please contact your trainer or our team to discuss the missed session and the options available for your batch.'],
            ['question' => 'How do I enroll for a demo class?', 'answer' => 'Use the Book Your Free Demo form on this page, call our team, or visit our Gandhinagar center. We will help you discuss your goals and choose a suitable batch.'],
        ],
    ]),
]];
