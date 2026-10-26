<?php

// Editable installation content for the detailed destination guides.
$block = fn (string $type, array $data) => ['type' => $type, 'enabled' => true, 'data' => $data];
$table = fn (string $heading, array $columns, array $rows, string $note = '') => compact('heading', 'columns', 'rows', 'note');
$items = fn (array $values) => array_map(fn ($title) => compact('title'), $values);
$logos = function (string $folder, array $names) {
    return array_map(fn ($file, $title) => ['title' => $title, 'image' => 'assets/country/'.$folder.'/'.$file.'.png'], array_values($names), array_keys($names));
};
$reviews = $block('country_reviews', [
    'heading' => 'The Ones Who Truly Believed in Us!',
    'description' => 'Vihaan Overseas Pvt. Ltd. - Overseas Education Consultants, IELTS & PTE Classes in Gandhinagar | USA, Canada, UK & More',
    'items' => [
        ['name' => 'HARSHAL PATEL', 'stars' => 5, 'review' => 'Recently i was able to secure very applausable marks via Vihaan Overseas in my PTE exam under the guidance of the PTE faculty Angel Lydia Benjamin, along with that i was also prepared for my university exam that was for Coventry University, one of the utmost difficulty levels, yet with the perfect guidance i was able to crack it.'],
        ['name' => 'krunal patel', 'stars' => 5, 'review' => 'My experience with vihaan overseas was best so far. All the members are very kind and helpful. Thank you so much for your guidance and constant support.'],
        ['name' => 'Suresh Parikh', 'stars' => 5, 'review' => 'Great service. Always helpful on time. Got our visa in very short time. 👍👍👍👍'],
        ['name' => 'Deep Patel', 'stars' => 5, 'review' => 'Friendly staff and nice communication with students and suggest best way for student future.'],
        ['name' => 'Jay Prajapati', 'stars' => 5, 'review' => "I'm really thankful to Vihan Overseas for making my abroad process so easy and smooth. The entire team was very professional and supportive throughout the journey. Specially Foram Ma'am and Dipal sir they helped me with everything — from university selection and application to visa guidance and documentation. If you're planning to go abroad, I highly recommend Vihan Overseas for their reliable and excellent service"],
        ['name' => 'Ravina Shah', 'stars' => 5, 'review' => 'Amazing experience! The team was super supportive, responsive, and made the whole process so much easier. Really grateful for their guidance. Highly recommended!'],
        ['name' => 'sachin1 darji', 'stars' => 5, 'review' => 'It was a great experience, the staff and my mentor were really patient and welcoming, they guided me just right and helped me reach my goal in the best way possible.'],
        ['name' => 'Krishna Vaghela', 'stars' => 5, 'review' => 'I had a pleasing experience with Vihaan Overseas !! The IELTS mocks were smooth, with expert faculties who provided particular attention to everybody and assessed feedbacks that significantly improved the skills in all my test segments. The VISA processing is also apt and the counsellor requests the documents that are required before time.'],
    ],
]);
$consultation = $block('consultation', [
    'heading' => 'Book your FREE consultation with Certified Counsellors',
    'description' => 'Your next chapter starts with a conversation. Tell us where you want to go, and let’s plan the way together.',
    'form_title' => 'Let’s plan your next chapter', 'form_subtitle' => 'Speak to our team in Gandhinagar.', 'button_text' => 'Send my enquiry',
]);
$facts = fn ($country, $values) => $block('country_facts', ['heading' => 'Interesting Facts For You to Study in '.$country, 'image' => 'assets/home/Student-Visa-Consultant-2.png', 'items' => $items($values)]);
$courses = fn ($country, $values, $heading, $button) => $block('country_courses', ['heading' => 'Popular Courses to Study in '.$country, 'items' => $items($values), 'subheading' => $heading, 'button_text' => $button]);
$videos = fn ($country, $image) => $block('country_videos', ['eyebrow' => 'WATCH & EXPLORE', 'heading' => 'A closer look at studying in '.$country, 'items' => [
    ['title' => 'Study in '.$country.' with Vihaan Overseas', 'url' => '', 'image' => $image],
    ['title' => 'University life in '.$country, 'url' => '', 'image' => 'assets/home/Study-abroad-min.png'],
    ['title' => 'Your study abroad journey', 'url' => '', 'image' => 'assets/home/Vihaan-IELTS-and-PTE-Coaching.webp'],
]]);
$hero = fn ($country, $eyebrow, $heading, $description, $image) => $block('country_hero', compact('eyebrow', 'heading', 'description', 'image') + ['title' => 'Study in '.$country, 'button_text' => 'Talk to our counselor', 'button_url' => '#consultation-form']);

