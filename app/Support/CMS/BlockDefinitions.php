<?php

namespace App\Support\CMS;

class BlockDefinitions
{
    public static function get(string $type): array
    {
        return match ($type) {
            'hero' => self::hero(),
            'our-story' => self::ourStory(),
            'pages-carousel' => self::pagesCarousel(),
            'clients' => self::clients(),
            'contact' => self::contact(),
            'faqs' => self::faqs(),
            'talks' => self::talks(),
            'simple' => self::simple(),
            'cta' => self::cta(),
            'repeater' => self::repeater(),
            'repeater-vision-mission' => self::repeatervisionmission(),
            'repeater-statment' => self::repeaterstatment(),
            'repeater-posts' => self::repeaterposts(),
            'child-pages' => self::childpages(),
            'testimonials' => self::testimonials(),
            'clientcategories' => self::clientcategories(),

            default => [],
        };
    }

    // ////////////////////////////////BLOCK 1 ///////////////////////////////////////
    private static function hero(): array
    {
        return [
            [
                'key' => 'title',
                'label' => 'Title',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => true,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'sub_title',
                'label' => 'Subtitle',
                'type' => 'custom-html',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'allowed' => true,
                ],
            ],

            [
                'key' => 'description',
                'label' => 'Description',
                'type' => 'textarea',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'first_link',
                'label' => 'First Link',
                'type' => 'link',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'target' => '_self',
                ],
            ],

