<?php
// საიტის ძირითადი მონაცემები
$site_data = [
    'site_name' => 'Mico',
    'phone' => '+01 123455678990',
    'email' => 'demo@gmail.com',
    'location' => 'Location',
    'copyright_year' => date('Y'),
    'copyright_text' => 'Free Html Templates'
];

// ნავიგაციის მენიუ
$navigation = [
    ['title' => 'Home', 'url' => 'index.php', 'active' => false],
    ['title' => 'About', 'url' => 'about.php', 'active' => false],
    ['title' => 'Treatment', 'url' => 'treatment.php', 'active' => false],
    ['title' => 'Doctors', 'url' => 'doctor.php', 'active' => false],
    ['title' => 'Testimonial', 'url' => 'testimonial.php', 'active' => false],
    ['title' => 'Contact Us', 'url' => 'contact.php', 'active' => false]
];

// სლაიდერის მონაცემები
$slider_data = [
    'title' => 'Mico',
    'subtitle' => 'Hospital',
    'description' => 'when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to',
    'button_text' => 'Contact Us',
    'button_link' => 'contact.php',
    'image' => 'images/slider-img.jpg',
    'slides_count' => 3
];

// დაჯავშნის ფორმა
$booking_form = [
    'title' => 'BOOK <span>APPOINTMENT</span>',
    'doctors' => [
        'Normal distribution',
        'Dr. Smith',
        'Dr. Johnson'
    ],
    'departments' => [
        'Cardiology',
        'Neurology',
        'Pediatrics'
    ]
];

// About სექციის კონტენტი
$about_content = [
    'title' => 'About <span>Hospital</span>',
    'image' => 'images/about-img.jpg',
    'description' => 'has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here\', making it look like readable English. Many desktop publishing packages and web page editors has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here\', making it look like readable English. Many desktop publishing packages and web page editors',
    'read_more_link' => '#'
];

// მკურნალობის სერვისები
$treatments = [
    [
        'icon' => 'images/t1.png',
        'title' => 'Nephrologist Care',
        'description' => "alteration in some form, by injected humour, or randomised words which don\'t look even slightly e sure there isn't anything",
        'link' => '#'
    ],
    [
        'icon' => 'images/t2.png',
        'title' => 'Eye Care',
        'description' => "alteration in some form, by injected humour, or randomised words which don\'t look even slightly e sure there isn't anything",
        'link' => '#'
    ],
    [
        'icon' => 'images/t3.png',
        'title' => 'Pediatrician Clinic',
        'description' => "alteration in some form, by injected humour, or randomised words which don\'t look even slightly e sure there isn't anything",
        'link' => '#'
    ],
    [
        'icon' => 'images/t4.png',
        'title' => 'Parental Care',
        'description' => "alteration in some form, by injected humour, or randomised words which don\'t look even slightly e sure there isn't anything",
        'link' => '#'
    ]
];

// ექიმების გუნდი
$doctors = [
    [
        'name' => 'Hennry',
        'degree' => 'MBBS',
        'image' => 'images/team1.jpg'
    ],
    [
        'name' => 'Jenni',
        'degree' => 'MBBS',
        'image' => 'images/team2.jpg'
    ],
    [
        'name' => 'Morco',
        'degree' => 'MBBS',
        'image' => 'images/team3.jpg'
    ]
];

// მიმოხილვები (Testimonials)
$testimonials = [
    [
        'name' => 'Morijorch',
        'subtitle' => 'Default model text',
        'text' => 'editors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy. Variouseditors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy. Variouseditors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy. Various'
    ],
    [
        'name' => 'Rochak',
        'subtitle' => 'Default model text',
        'text' => 'Variouseditors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy. Variouseditors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy. editors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy.'
    ],
    [
        'name' => 'Brad Johns',
        'subtitle' => 'Default model text',
        'text' => 'Variouseditors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy, editors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy. Variouseditors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy. Various'
    ]
];

// სოციალური ქსელები
$social_links = [
    'facebook' => '#',
    'twitter' => '#',
    'linkedin' => '#',
    'instagram' => '#'
];

// ბოლო პოსტები
$latest_posts = [
    ['image' => 'images/post1.jpg', 'title' => 'Normal distribution'],
    ['image' => 'images/post2.jpg', 'title' => 'Normal distribution']
];

// სიახლეები
$news = [
    ['image' => 'images/post3.jpg', 'title' => 'Normal distribution'],
    ['image' => 'images/post4.png', 'title' => 'Normal distribution']
];