<?php

// Included by countries.php, sharing its block builders and testimonial content.
$canada = [
    $hero('Canada', 'Career in Canada? Making It.', "One Best known Study\nin Canada Consultant\nin Gandhinagar", 'Giving a start to your high-standard life in Canada', 'assets/country/Study-in-Canada.png'),
    $block('country_intro', ['eyebrow' => 'Why study in Canada?', 'heading' => 'Study in Canada: A World-class Education Awaits!', 'paragraphs' => [
        'Canada is a top study-abroad destination for Indian students, drawing the highest number of international students every year. For students seeking high-quality education and an enriching cultural experience - Canada tops your preference.',
        'Renowned for its diverse universities offering top-ranked programs in fields ranging from technology and science to arts and business. Studying in Canada comes with affordability, personal growth, and life-lasting memories.',
    ]]),
    $facts('Canada', ['31 QS Ranked Universities in Canada', 'More Than 15,000 Programs at All Levels and Fields', 'Part-time Work Allowance Up to 20hrs a Week', 'Post-graduation Work Opportunities in World’s Leading Companies', 'Most Affordable Study-abroad Destination with Low Tuition Fees']),
    $courses('Canada', ['MBA & Other Business Management Programs', 'Media & Journalism Programs', 'Information Technology (IT)', 'Accounting & Finance Programs', 'Engineering', 'Human Resources Program', 'Health Science', 'Architecture', 'Animation', 'Biological Sciences'], 'Need a Guidance', 'Call Us Now'),
    $block('university_logos', ['heading' => 'Top 10 Universities in Canada with Highest International Student Enrollment', 'items' => $logos('Canada', [
        'University of Regina' => 'University-of-Regina', 'University of Windsor' => 'University-of-Windsor', 'Conestoga College' => 'Conestoga', 'Cape Breton University' => 'Cape-Breton-university', 'Nipissing University' => 'Nipissing-University', 'Laurentian University' => 'Laurentian-University', 'Kwantlen Polytechnic University' => 'Kwantlen-Polytechnic-University', 'LaSalle College' => 'Lasalle-college', 'Red River College' => 'Red-river-college', 'Saskatchewan Polytechnic' => 'Saskatchewan-Polytechnic', 'Seneca College' => 'Seneca-college',
    ])]),
    $block('country_tables', ['tables' => [$table('The Top Universities of Canada with their corresponding QS rank and Fees', ['University Name', 'Tuition Fee per year (CAD)', 'QS World University Ranking 2023 (Globally)'], [
        ['University of Toronto', '40,000', '21'], ['McGill University', '27,000', '30'], ['University of British Columbia', '34,000', '34'], ['University of Montreal', '17,000', '141'], ['University of Alberta', '21,000', '111'], ['University of Waterloo', '40,000', '112'], ['Western University', '23,000', '114'], ['University of Calgary', '37,000', '182'], ['McMaster University', '45,000', '189'], ['University of Ottawa', '30,000', '203'],
    ], 'QS rankings shown are for 2023.')]]),
    $block('admission_steps', ['eyebrow' => 'YOUR JOURNEY, STEP BY STEP', 'heading' => 'Admission Process for Study in Canada', 'items' => [
        ['title' => 'Registration', 'description' => 'With registration step, we gather your details and help you begin your application process to study in Canada'],
        ['title' => 'Application Processing', 'description' => "We help make sure your application matches the program rules and the university's academic requirements"],
        ['title' => 'Receive Offer Letter', 'description' => 'We guide you through the offer details and by paying a deposit, you can accept the offer for studying in Canada'],
        ['title' => '1st Semester Fees Payment', 'description' => 'We assist you in completing your payment promptly so you can confirm the enrollment to your preferred university'],
        ['title' => 'GIC Payment (Optional)', 'description' => 'We help you in figuring out and setting up the GIC payment if required, so you meet Canada study visa requirements.'],
        ['title' => 'Medical Checkup', 'description' => 'We support you in booking appointments and ensuring you have the correct certificates to meet the proper health criteria'],
        ['title' => 'Visa File Submission', 'description' => 'We assist you in managing the submission process and preparing documents for your Canada study visa application.'],
    ]]),
    $block('country_tables', ['tables' => [$table('Minimum Requirements for Study in Canada', ['Education Level', 'Percentage', 'IELTS', 'PTE', 'TOEFL'], [
        ['Diploma / Adv. / PG', 'Minimum 50%', '6.0/5.5', '60 Overall', '80 Overall'], ['Bachelor', 'Minimum 60%', '6.5/6.0', '60 Overall', '79 to 84'], ['Master', 'Minimum 70%', '6.5/6.0', '60 Overall', '80 Overall'],
    ])]]),
    $block('country_tables', ['tables' => [
        $table('Cost of Study in Canada', ['Tuition Fees', 'Cost'], [['Diploma / Adv. Diploma / PG Diploma', '15000 CAD to 22000 CAD per year'], ['Bachelor & Master Degree', '17,000 CAD to 40,000 CAD per year'], ['GIC', '20,635 CAD'], ['Application Fees', '80 CAD to 155 CAD'], ['Visa and Biometrics Fees', '235 CAD']]),
        $table('Intakes for Study in Canada', ['Intakes / Month', 'About the intake'], [['Winter (January)', 'Winter is perfect for anyone looking to start in the middle of the year.'], ['Spring (May)', 'In the spring, there are only a small number of courses to choose from.'], ['Fall (September)', 'Most programs kick off in the fall, making it the most popular season.']]),
    ]]),
    $block('country_documents', ['heading' => 'Document Checklist to Study in Canada', 'items' => $items(['Passport', '10th Mark sheet', '12th Mark sheet', 'Internship Certificate', 'Backlog Summary', 'IELTS / PTE / TOEFL scores', 'Diploma all mark sheets & certificates', 'Bachelor all mark sheets & certificates', 'Marriage Certificate', 'LOR & Transcript (For university application)', 'Current Job Appointment Letter / Salary Slips / Salary A/C Statement', 'Previous Job Appointment Letter / Salary Slips / Salary A/C Statement', 'Resume'])]),
    $block('country_cta', ['heading' => 'Fast-track Your Study in Canada journey with Us!', 'button_text' => 'Apply Now', 'button_url' => '#consultation-form']),
    $reviews, $videos('Canada', 'assets/home/Study-in-Canada.jpg'),
    $block('faqs', ['heading' => 'FAQs', 'description' => 'A little clarity before your Canadian study journey.', 'items' => [
        ['question' => 'What are the requirements to study in Canada?', 'answer' => 'Start with the academic and language requirements of your chosen programme. Gather your certificates, transcripts, passport, and supporting documents, then work with your counsellor to prepare your application.'],
        ['question' => 'Which are the best cities in Canada to study?', 'answer' => 'Choose a city around your course, budget, campus, and lifestyle. Compare the institutions in your shortlist and ask about accommodation, transport, and student support.'],
        ['question' => 'Can I study in Canada after 12th?', 'answer' => 'Explore undergraduate and diploma programmes that accept your school qualifications. Your options depend on your subjects, marks, language results, and the institution’s entry requirements.'],
        ['question' => 'Is Canada expensive to study?', 'answer' => 'Use the fees in this guide to begin your budget, then include accommodation, living expenses, travel, and other costs. Your final budget depends on the programme, institution, and city you choose.'],
        ['question' => 'Which tests are required to study in Canada?', 'answer' => 'Check which English-language tests your chosen institution accepts. The requirements table includes IELTS, PTE, and TOEFL scores; confirm the exact score and any other tests for your programme.'],
    ]]), $consultation,
];

