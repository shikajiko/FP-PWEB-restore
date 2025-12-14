<?php
$courses = [
    [
        "code" => "EF234301",
        "short" => "PWEB",
        "name" => "Pemrograman Web (B)",
        "day"  => "Senin",
        "time" => "10:00 - 11:50",
        "room" => "IF-305",
        "lecturer" => "Fajar Baskoro, S.Kom., M.T.",
        "participants" => [
            [
                "name" => "Naufal A",
                "role" => "Student"
            ],
            [
                "name" => "Fajar Baskoro",
                "role" => "Lecturer"
            ],
            [
                "name" => "Dhon Dhon Dhon",
                "role" => "Student"
            ]
        ],
        "sections" => [
            [
                "id" => "1",
                "description" => "Pengenalan arsitektur website",
                "materials" => [
                    ["id" => "MAT01", "type" => "pdf", "title" => "Apa itu Web?", "url" => "/materials/apa-itu-web.pdf"]
                ],
                "assignment" => []
            ],

            [
                "id" => "2",
                "description" => "Mempelajari dasar-dasar HTML",
                "materials" => [
                    ["id" => "MAT02", "type" => "video", "title" => "HTML Tags", "url" => "/videos/html-tags.mp4"]
                ],
                "assignment" => [
                    
                        "id" => "ASG01",
                        "title" => "Buat Halaman HTML Sederhana",
                        "description" => "Buat halaman yang berisi heading, paragraf, dan gambar.",
                        "dueDate" => "2025-01-25T23:59:00Z",
                        "status" => "not_submitted",
                        "submittedFile" => null,
                        "grade" => null
                    
                ]
            ],

            [
                "id" => "3",
                "description" => "Struktur Dokumen HTML",
                "materials" => [
                    ["id" => "MAT03", "type" => "pdf", "title" => "Struktur Dasar HTML", "url" => "/materials/struktur-html.pdf"]
                ],
                "assignment" => []
            ],

            [
                "id" => "4",
                "description" => "Form & Input",
                "materials" => [
                    ["id" => "MAT04", "type" => "article", "title" => "Mengenal Form HTML", "url" => "/articles/form-html"]
                ],
                "assignment" => [
                        "id" => "ASG02",
                        "title" => "Buat Form Registrasi",
                        "description" => "Form harus memiliki input text, email, password, dan tombol submit.",
                        "dueDate" => "2025-02-01T23:59:00Z",
                        "status" => "not_submitted",
                        "submittedFile" => null,
                        "grade" => null
                ]
            ],

            [
                "id" => "5",
                "description" => "CSS Dasar",
                "materials" => [
                    ["id" => "MAT05", "type" => "video", "title" => "Dasar CSS", "url" => "/videos/css-basic.mp4"]
                ],
                "assignment" => []
            ],

            [
                "id" => "6",
                "description" => "Selector & Styling",
                "materials" => [
                    ["id" => "MAT06", "type" => "pdf", "title" => "CSS Selector", "url" => "/materials/css-selector.pdf"]
                ],
                "assignment" => 
                    [
                        "id" => "ASG03",
                        "title" => "Membuat Layout Sederhana",
                        "description" => "Gunakan CSS selector dan styling dasar.",
                        "dueDate" => "2025-02-05T23:59:00Z",
                        "status" => "submitted",
                        "submittedFile" => "/uploads/asg03-user1.zip",
                        "grade" => 90
                    ]
                
            ],

            [
                "id" => "7",
                "description" => "CSS Flexbox",
                "materials" => [
                    ["id" => "MAT07", "type" => "video", "title" => "Belajar Flexbox", "url" => "/videos/flexbox.mp4"]
                ],
                "assignment" => []
            ],

            [
                "id" => "8",
                "description" => "CSS Grid",
                "materials" => [
                    ["id" => "MAT08", "type" => "pdf", "title" => "CSS Grid Dasar", "url" => "/materials/grid.pdf"]
                ],
                "assignment" => []
            ],

            [
                "id" => "9",
                "description" => "Responsive Design",
                "materials" => [
                    ["id" => "MAT09", "type" => "article", "title" => "Media Queries", "url" => "/articles/media-queries"]
                ],
                "assignment" => 
                    [
                        "id" => "ASG04",
                        "title" => "Halaman Responsive",
                        "description" => "Buat halaman yang dapat beradaptasi di mobile & desktop.",
                        "dueDate" => "2025-02-10T23:59:00Z",
                        "status" => "not_submitted",
                        "submittedFile" => null,
                        "grade" => null
                    ]
                
            ],

            [
                "id" => "10",
                "description" => "Intro JavaScript",
                "materials" => [
                    ["id" => "MAT10", "type" => "video", "title" => "JavaScript Basics", "url" => "/videos/js-basic.mp4"]
                ],
                "assignment" => []
            ],

            [
                "id" => "11",
                "title" => "DOM Manipulation",
                "description" => "",
                "materials" => [
                    ["id" => "MAT11", "type" => "pdf", "title" => "DOM Intro", "url" => "/materials/dom.pdf"]
                ],
                "assignment" => []
            ],

            [
                "id" => "12",
                "description" => "Events JS",
                "materials" => [
                    ["id" => "MAT12", "type" => "article", "title" => "DOM Events", "url" => "/articles/dom-events"]
                ],
                "assignment" => 
                    [
                        "id" => "ASG05",
                        "title" => "Event Handling",
                        "description" => "Buat halaman yang merespon event klik, input, dan hover.",
                        "dueDate" => "2025-02-15T23:59:00Z",
                        "status" => "not_submitted",
                        "submittedFile" => null,
                        "grade" => null
                    ]
                
            ],

            [
                "id" => "13",
                "description" => "Fetch API",
                "materials" => [
                    ["id" => "MAT13", "type" => "video", "title" => "Fetch API Tutorial", "url" => "/videos/fetch.mp4"]
                ],
                "assignment" => []
            ],

            [
                "id" => "14",
                "description" => "JSON Parsing",
                "materials" => [
                    ["id" => "MAT14", "type" => "pdf", "title" => "JSON Basics", "url" => "/materials/json.pdf"]
                ],
                "assignment" => []
            ],

            [
                "id" => "15",
                "description" => "LocalStorage & SessionStorage",
                "materials" => [
                    ["id" => "MAT15", "type" => "article", "title" => "Web Storage API", "url" => "/articles/web-storage"]
                ],
                "assignment" => [
                    
                        "id" => "ASG06",
                        "title" => "Aplikasi Catatan Sederhana",
                        "description" => "Gunakan LocalStorage untuk menyimpan data.",
                        "dueDate" => "2025-02-20T23:59:00Z",
                        "status" => "submitted",
                        "submittedFile" => "/uploads/asg06-user1.zip",
                        "grade" => 88
                    
                ]
            ],

            [
                "id" => "16",
                "description" => "Mini Project",
                "materials" => [
                    ["id" => "MAT16", "type" => "pdf", "title" => "Panduan Mini Project", "url" => "/materials/mini-project.pdf"]
                ],
                "assignment" => [
                    
                        "id" => "ASG07",
                        "title" => "Final Mini Project",
                        "description" => "Bangun website kecil dengan HTML, CSS, dan JS.",
                        "dueDate" => "2025-03-01T23:59:00Z",
                        "status" => "not_submitted",
                        "submittedFile" => null,
                        "grade" => null
                    
                ]
            ]
        ]

    ],
    [
        "code" => "EF221102",
        "short" => "StrukDat",
        "name" => "Struktur Data (A)",
        "day"  => "Selasa",
        "time" => "09:00 - 10:40",
        "room" => "IF-210",
        "lecturer" => "Dwi Sunaryono, S.Kom., M.Kom.",
        "sections" => []
    ],
    [
        "code" => "EF210203",
        "short" => "SBD",
        "name" => "Sistem Basis Data (C)",
        "day"  => "Rabu",
        "time" => "13:00 - 15:40",
        "room" => "IF-401",
        "lecturer" => "Adhatus Solichah Ahmadiyah, S.Kom., M.Sc.",
        "sections" => []
    ],
    [
        "code" => "EF300110",
        "short" => "SisOp",
        "name" => "Sistem Operasi (B)",
        "day"  => "Kamis",
        "time" => "08:00 - 09:50",
        "room" => "IF-205",
        "lecturer" => "Ary Mazharuddin Shiddiqi, S.Kom., M.Comp.Sc., Ph.D.",
        "sections" => []
    ],
    [
        "code" => "EF340501",
        "short" => "JarKom",
        "name" => "Jaringan Komputer (A)",
        "day"  => "Jumat",
        "time" => "10:00 - 12:30",
        "room" => "IF-501",
        "lecturer" => "Hudan Studiawan, S.Kom., M.Kom., Ph.D.",
        "sections" => []
    ],
    
];

$current_week = 15;
$next_course = $courses[0];
?>