$usa = [
    $hero('USA', 'One Trustful and Truthful', "USA Education Consultant\nin Gandhinagar", 'Surety to your study in the USA vision', 'assets/country/Study-in-USA-Vihaan-gandhinagar.png'),
    $block('country_intro', ['eyebrow' => 'Why study in the USA?', 'heading' => 'Join Over 200,000 Indian Students in the USA', 'paragraphs' => [
        'The USA is a lighthouse of academic excellence and diverse opportunities, attracting ambitious minds worldwide. The globally ranked universities in the USA allow for world-class research facilities and a network of professors that spans industries and continents.',
        'The USA has been a top study-abroad destination for Indian students - offering wide course options in well-renowned universities with a flexible approach, cultural tapestry, and personal growth.',
    ]]),
    $facts('the USA', ['Home to all 8 top Ivy League universities', 'Preferred by 1M+ international students yearly', 'Select from 4000+ accredited US colleges & universities', 'An internship of up to 12 months in your study field', 'Available more than 1000 scholarships in the USA']),
    $courses('the USA', ['Computer Science and Information Technology (IT)', 'Engineering', 'Business Administration (MBA)', 'Healthcare and Nursing', 'Data Science and Analytics', 'Economics and Finance', 'Psychology and Counselling', 'Biotechnology and Biomedical Sciences', 'Communication and Media Studies', 'Mathematics', 'Social Science', 'Creative Arts and Design'], 'Need Some Tips?', 'Give us a call'),
    $block('university_logos', ['heading' => 'Top Universities in the USA with Highest International Student Enrollment', 'items' => $logos('usa-university', [
        'University of North Texas' => 'University-of-North-Texas', 'Florida Institute of Technology' => 'Florida-Institute-of-Technology', 'Illinois State University' => 'Illinois-State-University', 'Missouri State University' => 'Missouri-State-University-', 'University of Arizona' => 'University-of-Arizona', 'University of Alabama at Birmingham' => 'University-of-Alabama-at-Birmingham-DirectAcceleratedPathway', 'Colorado State University' => 'Colorado-State-University', 'New Jersey Institute of Technology' => 'New-Jersey-Institute-of-Technology', 'Kent State University' => 'Kent-State-University', 'UMass Dartmouth' => 'UMass-Dartmouth', 'California State University' => 'California-State-University', 'Tennessee Tech University' => 'Tennessee-Tech-University', 'Rochester Institute of Technology' => 'Rochester-Institute-of-Technology', 'Saint Louis University' => 'Saint-Louis-University-1',
    ])]),
    $block('country_tables', ['heading' => 'Explore leading US universities', 'tables' => [$table('The Top Universities of the USA with their corresponding QS rank and Fees', ['University Name', 'Annual Tuition Fee / Year (USD $)', 'QS World Ranking 2023 (Globally)'], [
        ['Massachusetts Institute of Technology (MIT)', '$57,000 - $80,000', '1'], ['Harvard University', '$25,000 - $73,000', '4'], ['Stanford University', '$33,000 - $72,000', '5'], ['University of California, Berkeley (UCB)', '$30,000 - $50,000', '10'], ['University of Chicago', '$54,000 - $64,000', '11'], ['University of Pennsylvania', '$29,000 - $84,000', '12'], ['California Institute of Technology (Caltech)', '$53,000 - $79,000', '15'], ['Cornell University', '$29,000 - $76,000', '13'], ['Yale University', '$45,000 - $74,000', '16'], ['Princeton University', '$54,000 - $58,000', '17'], ['Columbia University', '$57,000 - $86,000', '22'],
    ], 'QS rankings shown are for 2023. Tuition varies by programme and institution.')]]),
    $block('admission_steps', ['eyebrow' => 'YOUR JOURNEY, STEP BY STEP', 'heading' => 'Admission Process for Study in USA', 'items' => [
        ['title' => 'Registration', 'description' => 'We begin your admission process by registering your details and verifying the information.'],
        ['title' => 'Application Processing', 'description' => 'After registering, we process your application with your chosen USA university and required documents.'],
        ['title' => 'Receive Offer Letter', 'description' => 'Our expert consultants assist in getting your offer letter from the US institute; it takes mostly 3 to 4 weeks.'],
        ['title' => 'Receive I20 Form', 'description' => 'After that, we help you apply for I-20 Form with the right documents and financial information. Generally, you get it by 4 to 6 weeks.'],
        ['title' => 'Pay Visa and SEVIS Fees', 'description' => 'We help you arrange your Visa and SEVIS fee payments before scheduling your visa interview.'],
        ['title' => 'Book Appointment for Visa Interview', 'description' => 'Once fee payment is done, we guide you to book your visa interview appointment and prepare for your visa interview.'],
        ['title' => 'Get Visa Decision', 'description' => 'And that’s all, you get your visa decision to study in USA.'],
    ]]),
    $block('country_cta', ['eyebrow' => 'Need help finding the best university in the USA?', 'heading' => 'Vihaan Overseas offers free counselling about best universities', 'button_text' => 'Talk To Expert Counselor', 'button_url' => '#consultation-form', 'image' => 'assets/home/Study-in-USA-2.jpg']),
    $block('country_tables', ['heading' => 'Grade Requirements for Admission in US Universities', 'tables' => [
        $table('Bachelors', ['Mandatory', 'Score', 'Optional', 'Score'], [['Percentage', '55%', 'SAT', '1150'], ['IELTS', '6.0', 'ACT', '25'], ['PTE', '53', '—', '—'], ['TOEFL', '70', '—', '—']]),
        $table('Masters', ['Mandatory', 'Score', 'Optional', 'Score'], [['Percentage', '56%', 'GRE', '290'], ['IELTS', '6.5', 'GMAT', '550'], ['PTE', '58', '—', '—'], ['TOEFL', '78', '—', '—']]),
    ]]),
    $block('country_tables', ['tables' => [
        $table('Average Cost of Study in USA', ['Tuition Fees', 'Cost'], [['Bachelor in the USA', '8,000 USD to 70,000 USD'], ['Masters in the USA', '20,000 USD to 1,20,000 USD'], ['Visa Fees', 'USD 185'], ['SEVIS Fees', 'USD 350']]),
        $table('Study Intakes in USA', ['Intakes / Month', 'About the intake'], [['Fall intake / September', 'Many Indian students prefer choosing this intake.'], ['Spring intake / January', 'This is a good option if you miss the September intake.'], ['Summer intake / May', 'Generally, starts in May and is offered for limited programs and colleges.']]),
    ]]),
    $block('country_documents', ['heading' => 'List of Documents You Need to Study in USA', 'items' => $items(['Passport', '10th Mark sheet', '12th Mark sheet', 'Internship Certificate', 'Backlog Summary', 'IELTS / PTE / TOEFL scores', 'Diploma all mark sheets & certificates', 'Bachelor all mark sheets & certificates', 'Marriage Certificate', 'Transcripts', 'Letters Of Recommendation (LORs)', 'Current Job Appointment Letter / Salary Slips / Salary A/C Statement', 'Previous Job Appointment Letter / Salary Slips / Salary A/C Statement', 'Income Tax Returns (ITR)'])]),
    $block('country_cta', ['heading' => 'Achieve Your Academic Dreams in the USA With Us', 'button_text' => 'Book a FREE Counselling Session', 'button_url' => '#consultation-form']),
    $reviews, $videos('the USA', 'assets/home/Study-in-USA-2.jpg'),
    $block('faqs', ['heading' => 'FAQs', 'description' => 'A little clarity before your next big step.', 'items' => [
        ['question' => 'How much does it cost to study in the USA?', 'answer' => 'Costs vary by course and university. Use the tuition table above as a starting point and discuss your chosen programme and living budget with our counsellors.'],
        ['question' => 'What are the intakes in the USA?', 'answer' => 'The main intakes listed in this guide are Fall (September), Spring (January), and Summer (May). Availability and deadlines vary by university and course.'],
        ['question' => 'Can you work while studying in the USA?', 'answer' => 'Work eligibility depends on your visa and programme. Ask your university’s international student office to confirm which options apply to you before accepting work.'],
        ['question' => 'Can I get a scholarship in the USA?', 'answer' => 'Explore scholarships offered by your shortlisted universities. Eligibility, funding and application requirements differ, so prepare your academic profile and check each award’s criteria.'],
        ['question' => 'Is it easy to get a student visa in the USA?', 'answer' => 'Every application is assessed individually. Our team can help you organise your documents and prepare for the process; the visa decision rests with the relevant authorities.'],
    ]]), $consultation,
];