$newZealandVideo = $videos('New Zealand', 'assets/home/Study-in-Newzealand.jpg');
$newZealandVideo['data']['items'] = [['title' => 'Your study journey in New Zealand', 'url' => '', 'image' => 'assets/home/Study-in-Newzealand.jpg']];
$newZealand = [
    $hero('New Zealand', 'Awaken the Explorer Within You', "With an Expert Study in\nNew Zealand Consultant", 'Giving a push to your adventurous educational life in New Zealand', 'assets/country/Study-in-Newzealand.png'),
    $block('country_intro', ['eyebrow' => 'Why study in New Zealand?', 'heading' => 'Study in New Zealand: Get Globally Recognized Education!', 'paragraphs' => [
        'New Zealand offers an exceptional education system followed by breathtaking landscapes and a vibrant multicultural society. International students in New Zealand gain internationally recognized degrees from renowned institutions in New Zealand.',
        'The New Zealand education system is based on the British, it comes at a lower cost than several other countries. Students with any subject interests are offered the best courses in New Zealand with an emphasis on innovation and research opportunities.',
    ]]),
    $facts('New Zealand', ['Visa Acceptance Rate Up to 88%', 'Part-time Work Allowance Up to 20 Hours a Week', 'Stay Back Options Up to 3 Years']),
    $courses('New Zealand', ['Computer Science and IT', 'Agriculture', 'Animation and VFX', 'Architecture', 'MBA', 'Health Sciences', 'Tourism and Hospitality', 'Creative Industries'], 'Can’t Choose One by Yourself?', 'Schedule Counselling Session'),
    $block('university_logos', ['heading' => 'Best New Zealand University for International Students', 'items' => $logos('New_Zealand-university', [
        'AUT University' => 'AUT-UNIVERSITY-1', 'ACG Colleges' => 'ACADEMIC-COLLEGES-GROUP-ACG-SENIOR-COLLEGE-PARNELL-COLLEGE-SUNDERLAND-STRATHALLAN-TAURANGA-NEW-ZEALAND-INTERNATIONAL-COLLEGE-NORTON-COLLEGE-THE-CAMPBELL-INSTITUTE', 'NZMA' => 'NZMA-ACG-GROUP', 'New Zealand School of Tourism' => 'NEW-ZEALAND-SCHOOL-OF-TOURISM-ACG-GROUP', 'South Seas Film and TV School' => 'SOUTH-SEAS-FILM-AND-TV-SCHOOL-ACG-GROUP', 'University of Auckland' => 'UNIVERSITY-OF-AUCKLAND', 'Auckland Institute of Studies' => 'AUCKLAND-INSTITUTE-OF-STUDIES-Formerly-AIS-ST.HELENS', 'Cornell Institute of Business & Technology' => 'CORNELL-INSTITUTE-OF-BUSINESS-TECHNOLOGY', 'Media Design School' => 'MEDIA-DESIGN-SCHOOL', 'Manukau Institute of Technology' => 'MANUKAU-INSTITUTE-OF-TECHNOLOGY', 'New Zealand School of Education' => 'NEW-ZEALAND-SCHOOL-OF-EDUCATION-NZSE', 'New Zealand Tertiary College' => 'NEW-ZEALAND-TERTIARY-COLLEGE-NZTC', 'Unitec Institute of Technology' => 'UNITEC-INSTITUTE-OF-TECHNOLOGY', 'The Cut Above Academy' => 'THE-CUT-ABOVE-ACADEMY-ACG-GROUP', 'North Shore International Academy' => 'NORTH-SHORE-INTERNATIONAL-ACADEMY-NSIA-ACG-GROUP',
    ])]),
    $block('country_tables', ['tables' => [$table('The Top Universities of New Zealand with their corresponding QS rank and Fees', ['University Name', 'Average Tuition Fee (per year) NZD', 'QS Rank 2024'], [
        ['University of Auckland', '32,000 - 44,000', '68'], ['University of Otago', '22,000 - 35,000', '206'], ['Victoria University of Wellington', '25,000 - 35,000', '241'], ['University of Canterbury', '28,000 - 37,000', '256'], ['University of Waikato', '25,000 - 34,000', '250'], ['Massey University', '25,000 - 35,000', '239'], ['Lincoln University', '26,000 - 32,000', '362'], ['Auckland University of Technology', '26,000 - 34,000', '407'],
    ], 'QS rankings shown are for 2024.')]]),
    $block('country_tables', ['tables' => [
        $table('Cost to Study in New Zealand', ['Education Level', 'Tuition Fees to Study in New Zealand'], [['Undergraduate Program', 'NZD 22,000 to 35,000'], ['Postgraduate Program', 'NZD 26,000 to 37,000'], ['Ph.D.', 'NZD 6500 to 9000'], ['MBA', 'NZD 31,000 to 50,000']]),
        $table('New Zealand Study Intakes', ['Intakes', 'Timeline of Intake', 'Application Period'], [['Semester-1 Intake', 'February to June', 'January/February'], ['Semester-2 Intake', 'July to November', 'July']]),
    ]]), $reviews, $newZealandVideo,
    $block('faqs', ['heading' => 'FAQs', 'description' => 'Find your next step in New Zealand.', 'items' => [
        ['question' => 'What are the document requirements to study in New Zealand?', 'answer' => 'Prepare your passport, academic certificates, transcripts, and any language results or supporting documents requested by your institution. Your counsellor can help you organise a programme-specific checklist.'],
        ['question' => 'Am I eligible to work while studying in New Zealand?', 'answer' => 'Check the conditions attached to your visa and confirm your options with your institution before making work plans.'],
        ['question' => 'Where to study in New Zealand after the 12th?', 'answer' => 'Compare undergraduate and diploma courses at the institutions in this guide. Match your school subjects, marks, interests, and budget to the programme’s entry requirements.'],
        ['question' => "Do I need a visa to study Master's in New Zealand?", 'answer' => 'Discuss your nationality, current status, and intended course with your counsellor, and confirm which study permission you need through the relevant official application process.'],
    ]]), $consultation,
];

