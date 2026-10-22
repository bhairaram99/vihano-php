<?php

// Included by countries.php, sharing its content builders and supplied reviews.
$singleVideo = function (string $country, string $image) use ($videos) {
    $video = $videos($country, $image);
    $video['data']['items'] = array_slice($video['data']['items'], 0, 1);
    return $video;
};

$france = [
    $hero('France', 'Feel France Closely', "With Best Study in\nFrance Consultant", 'Take a flight to the finest career opportunities with the best study in France consultants', 'assets/country/Study-in-France.png'),
    $block('country_intro', ['eyebrow' => 'Why study in France?', 'heading' => 'A Dreamy Student Life with Affordability.', 'paragraphs' => [
        'Studying in France is not just an academic chase, instead, it is an opportunity to match your dreamy educational life which too by keeping your bank accounts saved. This modern country takes pride in some of the best inventions of the world.',
        'French education is one of the best education systems in Europe, and the world. International students in France are given the best work exposure after their studies and of course part-time job opportunities to keep their pockets a little happy.',
    ]]),
    $facts('France', ['1-Year Master Programs', 'Paid Internship Opportunities', 'Affordable Quality Education with Advantageous Scholarships', 'Over 1500 courses Taught in English', 'Stay Back Options Up to 12 to 24 Months']),
    $courses('France', ['MBA', 'Data Science & Analytics', 'Engineering', 'Brand Management', 'Finance', 'Fashion Designing', 'Computer Science', 'Culinary Studies', 'Film Studies', 'Philosophy', 'Business Management', 'Medicine'], 'Need a Course Guidance?', 'Schedule a Call'),
    $block('university_logos', ['heading' => 'Top 10 France Universities with Highest International Student Enrollment', 'items' => $logos('France', [
        'Aivancity Paris Cachan' => 'Aivancity-Paris-Cachan-La-Grande-Ecole-de-lintelligence-Artificielle-Et-De-La-Data', 'NEOMA Business School' => 'NEOMA-Business-School', 'CDP' => 'CDP', 'Excellia Group' => 'Excellia-Group', 'EM Normandie Business School' => 'EM-normandie-Business-School', 'SKEMA Business School' => 'SKEMA-Business-School', 'Paris School of Business' => 'Paris-school-of-Business', 'Montpellier Business School' => 'Montpellier-Business-School', 'EPITA School of Engineering and Computer Science' => 'EPITA-School-of-Engineering-And-computer-science',
    ])]),
    $block('country_tables', ['tables' => [
        $table('Cost to Study in France', ['Education Level', 'Average Tuition Fees to Study in France'], [['Undergraduate Program', 'EUR 21,400'], ['Postgraduate Program', 'EUR 22,700'], ['Ph.D.', 'EUR 10,500'], ['MBA', 'EUR 31,500 to 98,500']]),
        $table('France Study Intakes', ['Intakes', 'Timeline of Intake', 'Application Period'], [['Spring Intake', 'January to July', 'September to November'], ['Fall Intake', 'September', 'January to March']]),
    ]]), $reviews, $singleVideo('France', 'assets/home/Study-in-France.jpg'),
    $block('faqs', ['heading' => 'FAQs', 'description' => 'A little clarity for your French study journey.', 'items' => [
        ['question' => 'Do I need to be fluent in French to study in France?', 'answer' => 'Check the teaching language of your chosen programme. English-taught courses have their own language requirements, while French-taught courses may ask for proof of French proficiency.'],
        ['question' => 'How can I apply to French universities?', 'answer' => 'Shortlist programmes, check their entry requirements and deadlines, and prepare your academic records and language results. Our counsellors can help you organise the application steps.'],
        ['question' => 'Can I work in France while pursuing my studies?', 'answer' => 'Confirm the conditions attached to your study permission and discuss your options with your institution before accepting work.'],
        ['question' => 'Is France good to study?', 'answer' => 'Explore the courses, institutions, and cultural opportunities described in this guide. Compare them with your academic interests, budget, and career plans to find the right fit.'],
        ['question' => 'How much is the living cost to study in France?', 'answer' => 'Living costs depend on your city, accommodation, and lifestyle. Prepare a budget for housing, food, transport, insurance, and everyday expenses alongside your tuition fees.'],
    ]]), $consultation,
];