$australia = [
    $hero('Australia', 'Admire That Dream. Here.', "With One Best Study\nAbroad Consultant\nfor Australia", 'Assuring you make it to study in Australia with ease', 'assets/country/Study-in-Australia.png'),
    $block('country_intro', ['eyebrow' => 'Why study in Australia', 'heading' => 'Study in Australia: Meet Your Educational Match!', 'paragraphs' => [
        'Australia, with its world-renowned universities, is a perfect destination for students seeking an exceptional educational experience. An Australian degree is recognized and valued worldwide.',
        'Over any usual expectations, Australia has much more to offer - from a laid-back nature, a high-standard life, and diverse educational paths. Australian universities promote innovation, creativity, and independent thinking to live, grow, and learn affordably.',
    ]]),
    $facts('Australia', ['Across the Top 100 Universities in the World, 9 are Australian Universities', 'More Than 1000 Scholarships Available for International Students', 'Third Most Popular Study Abroad Destination After the USA and UK', 'High International Student Satisfaction Rate - Upto 90%', 'More Than 22,000 Courses and Career-oriented Programs to Study in Australia']),
    $courses('Australia', ['Computer Science & IT', 'Psychology', 'Accountancy', 'Tourism and Hospitality Management', 'Nursing', 'Agricultural Sciences', 'Engineering', 'Architecture', 'Business and Management', 'Biomedical Engineering'], 'Need a Guide?', 'Give us a call'),
    $block('university_logos', ['heading' => 'Top Australian Universities for International Students', 'items' => $logos('Australia-university', ['Monash University' => 'Monash', 'University of New South Wales' => 'University-of-new-south-Wales', 'CQUniversity' => 'CQUniversity', 'Griffith University' => 'Griffith-University', 'University of Technology Sydney' => 'University-of-Technology-Sydney', 'University of Canberra' => 'University-of-Canberra'])]),
    $block('country_tables', ['heading' => 'Discover your educational match', 'tables' => [$table('The Top Universities of Australia with their corresponding QS rank', ['University Name', 'QS Ranking 2024'], [
        ['The University of Melbourne', '14'], ['The University of New South Wales (UNSW Sydney)', '19'], ['The University of Sydney', '19'], ['Australian National University (ANU)', '34'], ['Monash University', '42'], ['The University of Queensland', '43'], ['The University of Western Australia', '72'], ['The University of Adelaide', '89'], ['University of Technology Sydney', '90'], ['Macquarie University (Sydney, Australia)', '130'], ['RMIT University', '140'], ['University of Wollongong', '162'], ['The University of Newcastle, Australia (UON)', '173'], ['Curtin University', '183'], ['Queensland University of Technology (QUT)', '189'], ['Deakin University', '233'], ['La Trobe University', '242'], ['Griffith University', '243'], ['Swinburne University of Technology', '285'], ['University of Tasmania', '307'],
    ], 'QS rankings shown are for 2024.')]]),
    $block('country_tables', ['tables' => [
        $table('Cost to Study in Australia', ['Education Level', 'Tuition Fees to Study in Australia'], [['Undergraduate Program', 'AUD 20,000 - 45,000'], ['Postgraduate Program', 'AUD 22,000 - 50,000'], ['Ph.D.', 'AUD 18,000 - 42,000'], ['MBA', 'AUD 50,000 - 81,400']]),
        $table('Australia Study Intakes', ['Intakes', 'Timeline of Intake', 'Application Period'], [['February Intake', 'February to Early July', 'October to December'], ['July Intake', 'June to February', 'February to March']]),
    ]]),
    $reviews, $videos('Australia', 'assets/home/Study-in-Australia.jpg'),
    $block('faqs', ['heading' => 'FAQs', 'description' => 'Your questions about Australia, answered.', 'items' => [
        ['question' => 'Is IELTS required to study in Australia?', 'answer' => 'English-language requirements differ by institution and programme. Check which tests and exemptions your chosen university accepts with your counsellor.'],
        ['question' => 'Is it easy to get an Australian student visa?', 'answer' => 'Your application is assessed against the relevant requirements. Our counsellors help you prepare your application and documents; a visa outcome cannot be guaranteed.'],
        ['question' => 'Is it free to study in Australia for international students?', 'answer' => 'Plan for tuition and living expenses. Scholarships may help with costs; availability and eligibility depend on the institution and award.'],
        ['question' => 'Can I do a part-time job while studying in Australia?', 'answer' => 'Check the work conditions attached to your visa and discuss your study schedule with your institution before taking a job.'],
        ['question' => 'How can I apply to study in Australia?', 'answer' => 'Start with a course shortlist, gather your academic and language documents, and check the institution’s application requirements and deadlines. Our team can help you plan each step.'],
    ]]), $consultation,
];

