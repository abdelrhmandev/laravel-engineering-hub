<?php

return [
    [
        'title' => 'Dashboard',
        'icon' => 'home',
        'url' => 'admin.dashboard',
    ],

    [
        'title' => 'Users',
        'icon' => 'user',
        'url' => 'admin.users.index',
        'can' => 'users.index',
    ],

    [
        'title' => 'Roles',
        'icon' => 'lock-closed',
        'url' => 'admin.roles.index',
        'can' => 'roles.index',
    ],
    [
        'title' => 'Permissions',
        'icon' => 'shield-check',
        'url' => 'admin.permissions.index',
        'can' => 'permissions.index',
    ],

    [
        'title' => 'Pages',
        'icon' => 'document-text',
        'url' => 'admin.pages.index',
        'can' => 'pages.index',
    ],

    [
        'title' => 'Blocks',
        'icon' => 'cube',
        'url' => 'admin.blocks.list',
        'can' => 'blocks.index',
    ],

    [
        'title' => 'Videos',
        'icon' => 'film',
        'url' => 'admin.videos.index',
        'can' => 'videos.index',
    ],

    // clients
    [
        'title' => 'Clients',
        'icon' => 'users',
        'children' => [
            [
                'title' => 'All Clients',
                'icon' => 'list-bullet',
                'url' => 'admin.clients.index',
                'can' => 'clients.index',
            ],
            [
                'title' => 'Categories',
                'icon' => 'folder',
                'url' => 'admin.clientcategories.index',
                'can' => 'client_categories.index',
            ],
        ],
    ],
    [
        'title' => 'Testimonials',
        'icon' => 'chat-bubble-left-right',
        'url' => 'admin.testimonials.index',
        'can' => 'testimonials.index',
    ],

    [
        'title' => 'FAQs',
        'icon' => 'question-mark-circle',
        'children' => [
            [
                'title' => 'All FAQs',
                'icon' => 'list-bullet',
                'url' => 'admin.faqs.index',
                'can' => 'faqs.index',
            ],
            [
                'title' => 'Categories',
                'icon' => 'folder',
                'url' => 'admin.faqcategories.index',
                'can' => 'faq_categories.index',
            ],
        ],
    ],

    [
        'title' => 'Cities',
        'icon' => 'building-library',
        'url' => 'admin.cities.index',
        'can' => 'cities.index',
    ],

    [
        'title' => 'Menus',
        'icon' => 'list-bullet',
        'url' => 'admin.menus.index',
        'can' => 'menus.index',
    ],

    [
        'title' => 'Newsletters',
        'icon' => 'envelope',
        'url' => 'admin.newsletters.index',
        'can' => 'newsletters.index',
    ],
    [
        'title' => 'Contacts',
        'icon' => 'identification',
        'url' => 'admin.contacts.index',
        'can' => 'contacts.index',
    ],

    [
        'title' => 'Activity',
        'icon' => 'clipboard-document-list',
        'children' => [
            [
                'title' => 'Log',
                'icon' => 'clock',
                'url' => 'admin.activitylogs.index',
                'can' => 'activity_logs.index',
            ],
            [
                'title' => 'Settings',
                'icon' => 'cog-8-tooth',
                'url' => 'admin.activity-log-settings.index',
                'can' => 'activity_log_settings.index',
            ],
        ],
    ],

    [
        'title' => 'Settings',
        'icon' => 'cog-8-tooth',
        'url' => 'admin.settings.index',
        'can' => 'settings.edit',
    ],
];
