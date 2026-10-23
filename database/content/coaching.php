<?php

$pages = [];
foreach (['ielts' => 'IELTS', 'pte' => 'PTE'] as $key => $exam) {
    $ielts = $key === 'ielts';
    $pages[$key] = [
        'exam' => $exam,
        'title' => $ielts ? 'Master the IELTS Exam With Top-rated IELTS Classes in Gandhinagar' : 'Join the No.1 PTE Class in Gandhinagar',
        'description' => $ielts ? 'Enroll today for guaranteed success. Learn from expert instructors and get personalized training to reach your IELTS score goals.' : 'Achieve your desired PTE score with our personalized training from certified tutors and proven test-taking strategies.',
        'paragraphs' => $ielts ? [
            "IELTS is the world's most popular English language proficiency test for non-native speakers. It's widely recognized and accepted by over 11,000 institutions in 140 countries including the USA, UK, Canada, Australia, New Zealand, Germany, and many other countries.",
            'Vihaan Overseas is renowned for providing the best IELTS coaching in Gandhinagar. Our experienced team of trainers equips students with the skills and confidence to ace all four modules of IELTS.',
        ] : [
            'The Pearson Test of English (PTE) is a computer-based English language proficiency test widely accepted for academic and professional purposes. Unlike traditional paper-based tests, PTE offers a unique and flexible testing experience to study-abroad aspirants with many advantages.',
            'Vihaan Overseas offers a comprehensive PTE course to students with a team of experienced PTE trainers by side. In the years of our PTE training, we have assisted students in achieving desired PTE scores in a timely and effective manner.',
        ],
        'highlights' => $ielts ? [
            ['chat', 'IELTS Listening Test', 'Evaluates your ability to understand spoken English in various contexts, like lectures, conversations, and broadcasts.'],
            ['graduate', 'IELTS Speaking Test', 'Assesses your spoken English fluency and consistency through a face-to-face conversation with the examiner.'],
            ['book', 'IELTS Reading Test', 'Assesses your reading comprehension skills through academic and non-academic passages.'],
            ['passport', 'IELTS Writing Test', 'Tests your ability to write clear and concise essays in response to specific prompts within the given period.'],
        ] : [
            ['globe', 'Globally Recognized Test', 'Accepted in more than 73 countries and over 3000 universities worldwide.'],
            ['book', 'Easy to Understand Format', 'Includes four modules (Listening, Reading, Writing, Speaking) of preparation.'],
            ['shield', 'Fast and Accurate Results', 'Uses AI technology and human expertise to deliver scores within 5 days.'],
            ['bank', 'Completely Computer-based', 'Fully computer-based test and responses are scored objectively through algorithms.'],
        ],
        'promise' => $ielts ? 'Don’t Just Prepare, Prove It True!' : 'Don’t Just Pass, Excel!',
        'promise_accent' => $ielts ? 'With Our IELTS Coaching' : 'With Our Expert PTE Training',
        'benefits' => $ielts ? ['Improve skills in all four modules', 'Prepare for general and academic IELTS exams', 'Improve vocabulary and grammar', 'Understand IELTS test format and question types', 'Score best with strategic tips and techniques'] : ['Get familiar with PTE test format and question types', 'Improve in all four sections', 'Regular Feedback', 'Prepare for general and academic PTE tests', 'Improve vocabulary and grammar', 'Score best with strategic tips and techniques'],
        'includes' => [
            ['Study-Materials.png', $ielts ? 'Study Materials' : 'Comprehensive Study Materials'],
            ['weekly-mock-test.png', 'Daily/weekly Mock Tests'],
            ['Exam-Registration.png', $ielts ? 'IELTS Exam Registration' : 'Slot Booking for PTE Tests'],
            ['Doubt-Clearing-Session.png', 'Doubt Clearing Sessions'],
            ['Flexible-Regular-Batches.png', 'Flexible Regular Batches'],
            ['personalized-Guidance.png', 'Personalized Guidance'],
            ['Expert-Valuation.png', 'Expert Evaluation'],
        ],
        'form_heading' => $ielts ? 'Want to Stand Out with a High IELTS Score?' : 'Prep for Success With Best PTE Coaching!',
    ];
}
return $pages;