$poland = [
    $hero('Poland', 'Pave Your Path to Poland!', "With an Expert Poland\nStudy Abroad Consultant", 'Get access to top education, vibrant cities, and a bright future in Poland', 'assets/country/Study-in-Poland.png'),
    $block('country_intro', ['eyebrow' => 'Why study in Poland', 'heading' => 'Study in Poland: Polish the Possibilities', 'paragraphs' => [
        'The 9th largest country in Europe and immensely increasing as a popular study-abroad destination - Poland is a good return on investment. Poland is a dynamic hub for academic excellence with peak affordability and wide work opportunities.',
        'Every year, over 65,000 international students enroll in Polish universities to create an advantageous life ahead. The country’s rich history comes alive at every corner - giving an exploring opportunity to international students with warm hospitality.',
    ]]),
    $facts('Poland', ['Education System Followed by Bologna Process - Easy European Credit Transfer', 'Over 5000 Courses Available in Poland', '96% Student Visa Success Rate']),
    $courses('Poland', ['Engineering', 'Social Sciences and Humanities', 'Business Management and MBA', 'Arts and Languages', 'Computer Science and IT', 'Architecture', 'Medicine and Dentistry', 'Environmental Studies'], 'Need a Guidance to Choose a Right Path?', 'Schedule a Call'),
    $block('university_logos', ['heading' => 'Top Universities in Poland with Highest International Student Enrollment', 'items' => $logos('poland-university', ['WSM' => 'WSM', 'WSB' => 'WSB', 'WME' => 'WME', 'Vistula University' => 'Vistula'])]),
    $block('country_tables', ['tables' => [
        $table('Cost to Study in Poland', ['Education Level', 'Tuition Fees to Study in Poland'], [['Undergraduate Program', 'EUR 2000 to 8000'], ['Postgraduate Program', 'EUR 3000 to 10,000'], ['Ph.D.', 'EUR 3000 to 8000'], ['MBA', 'EUR 8000 to 15,000']]),
        $table('Poland Study Intakes', ['Intakes', 'Timeline of Intake', 'Application Period'], [['Winter Intake', 'September to March', 'February to March'], ['Summer Intake', 'February to August', 'November to February']]),
    ]]), $reviews,
    $block('faqs', ['heading' => 'FAQs', 'description' => 'Get to know your next study destination.', 'items' => [
        ['question' => 'What are the admission requirements to study in Poland?', 'answer' => 'Requirements depend on the university and programme. Prepare your academic certificates, passport, and any requested language results, then check the course-specific criteria with your counsellor.'],
        ['question' => 'Can I work while studying?', 'answer' => 'Work eligibility depends on your individual status and conditions. Confirm the applicable requirements with your institution before making work plans.'],
        ['question' => 'Do I need to speak Polish to study in Poland?', 'answer' => 'Check the teaching language of your chosen programme. For an English-taught course, ask the institution about its English requirements; learning some Polish can help with everyday life.'],
        ['question' => 'What’s the life of international students in Poland?', 'answer' => 'You can explore historic cities, meet students from different backgrounds, and take part in campus life. Ask your university about accommodation, student support, and the local cost of living.'],
        ['question' => 'What are some career prospects after studying in Poland?', 'answer' => 'Explore the career services, placements, and employer connections available through your programme. Your opportunities depend on your qualifications, experience, language skills, and applicable work requirements.'],
    ]]), $consultation,
];

return array_replace([
    'study-abroad/usa' => ['title' => 'Study in USA', 'content' => ['country' => 'USA', 'flag' => 'assets/country/country-flags/united-states.png', 'blocks' => $usa]],
    'study-abroad/australia' => ['title' => 'Study in Australia', 'content' => ['country' => 'Australia', 'flag' => 'assets/country/country-flags/australia.png', 'blocks' => $australia]],
    'study-abroad/poland' => ['title' => 'Study in Poland', 'content' => ['country' => 'Poland', 'flag' => 'assets/country/country-flags/poland.png', 'blocks' => $poland]],
], require __DIR__.'/country-guides.php', require __DIR__.'/country-europe.php');
