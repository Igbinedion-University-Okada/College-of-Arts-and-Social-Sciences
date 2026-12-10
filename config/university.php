<?php
// Edit this file to change menus, slides, departments, news and page text.
return [
    'name' => 'Igbinedion University, Okada',
    'phone' => '+234 803 769 5165',
    'email' => 'admissions@iuokada.edu.ng',
    'address' => 'Okada, Edo State, Nigeria',
    'quick' => ['Student Portal' => '#', 'Staff Repository' => '#', 'LMS' => '#', 'Staff Profile Registration' => '#', 'CDL' => '#', 'OER' => '#'],

    // Put images in public/images/slides/ (1.jpg, 2.jpg, 3.jpg). A brand gradient shows if missing.
    'slides' => [
        ['img' => 'images/slides/1.jpg', 'title' => 'College of Health Sciences and Teaching Hospital Complex', 'text' => 'Training the next generation of healthcare professionals.', 'cta' => 'Apply Here'],
        ['img' => 'images/slides/2.jpg', 'title' => 'Faculty of Natural and Applied Sciences', 'text' => 'Modern laboratories, computing facilities and research-led teaching.', 'cta' => 'Explore Programmes'],
        ['img' => 'images/slides/3.jpg', 'title' => 'A Campus Built for Learning', 'text' => 'Quality education in a safe, serene environment in Okada, Edo State.', 'cta' => 'Start Your Application'],
    ],

    'faculties' => [
        'health-sciences' => ['name' => 'College of Health Sciences', 'departments' => [
            'medicine-surgery' => 'Medicine and Surgery', 'nursing' => 'Nursing Science', 'anatomy' => 'Anatomy',
            'physiology' => 'Physiology', 'medical-laboratory-science' => 'Medical Laboratory Science']],
        'natural-applied-sciences' => ['name' => 'Faculty of Natural and Applied Sciences', 'departments' => [
            'computer-science' => 'Computer Science', 'microbiology' => 'Microbiology', 'biochemistry' => 'Biochemistry',
            'physics' => 'Physics', 'chemistry' => 'Chemistry']],
        'social-management-sciences' => ['name' => 'Faculty of Social and Management Sciences', 'departments' => [
            'accounting' => 'Accounting', 'business-administration' => 'Business Administration',
            'economics' => 'Economics', 'mass-communication' => 'Mass Communication']],
        'law' => ['name' => 'Faculty of Law', 'departments' => ['law' => 'Law']],
    ],

    'news' => [
        ['date' => 'Dec 2026', 'title' => 'First Semester Examination Timetable Released', 'text' => 'The timetable is now available on the student portal and departmental notice boards.'],
        ['date' => 'Nov 2026', 'title' => 'Students Win Inter-University Hackathon', 'text' => 'Congratulations to our students for an outstanding performance at the national finals.'],
        ['date' => 'Oct 2026', 'title' => 'New Research Laboratory Commissioned', 'text' => 'The new laboratory will support postgraduate research and industry collaboration.'],
    ],

    'pages' => [
        'about-us' => ['title' => 'About Us', 'body' => ['Igbinedion University, Okada is a leading private university in Nigeria, committed to excellence in teaching, research and community service.', 'Our mission is to produce graduates who are skilled, ethical and ready to lead in a global society.']],
        'admission' => ['title' => 'Admission', 'body' => ['We admit students through UTME, Direct Entry and postgraduate routes. Visit the admissions office or email us for requirements and the current fees structure.', 'Applications are submitted online through the student portal.']],
        'academics' => ['title' => 'Academics', 'body' => ['Browse our colleges, faculties and departments from the Academics menu. Each department offers modern curricula, experienced lecturers and strong industry links.']],
        'research' => ['title' => 'Research and Innovation', 'body' => ['The university supports research across health, science, technology, business and law, with active partnerships locally and internationally.']],
        'library' => ['title' => 'Library', 'body' => ['The library provides printed and electronic resources, study spaces and research support for students and staff.']],
        'contact' => ['title' => 'Contact Us', 'body' => ['Address: Okada, Edo State, Nigeria.', 'Phone: +234 803 769 5165', 'Email: admissions@iuokada.edu.ng']],
    ],
];