$germany = [
    $hero('Germany', 'Find Your Gateway to Greatness of Germany', "With Best Study\nin Germany Consultant", 'Gain an amazing life experience and career advancement opportunities in Germany with us', 'assets/country/Study-in-Germany-1.png'),
    $block('country_intro', ['eyebrow' => 'Why study in Germany', 'heading' => 'Study in Germany: Mark a Good Change!', 'paragraphs' => [
        'Germany is packed with history, top-ranked universities, vibrant nightlife, and art galleries - no wonder why thousands of international students chose Germany to pursue their education. Germany is fast becoming a popular study-abroad destination with all the benefits it has to offer students.',
        'Universities in Germany rank among the best across the world with an above-average education. Every international student in Germany will find a study program that fits their requirements with a lot lower tuition fees.',
    ]]),
    $facts('Germany', ['Apply to Multiple Universities with One Set of Application Documents', 'More Than 450 Universities and 17,500 Study Programs to Choose From', 'Stay Back for an Additional 18 Months to Get Work Opportunities']),
    $courses('Germany', ['Engineering', 'Natural Sciences', 'Business Management', 'Architecture', 'Medicine and Dentistry', 'Economics', 'Law', 'Psychology', 'Automobile', 'Philosophies and Humanities Art', 'Mathematics and Computer Science'], 'Counselling to Choose the Right Path?', 'Schedule Your Counselling Session'),
    $block('university_logos', ['heading' => 'Top Universities in Germany for International Students', 'items' => $logos('Germany-university', [
        'GISMA Business School' => 'GISMA-Business-School', 'IU International University of Applied Science' => 'IU-International-University-of-applied-science', 'SRH Hochschule Berlin' => 'SRH-Hochschule-Berlin', 'Berlin School of Business and Innovation' => 'Berlin-School-of-Business-and-Innovation', 'Arden University' => 'Arden-University', 'FOM University of Applied Science for Economics and Management' => 'FOM-University-of-Applied-Science-for-Economics-and-Management-1',
    ])]),
    $block('country_tables', ['tables' => [$table('The Top Universities of Germany with their corresponding QS rank and Fees', ['University Name', 'Average Annual Tuition Fees (in Euro)', 'QS WUR, 2024'], [
        ['Technical University of Munich', 'Euro 276 - Euro 305', '37'], ['Universitat Heidelberg', 'Euro 372', '87'], ['Humboldt-Universitat zu Berlin', 'Euro 307 - Euro 350', '120'], ['RWTH Aachen University', 'Euro 575', '106'], ['Eberhard Karls Universitat Tubingen', 'Euro 3000', '213'], ['Ludwig-Maximilians-Universitat Munchen', 'Euro 258 - Euro 287', '54'], ['Freie Universitat Berlin', 'Euro 4000 - Euro 8000', '98'], ['KIT, Karlsruhe Institute of Technology', 'Euro 3000 - Euro 18,000', '119'], ['Technische Universitat Berlin (TU Berlin)', 'Euro 308', '154'], ['Albert-Ludwigs-Universitat Freiberg', 'Euro 300', '192'],
    ], 'QS rankings shown are for 2024.')]]),
    $block('country_tables', ['tables' => [
        $table('Cost to Study in Germany', ['Education Level', 'Tuition Fees to Study in Germany'], [['Undergraduate Program', 'EUR 500 to 20,000'], ['Postgraduate Program', 'EUR 5000 to 30,000'], ['Ph.D.', 'EUR 300 to 3000'], ['MBA', 'EUR 8000 to 50,000']]),
        $table('Germany Study Intakes', ['Intakes', 'Timeline of Intake', 'Application Period'], [['Winter Intake', 'September to March', 'May to August'], ['Summer Intake', 'April to September', 'December to January']]),
    ]]), $reviews,
    $block('faqs', ['heading' => 'FAQs', 'description' => 'Prepare for your German education journey.', 'items' => [
        ['question' => 'Can I study in Germany in the English language?', 'answer' => 'Look for programmes taught in English and check the institution’s language requirements. Some courses may require German or a combination of languages.'],
        ['question' => 'How much money do I need to finance my stay in Germany?', 'answer' => 'Build a budget for your course fees, accommodation, living expenses, travel, and insurance. Check the exact costs and any financial documentation required for your individual application.'],
        ['question' => 'Are international students allowed to work while studying in Germany?', 'answer' => 'Check the conditions applicable to your status and programme with your institution before accepting work.'],
        ['question' => 'What are the document requirements to study in Germany?', 'answer' => 'Gather your passport, academic records, and language results, then check the programme’s requirements for transcripts, supporting statements, and other application documents.'],
    ]]), $consultation,
];