$malta = [
    $hero('Malta', 'Raise Your Educational Standards', "With Best Considered\nMalta Study Visa Consultant", 'Your gateway to a well-established education system and exciting career opportunities in Malta', 'assets/country/Study-in-Malta.png'),
    $block('country_intro', ['eyebrow' => 'Why study in Malta', 'heading' => 'Study in Malta: Higher Education at Minimum Cost', 'paragraphs' => [
        'A European country - Malta offers a top-notch education followed by the British Model. Compared to other European countries, Malta has significantly lower tuition fees and a more budget-friendly living cost.',
        'The top universities in Malta include the University of Malta and American University Malta - which offer a wide range of programs from biology to business management, taught by experienced faculties. The booming economy of Malta possesses exciting career prospects for international students in various fields.',
    ]]),
    $facts('Malta', ['Study in Malta Without IELTS', 'Educational Gap Accepted', 'Rolling Intakes Every 2 Months', 'Free Healthcare for International Students', 'Access to Explore All 26 Schengen Countries']),
    $courses('Malta', ['Information Technology', 'Computer Science', 'Tourism and Hospitality', 'Finance', 'Aviation', 'Healthcare and Medicine', 'Business and Management', 'Social and Behavioral Science', 'Fine Arts and Design'], 'Choose the Right Educational Path For You!', 'Schedule a Call'),
    $block('country_university', ['eyebrow' => 'YOUR FUTURE CAMPUS', 'heading' => 'Top University in Malta', 'name' => 'Global College Malta (GCM)', 'paragraphs' => [
        "Global College Malta (GCM) is a popular choice among international students who want to study in Malta. GCM is a prestigious and innovative private higher education institution, with a strong focus on students. GCM offers a wide range of undergraduate and postgraduate courses that are carefully crafted in collaboration with industry experts, and that encourage creativity, problem-solving, critical thinking, and other important skills. These courses are designed to improve your employability and help you build a successful career in your chosen field. Learning at GCM is a rewarding experience that you won't regret.",
    ]]),
    $block('country_tables', ['tables' => [
        $table('Cost to Study in Malta', ['Education Level', 'Tuition Fees at Public Universities in Malta'], [['Undergraduate Program', 'EUR 2000 to 10,800'], ['Postgraduate Program', 'EUR 6000 to 31,000'], ['Ph.D.', 'EUR 8000 to 15,000'], ['MBA', 'EUR 10,000 to 20,000']]),
        $table('Malta Study Intakes', ['Intakes', 'Timeline of Intake', 'Application Period'], [['October Intake', '—', 'July to September'], ['February Intake', 'September to December', 'December to January']]),
    ]]), $reviews, $singleVideo('Malta', 'assets/home/Study-in-Malta.jpg'),
    $block('faqs', ['heading' => 'FAQs', 'description' => 'Prepare for your next chapter in Malta.', 'items' => [
        ['question' => 'What documents do I need to apply for a student visa in Malta?', 'answer' => 'Prepare your passport, admission information, and academic records, then confirm the supporting documents required for your individual application with your counsellor and the relevant official application service.'],
        ['question' => 'Do I need to speak Maltese to study in Malta?', 'answer' => 'Check the teaching language and language requirements of your chosen course. Ask the institution what evidence of language proficiency it accepts.'],
        ['question' => 'What are the different types of student accommodation available in Malta?', 'answer' => 'Ask your institution about student residences, shared accommodation, and private rentals. Compare availability, location, costs, and rental terms before choosing.'],
        ['question' => 'Is Malta a good place to study for international students?', 'answer' => 'Compare Malta’s programmes, education options, and student life with your goals and budget. Our counsellors can help you explore the institutions and courses in this guide.'],
    ]]), $consultation,
];

