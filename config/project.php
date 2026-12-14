<?php

return [

    'app' => [

        // // env('APP_NAME', 'New Project')
        'title' => env('APP_NAME', 'New Project'),
        'key_words' => 'word1, word2, word3',
        // env('APP_NAME', 'New Project') . description
        'description' => env('APP_NAME', 'New Project').' description',
        'logo' => 'assets/images/logo.svg',
        'logo_email' => 'assets/images/logo-email.png',
        'favicon' => 'assets/images/favicon.png',

        'page_templates' => [
            'page' => 'Default Page Template',
            'homepage' => 'HomePage Template',
            'contact-us' => 'Contact Us Template',
            'sidebar' => 'Sidebar Template',
            'faqs' => 'FAQs Template Page',
            'fullwidth' => 'Full Width Template',
        ],
        'blocks_types' => [
            'hero' => [
                'label' => 'Hero',
            ],

            'our-story' => [
                'label' => 'Our Story',
            ],

            'pages-carousel' => [
                'label' => 'Pages Carousel',
            ],

            'clients' => [
                'label' => 'Clients',
            ],

            'contact' => [
                'label' => 'Contact',
            ],

            'faqs' => [
                'label' => 'Faqs',
            ],

            'talks' => [
                'label' => 'Talks',
            ],

            'simple' => [
                'label' => 'Simple [title,description,image]',
            ],
            'cta' => [
                'label' => 'CTA [HTML Content]',
            ],
            'repeater' => [
                'label' => 'Repeater [Title , Content]',
            ],
            'repeater-vision-mission' => [
                'label' => 'Repeater Vision & Mission [Title , Content]',
            ],
            'repeater-statment' => [
                'label' => 'Repeater Statment [Title , Content]',
            ],
            'child-pages' => [
                'label' => 'Child Pages',
            ],
            'repeater-posts' => [
                'label' => 'Posts',
            ],
            'testimonials' => [
                'label' => 'Testimonials',
            ],
            'clientcategories' => [
                'label' => 'Client Categories',
            ],
        ],
    ],

    'locale_flags' => [
        'en' => 'https://flagcdn.com/24x18/gb.png',
        'ar' => 'https://flagcdn.com/24x18/eg.png',
    ],

    'admin' => [
        'name_length_limit' => 10,
        'prefixRoute' => env('ADMIN_PREFIX', 'admin'),
        'roles' => [
            [
                'name' => 'Editor',
                'arabic' => 'محرر',
            ],
            [
                'name' => 'Writer',
                'arabic' => 'كاتب',
            ],
        ],
        'menu_locations' => [
            'header' => 'Header Menu',
            'footer-col-1' => 'Footer Column 1',
            'footer-col-2' => 'Footer Column 2',
            'footer-col-3' => 'Footer Column 3',
            // 'sidebar' => 'Sidebar Navigation',
        ],
        // 'permissions_moudles' => ['pages', 'roles', 'permissions', 'settings', 'menus', 'logs', 'users'],
    ],
];