$uk = [
    $hero('UK', 'A Promising Career in UK', "With Best Study in UK\nConsultants\nin Gandhinagar", 'Rich in history, culture, and education', 'assets/country/Study-in-UK.png'),
    $block('country_intro', ['eyebrow' => 'Why study in the UK?', 'heading' => 'Study in UK - Experience the Excellence', 'paragraphs' => [
        'Steeped in history, the UK attracts millions of students every year. The top universities in the UK are known for their brainy teachers and fancy research labs. Choose from tons of different courses and colleges to make a great future in the UK.',
        'A giant mix of cultures in the UK is perfect for Indian students willing to explore. The shorter course durations, better post-graduation opportunities, and high employability rate - make it the top study-abroad destination for Indian students.',
    ]]),
    $facts('the UK', ['4 out of the world’s top 10 universities are rooted in the UK', 'Every year, more than 500,000 students choose to study in the UK', "Save time and money - Complete your master's programs in 1 year", 'Hands-on learning and incorporating internships to make you job-ready', 'Over 1500 scholarships available in top UK universities']),
    $courses('the UK', ['Engineering', 'Architecture', 'MBA', 'Arts and Design Studies', 'Computer Science', 'Politics', 'Economics', 'Animation', 'Nursing', 'Digital Media', 'Account & Finance'], 'Want help?', 'Give us a call'),
    $block('university_logos', ['heading' => 'Top 10 Universities in the UK with Highest International Student Enrollment', 'items' => $logos('uk-university', [
        'University of Portsmouth' => 'University-of-Portsmouth-', 'Anglia Ruskin University' => 'ANGLIA-RUSKIN-UNIVERSITY', 'Brunel University London' => 'Brunel-University-London', 'University of Sheffield' => 'University-of-Sheffield', 'De Montfort University' => 'De-Montfort-University-', 'Birmingham City University' => 'BIRMINGHAM-CITY-UNIVERSITY', 'Coventry University' => 'Coventry-University-', 'Edinburgh Napier University' => 'Edinburgh-Napier-University-', 'Heriot-Watt University' => 'Heriot-Watt-University-', 'Swansea University' => 'Swansea-University', 'Teesside University' => 'Teesside-University-', 'University of Bedfordshire' => 'University-of-Bedfordshire-', 'University of Essex' => 'University-of-Essex-', 'University of Greenwich' => 'University-of-Greenwich-', 'University of Sunderland' => 'University-of-Sunderland-',
    ])]),
    $block('country_tables', ['tables' => [$table('The Top Universities of the UK with their corresponding QS rank', ['University Name', 'QS Rank 2024'], [
        ['University of Cambridge', '2'], ['University of Oxford', '3'], ['Imperial College London', '6'], ['University College London', '10'], ['London School of Economics', '27'], ['University of Edinburgh', '30'], ["King's College London", '33'], ['University of Manchester', '36'], ['University of Bristol', '44'], ['University of Glasgow', '59'],
    ], 'QS rankings shown are for 2024.')]]),
    $block('country_tables', ['tables' => [
        $table('Cost to Study in the UK', ['Education Level', 'Tuition Fees to Study in the UK'], [['Undergraduate Program A', '$8000 to $30,000'], ['Post-graduate Program', '$12,000 to $35,000'], ['MBA', '$35,000 to $58,000'], ['Ph.D.', '$15,000 to $35,000']]),
        $table('UK Study Intakes', ['Intakes', 'Timeline of Intake', 'Application Period'], [['Fall Intake', 'September to December', 'December to July'], ['Winter Intake', 'January to April', 'September to November'], ['Summer Intake', 'May to August', 'October to November']]),
    ]]), $reviews, $videos('the UK', 'assets/home/Study-in-UK.jpg'),
    $block('faqs', ['heading' => 'FAQs', 'description' => 'Answers for your next chapter in the UK.', 'items' => [
        ['question' => 'Is Education in the UK expensive?', 'answer' => 'Your budget depends on your programme, institution, and city. Begin with the tuition table in this guide and add accommodation, living expenses, travel, and other costs.'],
        ['question' => 'Can I get a scholarship to study in the UK?', 'answer' => 'Ask your shortlisted institutions about available scholarships. Check each award’s eligibility criteria, application documents, and deadline.'],
        ['question' => 'What to study in the UK after graduation?', 'answer' => 'Compare postgraduate programmes with your academic background, interests, and career goals. Our counsellors can help you prepare a suitable course shortlist.'],
        ['question' => 'How many options are available for student accommodation in the UK?', 'answer' => 'Explore university-managed accommodation, private student residences, and shared housing. Compare availability, location, costs, and terms with your institution’s accommodation team.'],
        ['question' => 'Which entrance exams are required to study in the UK?', 'answer' => 'Requirements vary by course and institution. Check the accepted language tests and whether your chosen programme asks for any subject-specific admissions tests.'],
    ]]), $consultation,
];

return [
    'study-abroad/canada' => ['title' => 'Study in Canada', 'content' => ['country' => 'Canada', 'flag' => 'assets/country/country-flags/Canada.png', 'blocks' => $canada]],
    'study-abroad/new-zealand' => ['title' => 'Study in New Zealand', 'content' => ['country' => 'New Zealand', 'flag' => 'assets/country/country-flags/new-zealand.png', 'blocks' => $newZealand]],
    'study-abroad/germany' => ['title' => 'Study in Germany', 'content' => ['country' => 'Germany', 'flag' => 'assets/country/country-flags/germany.png', 'blocks' => $germany]],
    'study-abroad/uk' => ['title' => 'Study in UK', 'content' => ['country' => 'UK', 'flag' => 'assets/country/country-flags/united-kingdom.png', 'blocks' => $uk]],
];