$ireland = [
    $hero('Ireland', 'Career in Ireland? Making It.', "Get a First-Rate Education\nWith Top Study in Ireland\nConsultant", 'Get expert guidance and find the perfect path for you', 'assets/country/Study-in-Ireland.png'),
    $block('country_intro', ['eyebrow' => 'Why study in Ireland?', 'heading' => 'Study in Ireland: Earn, Learn, & Explore', 'paragraphs' => [
        'Ireland is a country with strong economics and a high demand for skilled graduates. Studying in Ireland can position you perfectly for exciting career opportunities after graduation, possibly with the chance of staying and working in Ireland under a post-study work visa.',
        'As an English-speaking nation, Ireland eliminates any language barrier for many international students. Universities in Ireland consistently rank high for quality education and offer internationally recognized degrees to students.',
    ]]),
    $facts('Ireland', ['Around 96% Student Visa Success Rate', 'Most Likely to Get a Job in Ireland with 74% Employability Rate', 'Upto 2 Years Post-Study Work Visa']),
    $courses('Ireland', ['Computer Science', 'Information Technology', 'Business Analytics', 'Engineering', 'Life Sciences', 'Tourism and Hospitality Management', 'Investment Banking and Finance', 'Data Science'], 'Need a Guidance', 'Call Us Now'),
    $block('university_logos', ['heading' => 'International Students Scholarships in Ireland', 'items' => $logos('Ireland-university', [
        'American College Dublin' => 'American-College-Dublin', 'Dublin City University' => 'Dublin-City-University', 'Griffith College' => 'Griffith-College', 'Maynooth University' => 'Maynooth-University', 'Munster Technological University' => 'Munster-Technological-University', 'Trinity College Dublin' => 'Trinity-College', 'Technological University Dublin' => 'Technological-University-Dublin', 'University College Cork' => 'University-College-Cork', 'University of Galway' => 'University-of-Galway', 'University of Limerick' => 'University-of-Limerick',
    ])]),
    $block('country_tables', ['tables' => [$table('The Top Universities of Ireland with their corresponding QS rank and Fees', ['University Name', 'Tuition Fee per year (EUR)', 'QS World University Ranking 2023 (Globally)'], [
        ['Trinity College Dublin', '€19,000 - €34,000', '104'], ['University College Dublin', '€14,000 - €34,000', '168'], ['National University of Ireland, Galway', '€14,000 - €20,000', '238'], ['University College Cork', '€14,000 - €20,000', '295'], ['University of Limerick', '€12,000 - €20,000', '432'], ['Dublin City University', '€12,000 - €20,000', '491'], ['Maynooth University', '€12,000 - €20,000', '701-750'], ['University College Dublin (UCD) - Michael Smurfit Graduate Business School', '€12,000 - €34,000', 'N/A'], ['Dublin Institute of Technology (DIT) - Technological University Dublin', '€9,000 - €15,000', 'N/A'],
    ], 'QS rankings shown are for 2023.')]]),
    $block('country_scholarships', ['heading' => 'International Students Scholarships in Ireland', 'items' => $items(['Trinity College Dublin Scholarships', 'The Walsh Fellowship', 'The Government of Ireland International Education Scholarship', 'Government of Ireland International Education Scholarship', 'Scholarships by External Sources', 'University College Cork Scholarships', 'Fulbright Scholarships'])]),
    $block('country_tables', ['tables' => [
        $table('Cost to Study in Ireland', ['Education Level', 'Tuition Fees to Study in Ireland'], [['Undergraduate Program', 'EUR 9850 to 25,500'], ['Postgraduate Program', 'EUR 9500 to 34,500'], ['Ph.D.', 'EUR 9000 to 30,000'], ['MBA', 'EUR 15,000 to 40,000']]),
        $table('Ireland Study Intakes', ['Intakes', 'Timeline of Intake', 'Application Period'], [['Autumn Intake', 'September/October', 'February to May'], ['Spring Intake', 'January/February', 'October to November'], ['Rolling Intake', 'Throughout the Year', 'Ongoing Basis']]),
    ]]), $reviews,
    $block('faqs', ['heading' => 'FAQs', 'description' => 'Get ready to earn, learn, and explore.', 'items' => [
        ['question' => 'How much does it cost to study in Ireland?', 'answer' => 'Begin with the tuition fees in this guide and include accommodation, living expenses, travel, and other costs. Confirm the exact fees for your selected course and institution.'],
        ['question' => 'Are there scholarships available for international students in Ireland?', 'answer' => 'Explore the scholarship options listed above and those offered by your shortlisted institutions. Check eligibility, required documents, and application deadlines for each award.'],
        ['question' => 'Can I work while studying in Ireland?', 'answer' => 'Confirm the conditions attached to your study permission with your institution before accepting work or making work plans.'],
        ['question' => 'What are popular courses to study in Ireland?', 'answer' => 'The courses in this guide include Computer Science, Information Technology, Business Analytics, Engineering, Life Sciences, Tourism and Hospitality Management, Investment Banking and Finance, and Data Science.'],
    ]]), $consultation,
];

