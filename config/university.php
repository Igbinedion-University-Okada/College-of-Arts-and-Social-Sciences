<?php
// Edit this file to change menus, slides, departments, highlights and page text.
// Content is taken from the College website, https://cass.iuokada.edu.ng/
return [
    'name' => 'College of Arts and Social Sciences',
    'university' => 'Igbinedion University, Okada',
    'short' => 'CASS',
    'phone' => '+234 803 769 5165',
    'email' => 'admissions@iuokada.edu.ng',
    'address' => 'Okada, Edo State, Nigeria',
    'quick' => [
        'University Homepage' => 'https://iuokada.edu.ng/',
        'Admission Guide' => 'https://www.iuokada.edu.ng/admission-instructions/',
        'Contact the University' => 'https://www.iuokada.edu.ng/contact-us/',
    ],

    // Put images in public/images/slides/ (1.jpg, 2.jpg, 3.jpg). A brand gradient shows if missing.
    'slides' => [
        ['img' => 'images/slides/1.jpg', 'title' => 'College of Arts and Social Sciences', 'text' => 'One of the five pioneer colleges of Igbinedion University, Okada, in full academic operation since 1999.', 'cta' => 'Apply Here'],
        ['img' => 'images/slides/2.jpg', 'title' => 'Eight NUC-Accredited Programmes', 'text' => 'From Economics and Mass Communication to English, Theatre Arts and International Relations.', 'cta' => 'Explore Programmes'],
        ['img' => 'images/slides/3.jpg', 'title' => 'Postgraduate Study from PGD to PhD', 'text' => 'Most of our departments offer postgraduate programmes, taught by over 52 professors and lecturers.', 'cta' => 'Start Your Application'],
    ],

    'dean' => [
        'name' => 'Prof. Sylvester Onyeoma',
        'title' => 'Dean, College of Arts and Social Sciences',
        'body' => [
            'Welcome to the College of Arts and Social Sciences (CASS). The College is one of the five pioneer colleges that started full academic operations in 1999, at the inception of Igbinedion University, Okada.',
            'The College has two major fields of study: the Arts, with the Departments of English (Literary Arts and Foreign Languages) and Theatre Arts and Film Production, and the Social Sciences, with the Departments of Economics, Geography, Mass Communication, Political Science, Sociology and International Relations.',
            'The College has over 52 lecturers, including Professors, Associate Professors and Lecturers, who have trained undergraduates with the knowledge and research skills they need for employment. All our departments are fully accredited by the National Universities Commission (NUC), and every department except English (Literary Arts and Foreign Languages) and Geography offers postgraduate programmes from PGD to PhD.',
            'You are welcome to the College.',
        ],
    ],

    // Each department page shows only the sections that are filled in.
    'faculties' => [
        'arts' => ['name' => 'Arts', 'departments' => [
            'english-literary-studies' => [
                'name' => 'English and Literary Studies',
                'degree' => 'B.A.',
                'about' => ['The Department of English and Literary Studies trains students in spoken and written English, English linguistics and literature. Under the new NUC Core Curriculum and Minimum Academic Standards (CCMAS), students can specialise in either English Language or Literature in English.'],
                'vision' => 'To be recognised as a department of quality teaching and learning that produces English graduates with excellent communication skills.',
                'mission' => 'To develop the full potential of staff and students by creating an environment that supports the success of the department.',
                'objectives' => [
                    'Train students to be competent in spoken and written English.',
                    'Teach the registers of English used in different professional fields.',
                    'Teach English linguistics and practical language performance.',
                    'Prepare students for postgraduate study in English Language, for teaching and research.',
                    'Build self-reliance and basic entrepreneurship skills.',
                    'Help students overcome weaknesses in their use of English.',
                    'Develop critical thinking, scholarly rigour and good writing.',
                ],
                'programmes' => [
                    'B.A. (Hons) English Language, four years (minimum of 120 credit units to graduate)',
                    'B.A. (Hons) Literature in English, four years',
                ],
                'admission' => [
                    'English Language, four-year programme: five credit passes at O/Level (SSCE, NECO or GCE), including English Language, Literature in English and Mathematics.',
                    'English Language, three-year programme (Direct Entry): at least two GCE A/Level passes in Arts subjects, one of which must be English, plus O/Level credit passes in English Language, Literature in English and Mathematics.',
                    'Literature in English, four-year programme: five O/Level credit passes, including English Language, Literature in English and Mathematics.',
                    'Literature in English, Direct Entry: three GCE A/Level passes, two of which must be Arts subjects and one in Literature, plus the O/Level requirements above.',
                ],
                'staff' => [
                    ['Oris Tom-Lawyer', 'PhD, English Language Education'],
                    ['Violet Okokor', 'MA, English'],
                    ['Kunle Okesipe', 'MA, English'],
                    ['Clement Mamudu', 'MA, English'],
                ],
            ],
            'theatre-arts' => [
                'name' => 'Theatre Arts and Film Production',
                'degree' => 'B.A.',
                'about' => ['The Department of Theatre Arts and Film Production is one of the two Arts departments of the College, offering a B.A. degree in Theatre Arts. Like every department in the College, its programme is fully accredited by the National Universities Commission (NUC).'],
                'programmes' => ['B.A. Theatre Arts'],
            ],
        ]],
        'social-sciences' => ['name' => 'Social Sciences', 'departments' => [
            'economics-development-studies' => [
                'name' => 'Economics and Development Studies',
                'degree' => 'B.Sc.',
                'hod' => 'Dr. B.O. Oligbi, Senior Lecturer, PhD (UNIBEN)',
                'about' => [
                    'The Department was created in 1999 at the establishment of the University. Its curriculum was prepared by eminent Professors of Economics who served as consultants, together with the pioneer staff, and has been implemented since 1999 in line with the guidelines of the National Universities Commission (NUC).',
                    'The Department aims to produce graduates who can build simplified models to find the core of a problem, reason deductively and inductively, analyse qualitative and quantitative data, communicate results to non-specialists, think critically about the limits of their analysis, and draw policy conclusions while recognising the constraints on implementing them. Its graduates contribute to the Nigerian, African and global economies in economics, finance, management and government.',
                ],
                'objectives' => [
                    'Give students a sound grounding in economics and its application in different socio-cultural settings.',
                    'Teach a broad and balanced range of economic theories and methods.',
                    'Build knowledge of how economies work, and the skills to apply it.',
                    'Equip students with analytical tools for economic policy and societal problems.',
                    'Prepare students for employment in the public or private sector, or for self-employment.',
                    'Prepare students for further study in economics or interdisciplinary fields.',
                    'Develop honest, independent graduates with high ethical standards who can take leadership roles.',
                ],
                'programmes' => [
                    'B.Sc. Economics and Development Studies (four years through UTME, three years through Direct Entry)',
                    'Postgraduate Diploma (PGD) in Economics (minimum of 12 months)',
                    'M.Sc. Economics (minimum of 18 months)',
                    'M.Phil. Economics (one year, a route to the PhD)',
                    'Ph.D. Economics (full time 3 to 4 years, part time 6 years)',
                ],
                'admission' => [
                    'B.Sc., four years (UTME): five credit passes in SSCE, GCE, NECO or equivalent at not more than two sittings, including Mathematics, English and Economics; an acceptable UTME score; and a pass in the University screening test.',
                    'B.Sc., three years (Direct Entry): five O/Level credit passes and at least two A/Level subjects, or an NCE or ND in a relevant field, with credit passes in English, Mathematics and Economics at not more than two sittings.',
                    'PGD: University matriculation requirements, including English and Mathematics, and a Bachelor\'s degree in Economics or another discipline from an NUC-accredited programme, or a third-class or pass degree or HND in a cognate discipline.',
                    'Ph.D.: an NUC-accredited Bachelor\'s degree with at least a Second Class Lower, a Master\'s degree in Economics with a CGPA of at least 4.00 on a 5.0 scale, and a satisfactory statement of the intended area of research.',
                ],
                'staff' => [
                    ['Dr. B.O. Oligbi', 'Senior Lecturer and Head of Department, PhD (UNIBEN). Development economics, public sector economics, quantitative techniques and economic theory.'],
                    ['Prof. D.O. Odejimi', 'Professor, PhD (IUO). Applied statistics and finance.'],
                    ['Prof. M.A. Anyiwe', 'Professor, PhD (Ekpoma). Statistics and macroeconomics. Part time.'],
                    ['Dr. P.L. Ozor', 'Lecturer I, PhD, M.Sc. (IUO). Agricultural economics, development economics and biostatistics.'],
                    ['M.I. Ogbeifun', 'Lecturer I, B.Sc., M.Sc. (Jos). Economic development and comparative economics.'],
                    ['H.A. Isikuemen', 'Lecturer II, PhD in view. Mathematics for economists and macroeconomics.'],
                ],
            ],
            'geography-regional-planning' => [
                'name' => 'Geography and Regional Planning',
                'degree' => 'B.Sc.',
                'about' => [
                    'The Department of Geography and Regional Planning was established in the 2005/2006 academic session, with Dr. M.O. Asikhia in charge. Its first undergraduate students graduated with the B.Sc. degree in July 2009, and the programme received full accreditation from the National Universities Commission (NUC) in 2012.',
                    'Students study physical and human geography, geographic thought and models, GIS, climatology and statistics, laboratory and field techniques, advanced quantitative methods and the regional geography of Africa. The programme includes a local field study around Okada, a seven-day field course outside Edo State, seminars, group field projects and a supervised original essay in the final year. Specialist areas include urban and regional planning, environmental management, climatology, geomorphology, GIS, population and transportation geography, and political geography.',
                ],
                'objectives' => [
                    'Produce high-level personnel in geography and regional planning.',
                    'Contribute research and publications to geographical knowledge and methods.',
                    'Improve the quality of learning.',
                    'Give students empirical and theoretical training to analyse spatial patterns of human activity and natural processes, and their impact on the environment.',
                    'Produce practical, creative graduates dedicated to public service, who can solve scientific, environmental, socio-cultural and economic problems in Nigeria and around the world.',
                ],
                'programmes' => [
                    'B.Sc. Geography and Regional Planning, four years (170 units to graduate)',
                    'B.Sc. Geography and Regional Planning, three years through Direct Entry (140 units to graduate)',
                ],
                'admission' => [
                    'UTME (four-year programme): five O/Level credit passes, including English, Mathematics and Geography, obtained at not more than two sittings.',
                    'Direct Entry (three-year programme): an NCE with at least a merit pass in Geography and one other subject, plus O/Level credit passes including Mathematics; or five GCE credit passes, at least two at Advanced Level including Geography, with O/Level credits in English and Mathematics.',
                ],
            ],
            'international-relations-strategic-studies' => [
                'name' => 'International Relations and Strategic Studies',
                'degree' => 'B.Sc.',
                'hod' => 'Dr. Femi Olufunmilade',
                'about' => [
                    'The Department grew out of the Department of Political Science and Public Administration. Since January 2008 it has been transforming from International Relations into International Relations and Strategic Studies, so that the University can contribute to strategic thinking in Africa for better governance, development and relevance in 21st-century world affairs. Its undergraduate courses have been expanded as part of this change.',
                    'Its past leaders include Mr. N. Akpan (pioneer Lecturer in charge), Mr. Nwanakama, Professor Yesufu, Professor A. Uba, Mr. J. Aghahowa (Acting Head), Professor O.B.C. Nwolise (first substantive Head, from January 2008) and Dr. Joseph Aihie (from 2009). Under Dr. Femi Olufunmilade, Head of Department since August 2011, the Department received full NUC accreditation.',
                ],
                'programmes' => [
                    'B.Sc. International Relations and Strategic Studies',
                    'M.Sc. and Ph.D. Political Science (International Relations option), run jointly with the Department of Political Science and Public Administration',
                ],
            ],
            'mass-communication' => [
                'name' => 'Mass Communication',
                'degree' => 'B.Sc.',
                'about' => [
                    'The Department of Mass Communication was created in 2002 and began full academic activities in the 2002/2003 session with ten students. It has admitted larger intakes every year since.',
                    'The programme prepares graduates for the needs of Nigeria\'s growing economy, following the NUC minimum academic standards. It combines General Studies, compulsory and core departmental courses, and electives in economics, law, sociology, psychology, theatre arts, political science, English and computer science. The Department has eight full-time academic staff and a number of associate lecturers, and two external examiners moderate its examinations.',
                ],
                'vision' => 'In line with the University, to be a centre of academic excellence through teaching, research and the production of knowledge that responds to national and global needs.',
                'mission' => 'To pursue excellence in teaching, research and scholarship by providing world-class facilities and opportunities for education, training and employment to all who can benefit, and to advance human development, prosperity and public welfare through teaching, research and outreach that applies knowledge, promotes discipline and emphasises entrepreneurship. Our core values are excellence, intellectual freedom, freedom of expression, integrity and high moral values.',
                'objectives' => [
                    'Set a high standard of scholarship in mass communication studies.',
                    'Train students to communicate values, information, beliefs and ideas to large and varied audiences through media technology.',
                    'Offer a professionally oriented programme for aspiring journalists, broadcasters, and public relations and advertising practitioners, and train them for leadership in Nigerian and international media.',
                    'Raise and sustain the professional status of journalism in Nigeria.',
                    'Help students master writing, broadcasting, online news, speechwriting, and advertising and public relations copy, and work to deadlines under pressure.',
                    'Train media professionals to report accurately, fairly and objectively as trustees of the public trust and guardians of the public\'s right to know.',
                    'Prepare graduates to set up their own newspapers, magazines, public relations firms, advertising agencies, or radio and television stations.',
                    'Develop moral and spiritual values in interpersonal and human relations.',
                ],
                'programmes' => ['B.Sc. Mass Communication'],
            ],
            'political-science-public-administration' => [
                'name' => 'Political Science and Public Administration',
                'degree' => 'B.Sc.',
                'about' => [
                    'The Department was established in 1999 with undergraduate programmes in Comparative Politics, Public Administration, International Relations and Political Theory. The Department of International Relations and Strategic Studies was later created from it. PGD and Master\'s programmes began in 2008 after an NUC Resource Verification exercise, and the PhD programme began in 2009.',
                    'The first Bachelor\'s graduates passed out in 2004, the first PGD and Master\'s graduates in 2009, and the first PhD (Dr. Kenny Enojo) in 2012. The Department has produced over 1,190 undergraduate graduates, over 120 PGD and Master\'s graduates and 18 PhDs. Its students take part in training and industrial attachments with NIM Lagos, NILS Abuja, the Nigerian Institute of International Affairs, the British Council, ministries, parastatals and the private sector.',
                ],
                'objectives' => [
                    'Work with University management to sustain a high-standard academic environment.',
                    'Provide a high-quality B.Sc. programme in Political Science and Public Administration.',
                    'Run a comprehensive Master\'s programme in Political Science for students heading to further study or terminal degrees.',
                    'Support high-quality research, including multi-university and interdisciplinary projects.',
                    'Attract local and international research funds, grants and collaborations.',
                ],
                'programmes' => [
                    'B.Sc. Political Science and Public Administration',
                    'Postgraduate Diploma (PGD) in Political Science',
                    'M.Sc. Political Science',
                    'Ph.D. Political Science, with options in Comparative Politics, Public Administration and Political Theory',
                ],
                'staff' => [
                    ['Prof. Babatunde Agara', 'Professor, Ph.D. (Benin). Public Administration and Strategic Studies.'],
                    ['Prof. Akande Adeolu', 'Professor, Ph.D. (Ibadan). Comparative Politics.'],
                    ['Dr. Adesoye Mustapha', 'Associate Professor (adjunct), Ph.D. (Benin). Public Administration.'],
                    ['Dr. Adekunle S. Ajisebiyawo', 'Senior Lecturer, Ph.D. (Okada). Comparative Politics and Development Studies.'],
                    ['Dr. Isiaih Osifo', 'Senior Lecturer (adjunct), Ph.D. (Benin). Public Policy and Local Government Studies.'],
                    ['Dr. Collins Okonkwo', 'Lecturer I, Ph.D. (Okada). Public Administration and International Relations.'],
                    ['Morris Edogiawerie', 'Lecturer I, M.Sc. (Okada). Political Theory.'],
                    ['Alexander Dike', 'Assistant Lecturer, M.A. (Okada). Political Theory.'],
                    ['Joseph Afekuro', 'Assistant Lecturer, M.Sc. (Okada). Public Administration.'],
                ],
            ],
            'sociology-anthropology' => [
                'name' => 'Sociology and Anthropology',
                'degree' => 'B.Sc.',
                'about' => ['The Department of Sociology and Anthropology is one of the Social Sciences departments of the College, offering a B.Sc. degree in Sociology and Anthropology. Like every department in the College, its programme is fully accredited by the National Universities Commission (NUC).'],
                'programmes' => ['B.Sc. Sociology and Anthropology'],
            ],
        ]],
    ],

    // Shown on the home page in place of news until the College publishes news items.
    'news' => [
        ['date' => 'Since 1999', 'title' => 'A Pioneer College', 'text' => 'CASS is one of the five pioneer colleges that began full academic operations when Igbinedion University, Okada opened in 1999.'],
        ['date' => 'NUC', 'title' => 'Fully Accredited Programmes', 'text' => 'All departments of the College are fully accredited by the National Universities Commission.'],
        ['date' => 'PGD to PhD', 'title' => 'Postgraduate Study', 'text' => 'Economics, Political Science, International Relations and other departments run postgraduate programmes up to PhD level.'],
    ],

    // Each body item is a paragraph, or ['h' => 'Heading'], or ['list' => [...]].
    'pages' => [
        'about-us' => ['title' => 'About the College', 'body' => [
            'The College of Arts and Social Sciences (CASS) is one of the pioneer colleges established at the inception of Igbinedion University, Okada, and has been in full academic operation since 1999.',
            'The College brings together the Arts and the Social Sciences in eight departments. It has over 52 academic staff, including Professors, Associate Professors and Lecturers, and all of its programmes are fully accredited by the National Universities Commission (NUC).',
            ['h' => 'Our Departments'],
            ['list' => [
                'Economics and Development Studies (B.Sc.)',
                'English and Literary Studies (B.A.)',
                'Geography and Regional Planning (B.Sc.)',
                'International Relations and Strategic Studies (B.Sc.)',
                'Mass Communication (B.Sc.)',
                'Political Science and Public Administration (B.Sc.)',
                'Sociology and Anthropology (B.Sc.)',
                'Theatre Arts and Film Production (B.A.)',
            ]],
            ['h' => 'The Dean'],
            'The College is led by the Dean, Prof. Sylvester Onyeoma.',
        ]],
        'admission' => ['title' => 'Admission', 'body' => [
            'The College admits undergraduate students through UTME (four-year programmes) and Direct Entry (three-year programmes), and postgraduate students into PGD, Master\'s and PhD programmes in departments that offer them.',
            ['h' => 'General Requirements'],
            ['list' => [
                'UTME: five O/Level credit passes (SSCE, NECO, GCE or equivalent) at not more than two sittings, including English Language, Mathematics and subjects relevant to the chosen course; an acceptable UTME score; and a pass in the University screening test.',
                'Direct Entry: A/Level passes, or an NCE or ND in a relevant field, plus the O/Level requirements of the department.',
                'Postgraduate: an NUC-accredited Bachelor\'s degree in a relevant field, with the minimum class of degree set by the department.',
            ]],
            'See each department\'s page for its exact requirements.',
            ['h' => 'How to Apply'],
            'Follow the University\'s step-by-step admission guide at iuokada.edu.ng/admission-instructions, or contact the admissions office for the fees structure and prospectus.',
        ]],
        'academics' => ['title' => 'Academics', 'body' => [
            'The College offers eight NUC-accredited undergraduate programmes across the Arts and the Social Sciences. Use the Academics menu to visit each department\'s page for its history, programmes, admission requirements and staff.',
            ['h' => 'Undergraduate Programmes'],
            ['list' => [
                'B.Sc. Economics and Development Studies',
                'B.A. English (English Language or Literature in English)',
                'B.Sc. Geography and Regional Planning',
                'B.Sc. International Relations and Strategic Studies',
                'B.Sc. Mass Communication',
                'B.Sc. Political Science and Public Administration',
                'B.Sc. Sociology and Anthropology',
                'B.A. Theatre Arts',
            ]],
            ['h' => 'Postgraduate Programmes'],
            'Every department except English and Geography offers postgraduate programmes from PGD to PhD, including PGD, M.Sc., M.Phil. and Ph.D. in Economics, and PGD, M.Sc. and Ph.D. in Political Science, with options in Comparative Politics, Public Administration, Political Theory and International Relations.',
        ]],
        'research' => ['title' => 'Research and Innovation', 'body' => [
            'Staff of the College carry out research across economics, development, geography and planning, politics, international relations, communication, language and the arts, and supervise postgraduate research up to PhD level.',
            ['h' => 'Current Research Teams'],
            ['list' => [
                'Voter apathy in Edo State, led by Prof. Babatunde Agara (Political Science and Public Administration).',
                'Herdsmen and farmer conflict, led by Dr. Adesoye Mustapha (Political Science and Public Administration).',
                'Drug addiction among students, led by Dr. Collins Okonkwo (Political Science and Public Administration).',
            ]],
            'Departments also host symposia, public lectures, seminars and debates, and seek local and international research grants and collaborations.',
        ]],
        'library' => ['title' => 'Library', 'body' => [
            'Students and staff of the College use the Igbinedion University library, which provides printed and electronic resources, study spaces and research support.',
            'Some departments also keep their own libraries. The Department of Political Science and Public Administration, for example, has a departmental library and a postgraduate seminar room in the main College building.',
        ]],
        'contact' => ['title' => 'Contact Us', 'body' => [
            'College of Arts and Social Sciences, Igbinedion University, Okada, Edo State, Nigeria.',
            'Phone: +234 803 769 5165',
            'Email: admissions@iuokada.edu.ng',
            'For general enquiries, visit the University contact page at iuokada.edu.ng/contact-us.',
        ]],
    ],
];