            [
                'key' => 'secondary_link',
                'label' => 'Secondary Link',
                'type' => 'link',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'target' => '_self',
                ],
            ],

            [
                'key' => 'statistics',
                'label' => 'Statistics',
                'type' => 'number',
                'translatable' => true,
                'repeatable' => true,
                'required' => false,
                'settings' => [
                    'min' => null,
                    'max' => null,
                    'step' => 1,
                    'prefix' => '',
                    'suffix' => '',
                ],
            ],

            [
                'key' => 'vertical_text',
                'label' => 'Vertical Text',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],
        ];
    }

    // ////////////////////////////////BLOCK 2 ///////////////////////////////////////
    private static function ourStory(): array
    {
        return [
            [
                'key' => 'image',
                'label' => 'Image',
                'type' => 'image',
                'translatable' => false,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'disk' => 'public',
                    'max_size' => 2048,
                ],
            ],

            [
                'key' => 'year',
                'label' => 'Foundation Year Date',
                'type' => 'number',
                'translatable' => false,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'year_text',
                'label' => 'Foundation Year Label',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'intro_title',
                'label' => 'Intro Title',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'intro_heading',
                'label' => 'Intro Heading',
                'type' => 'custom-html',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'allowed' => true,
                ],
            ],

            [
                'key' => 'intro_description',
                'label' => 'Intro Description',
                'type' => 'custom-html',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'allowed' => true,
                ],
            ],

            [
                'key' => 'intro_link',
                'label' => 'Intro Link',
                'type' => 'link',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'url' => '',
                    'target' => '_self',
                ],
            ],

            [
                'key' => 'badge',
                'label' => 'Badge',
                'type' => 'number',
                'translatable' => true,
                'repeatable' => true,
                'required' => false,
                'settings' => [
                    'min' => null,
                    'max' => null,
                    'step' => 1,
                    'prefix' => '',
                    'suffix' => '',
                ],
            ],
        ];
    }

    // ////////////////////////////////BLOCK 3 ///////////////////////////////////////
    private static function pagesCarousel(): array
    {
        return [
            [
                'key' => 'title',
                'label' => 'Title',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'sub_title',
                'label' => 'Sub Title',
                'type' => 'custom-html',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'allowed' => true,
                ],
            ],

            [
                'key' => 'pages_show_in_home_page',
                'label' => 'Pages Show In Home Page',
                'type' => 'relation',
                'translatable' => false,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'relation' => [
                        'limit' => 8,
                        'module' => 'page',
                        'multiple' => false,
                        'order_by' => 'created_at',
                        'value_field' => 'id',
                        'relationship' => 'belongsTo',
                        'display_field' => 'name',
                        'order_direction' => 'desc',
                    ],
                ],
            ],
        ];
    }

    // ////////////////////////////////BLOCK 4 ///////////////////////////////////////
    private static function clients(): array
    {
        return [
            [
                'key' => 'title',
                'label' => 'Title',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'sub_title',
                'label' => 'Sub Title',
                'type' => 'custom-html',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'allowed' => true,
                ],
            ],

            [
                'key' => 'clients',
                'label' => 'Client',
                'type' => 'relation',
                'translatable' => false,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'relation' => [
                        'limit' => 100,
                        'module' => 'client',
                        'multiple' => false,
                        'order_by' => 'created_at',
                        'value_field' => 'id',
                        'relationship' => 'belongsTo',
                        'display_field' => 'name',
                        'order_direction' => 'desc',
                    ],
                ],
            ],
        ];
    }

    // ////////////////////////////////BLOCK 6 ///////////////////////////////////////
    private static function contact(): array
    {
        return [
            [
                'key' => 'office_address_label',
                'label' => 'Office Address Label',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'office_title',
                'label' => 'Office Title',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'office_email',
                'label' => 'Office Email',
                'type' => 'text',
                'translatable' => false,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'office_label_before_email',
                'label' => 'Office Label Before Email',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'head_office_label',
                'label' => 'Head Office Label',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'head_office_address',
                'label' => 'Head Office Address',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],
        ];
    }

    // ////////////////////////////////BLOCK 7 ///////////////////////////////////////
    private static function faqs(): array
    {
        return [
            [
                'key' => 'title',
                'label' => 'Title',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'sub_title',
                'label' => 'Sub Title',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'faqs',
                'label' => 'FAQs',
                'type' => 'relation',
                'translatable' => false,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'relation' => [
                        'limit' => 5,
                        'module' => 'faq',
                        'multiple' => false,
                        'order_by' => 'created_at',
                        'value_field' => 'id',
                        'relationship' => 'belongsTo',
                        'display_field' => 'name',
                        'order_direction' => 'desc',
                    ],
                ],
            ],
        ];
    }
    // ////////////////////////////////BLOCK 8 ///////////////////////////////////////

    private static function talks(): array
    {
        return [
            [
                'key' => 'title',
                'label' => 'Title',
                'type' => 'custom-html',
                'translatable' => true,
                'repeatable' => false,
                'required' => true,
                'settings' => [
                    'allowed' => true,
                ],
            ],

            [
                'key' => 'description',
                'label' => 'Description',
                'type' => 'textarea',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'dubai_office',
                'label' => 'Dubai Office',
                'type' => 'custom-html',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'allowed' => true,
                ],
            ],

            [
                'key' => 'send_an_email_title',
                'label' => 'Send an Email Title',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'send_an_email_description',
                'label' => 'Send an Email Description',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

        ];
    }

    // ////////////////////////////////BLOCK 9 ///////////////////////////////////////
    private static function simple(): array
    {
        return [
            [
                'key' => 'tite',
                'label' => 'Title',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => true,
                'settings' => [
                    'allowed' => true,
                ],
            ],

            [
                'key' => 'description',
                'label' => 'Description',
                'type' => 'textarea',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'image',
                'label' => 'Image',
                'type' => 'image',
                'translatable' => false,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'disk' => 'public',
                    'max_size' => 2048,
                ],
            ],
        ];
    }

    private static function cta(): array
    {
        return [
            [
                'key' => 'content',
                'label' => 'Content',
                'type' => 'custom-html',
                'translatable' => true,
                'repeatable' => false,
                'required' => true,
                'settings' => [
                    'allowed' => true,
                ],
            ],
        ];
    }

    private static function repeater(): array
    {
        return [
            [
                'key' => 'title',
                'label' => 'Title',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => true,
                'required' => true,
                'settings' => [
                    'allowed' => true,
                ],
            ],
            [
                'key' => 'content',
                'label' => 'Content',
                'type' => 'custom-html',
                'translatable' => true,
                'repeatable' => true,
                'required' => true,
                'settings' => [
                    'allowed' => true,
                ],
            ],
        ];
    }

    private static function repeatervisionmission(): array
    {
        return [
            [
                'key' => 'title',
                'label' => 'Title',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => true,
                'required' => true,
                'settings' => [
                    'allowed' => true,
                ],
            ],
            [
                'key' => 'content',
                'label' => 'Content',
                'type' => 'custom-html',
                'translatable' => true,
                'repeatable' => true,
                'required' => true,
                'settings' => [
                    'allowed' => true,
                ],
            ],
        ];
    }

    private static function repeaterstatment(): array
    {
        return [
            [
                'key' => 'title',
                'label' => 'Title',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => true,
                'required' => true,
                'settings' => [
                    'allowed' => true,
                ],
            ],
            [
                'key' => 'content',
                'label' => 'Content',
                'type' => 'custom-html',
                'translatable' => true,
                'repeatable' => true,
                'required' => true,
                'settings' => [
                    'allowed' => true,
                ],
            ],
        ];
    }

    private static function childpages(): array
    {
        return [
            [
                'key' => 'pages',
                'label' => 'Select Parent Page',
                'type' => 'select',
                'translatable' => false,
                'repeatable' => false,
                'required' => true,
                'settings' => [
                    'allowed' => true,
                    'load_parent_page' => true,
                ],
            ],
        ];
    }

    private static function repeaterposts(): array
    {
        return [
            [
                'key' => 'title',
                'label' => 'Title',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => true,
                'required' => true,
                'settings' => [
                    'allowed' => true,
                ],
            ],
            [
                'key' => 'location',
                'label' => 'Location',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => true,
                'required' => true,
                'settings' => [
                    'allowed' => true,
                ],
            ],
            [
                'key' => 'content',
                'label' => 'Content',
                'type' => 'custom-html',
                'translatable' => true,
                'repeatable' => true,
                'required' => true,
                'settings' => [
                    'allowed' => true,
                ],
            ],
            [
                'key' => 'categories',
                'label' => 'Category',
                'type' => 'custom-html',
                'translatable' => true,
                'repeatable' => true,
                'required' => true,
                'settings' => [
                    'allowed' => true,
                ],
            ],
        ];
    }

    private static function testimonials(): array
    {
        return [
            [
                'key' => 'title',
                'label' => 'Title',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'sub_title',
                'label' => 'Sub Title',
                'type' => 'custom-html',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'allowed' => true,
                ],
            ],

            [
                'key' => 'testimonials',
                'label' => 'Testimonials',
                'type' => 'relation',
                'translatable' => false,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'relation' => [
                        'limit' => 100,
                        'module' => 'testimonials',
                        'multiple' => false,
                        'order_by' => 'created_at',
                        'value_field' => 'id',
                        'relationship' => 'belongsTo',
                        'display_field' => 'name',
                        'order_direction' => 'desc',
                    ],
                ],
            ],
        ];
    }

    private static function clientcategories(): array
    {
        return [
            [
                'key' => 'title',
                'label' => 'Title',
                'type' => 'text',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'max_length' => 255,
                    'placeholder' => '',
                ],
            ],

            [
                'key' => 'sub_title',
                'label' => 'Sub Title',
                'type' => 'custom-html',
                'translatable' => true,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'allowed' => true,
                ],
            ],

            [
                'key' => 'clientcategories',
                'label' => 'Client Categories',
                'type' => 'relation',
                'translatable' => false,
                'repeatable' => false,
                'required' => false,
                'settings' => [
                    'relation' => [
                        'limit' => 100,
                        'module' => 'clientcategories',
                        'multiple' => false,
                        'order_by' => 'created_at',
                        'value_field' => 'id',
                        'relationship' => 'belongsTo',
                        'display_field' => 'name',
                        'order_direction' => 'desc',
                    ],
                ],
            ],

        ];
    }
}