$finland = [
    $hero('Finland', 'Achieve Your Academic Goals', "With Best Study\nin Finland Consultant\nin Gandhinagar", 'Let our consultants guide you through your educational path to study in Finland', 'assets/country/Study-in-Finland.png'),
    $block('country_intro', ['eyebrow' => 'Why study in Finland?', 'heading' => 'Study in Finland: Your Smart Study-Abroad Choice', 'paragraphs' => [
        'Studying in Finland presents a blend of academic excellence, innovation, and cultural richness. Renowned for its high-quality education system, Finnish universities offer a wide array of English-taught programs across disciplines like technology, business, and natural sciences.',
        "Finland's strong economy and progressive policies also create favorable conditions for post-graduation employment. International students often find part-time work opportunities during their studies and pathways to secure jobs in sectors aligned with their degrees.",
    ]]),
    $facts('Finland', ['Find employment Within a Year of Graduating', 'Upto Two-Year post Study Residence Permit', 'QS World-Ranked Universities']),
    $courses('Finland', ['Computer Science & IT', 'Technology & Engineering', 'Business Administration', 'Tourism & Hospitality Management', 'Data Science', 'Design & Arts', 'Social Sciences', 'Healthcare & well-being'], 'Need Guidance in Choosing Right Path?', 'Call Us Now'),
    $block('university_logos', ['heading' => 'Top 10 Universities in Finland with Highest International Student Enrollment', 'items' => $logos('Finland-university', [
        'Aalto University' => 'Aalto-University', 'University of Turku' => 'University-of-Turku-Finland', 'University of Helsinki' => 'University-of-Helsinki-Finland', 'University of Eastern Finland' => 'University-of-Eastern-Finland', 'University of Oulu' => 'University-of-Oulu-Finland', 'Abo Akademi University' => 'Abo-Akademi-University-Finland', 'Hanken School of Economics' => 'Hanken-School-of-Economics-Finland', 'Lappeenranta University of Technology' => 'Lappeenranta-University-of-Technology-Finland', 'Tampere University' => 'Tampere-University-Finland', 'University of Jyvaskyla' => 'University-of-Jyvaskyla-Finland',
    ])]),
    $block('country_tables', ['tables' => [
        $table('Cost to Study in Finland', ['Education Level', 'Tuition Fees to Study in Finland'], [['Undergraduate Program', 'EUR 6000 TO 18,000'], ['Postgraduate Program', 'EUR 8000 to 25,000'], ['Ph.D.', 'EUR 10,000 to 18,000'], ['MBA', 'EUR 12,000 to 35,000']]),
        $table('Finland Study Intakes', ['Intakes', 'Timeline of Intake', 'Application Period'], [['Autumn Intake', 'September to December', 'January'], ['Spring Intake', 'January to May', 'September']]),
    ]]), $reviews,
    $block('faqs', ['heading' => 'FAQs', 'description' => 'Plan your next step in Finland.', 'items' => [
        ['question' => 'Are scholarships available to study in Finland?', 'answer' => 'Ask your shortlisted institutions about scholarships and tuition support. Check each award’s eligibility, application requirements, and deadline.'],
        ['question' => 'Can I work while studying in Finland?', 'answer' => 'Check the conditions attached to your study permission and discuss your options with your institution before accepting work.'],
        ['question' => 'How can I apply to study in Finland?', 'answer' => 'Choose your programmes, check entry requirements and application dates, and prepare your academic records and language results. Our counsellors can help you organise a suitable application plan.'],
        ['question' => 'Is studying in Finland expensive?', 'answer' => 'Use the tuition table in this guide as a starting point and add accommodation, living expenses, travel, and insurance. Your final budget depends on your programme, institution, and location.'],
    ]]), $consultation,
];

return [
    'study-abroad/france' => ['title' => 'Study in France', 'content' => ['country' => 'France', 'flag' => 'assets/country/country-flags/france.png', 'blocks' => $france]],
    'study-abroad/malta' => ['title' => 'Study in Malta', 'content' => ['country' => 'Malta', 'flag' => 'assets/country/country-flags/malta.png', 'blocks' => $malta]],
    'study-abroad/ireland' => ['title' => 'Study in Ireland', 'content' => ['country' => 'Ireland', 'flag' => 'assets/country/country-flags/ireland.png', 'blocks' => $ireland]],
    'study-abroad/finland' => ['title' => 'Study in Finland', 'content' => ['country' => 'Finland', 'flag' => 'assets/country/country-flags/finland.png', 'blocks' => $finland]],
];
