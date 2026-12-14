<?php

namespace Database\Seeders;

use App\Traits\Functions;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PageDatabaseSeeder extends Seeder
{
    use Functions;

    public function run(): void
    {
        DB::table('page_translations')->delete();
        DB::table('pages')->delete();

        $pages = [

            /*
            |--------------------------------------------------------------------------
            | Home
            |--------------------------------------------------------------------------
            */

            [
                'template' => 'homepage',
                'translations' => [
                    'en' => [
                        'title' => 'Home',
                        'description' => 'Home',
                    ],
                    'ar' => [
                        'title' => 'الرئيسية',
                        'description' => 'الرئيسية',
                    ],
                ],
            ],

            /*
            |--------------------------------------------------------------------------
            | About Us
            |--------------------------------------------------------------------------
            */

            [
                'template' => 'about-us',
                'translations' => [
                    'en' => [
                        'title' => 'About Us',
                        'description' => 'About Us',
                    ],
                    'ar' => [
                        'title' => 'من نحن',
                        'description' => 'من نحن',
                    ],
                ],
            ],

            /*
            |--------------------------------------------------------------------------
            | Solutions
            |--------------------------------------------------------------------------
            */

            /*
            |--------------------------------------------------------------------------
            | HR Outsourcing
            |--------------------------------------------------------------------------
            */

            [
                'template' => 'page',
                'translations' => [
                    'en' => [
                        'title' => 'HR Outsourcing',
                        'description' => 'HR Outsourcing',
                    ],
                    'ar' => [
                        'title' => 'التعهيد الخارجي للموارد البشرية',
                        'description' => 'التعهيد الخارجي للموارد البشرية',
                    ],
                ],
            ],

            /*
            |--------------------------------------------------------------------------
            | Salary Administration
            |--------------------------------------------------------------------------
            */

            [
                'template' => 'page',
                'translations' => [
                    'en' => [
                        'title' => 'Salary Administration',
                        'description' => 'Salary Administration',
                    ],
                    'ar' => [
                        'title' => 'إدارة الرواتب',
                        'description' => 'إدارة الرواتب',
                    ],
                ],
            ],

            /*
            |--------------------------------------------------------------------------
            | Consultation & Management
            |--------------------------------------------------------------------------
            */

            [
                'template' => 'page',
                'translations' => [
                    'en' => [
                        'title' => 'Consultation & Management',
                        'description' => 'Consultation & Management',
                    ],
                    'ar' => [
                        'title' => 'الاستشارات والإدارة',
                        'description' => 'الاستشارات والإدارة',
                    ],
                ],
            ],

            /*
            |--------------------------------------------------------------------------
            | Personnel Consultation
            |--------------------------------------------------------------------------
            */

            [
                'template' => 'page',
                'translations' => [
                    'en' => [
                        'title' => 'Personnel Consultation',
                        'description' => 'Personnel Consultation',
                    ],
                    'ar' => [
                        'title' => 'استشارات شؤون الموظفين',
                        'description' => 'استشارات شؤون الموظفين',
                    ],
                ],
            ],

            /*
            |--------------------------------------------------------------------------
            | Recruitment & Selection
            |--------------------------------------------------------------------------
            */

            [
                'template' => 'page',
                'translations' => [
                    'en' => [
                        'title' => 'Recruitment & Selection',
                        'description' => 'Recruitment & Selection',
                    ],
                    'ar' => [
                        'title' => 'التوظيف والاختيار',
                        'description' => 'التوظيف والاختيار',
                    ],
                ],
            ],

            /*
            |--------------------------------------------------------------------------
            | Assessment Centers
            |--------------------------------------------------------------------------
            */

            [
                'template' => 'page',
                'translations' => [
                    'en' => [
                        'title' => 'Assessment Centers',
                        'description' => 'Assessment Centers',
                    ],
                    'ar' => [
                        'title' => 'مراكز التقييم',
                        'description' => 'مراكز التقييم',
                    ],
                ],
            ],

            /*
            |--------------------------------------------------------------------------
            | Career Coaching Academy
            |--------------------------------------------------------------------------
            */

            [
                'template' => 'page',
                'translations' => [
                    'en' => [
                        'title' => 'Career Coaching Academy',
                        'description' => 'Career Coaching Academy',
                    ],
                    'ar' => [
                        'title' => 'أكاديمية التدريب والتوجيه المهني',
                        'description' => 'أكاديمية التدريب والتوجيه المهني',
                    ],
                ],
            ],

            /*
            |--------------------------------------------------------------------------
            | FAQ
            |--------------------------------------------------------------------------
            */

            [
                'template' => 'faqs',
                'translations' => [
                    'en' => [
                        'title' => 'FAQ',
                        'description' => 'Frequently Asked Questions',
                    ],
                    'ar' => [
                        'title' => 'الأسئلة الشائعة',
                        'description' => 'الأسئلة الشائعة',
                    ],
                ],
            ],

            /*
            |--------------------------------------------------------------------------
            | Contact
            |--------------------------------------------------------------------------
            */

            [
                'template' => 'contact-us',
                'translations' => [
                    'en' => [
                        'title' => 'Contact',
                        'description' => 'Contact',
                    ],
                    'ar' => [
                        'title' => 'اتصل بنا',
                        'description' => 'اتصل بنا',
                    ],
                ],
            ],

            [
                'template' => 'privacy',
                'translations' => [
                    'en' => [
                        'title' => 'Privacy',
                        'description' => 'Privacy',
                    ],
                    'ar' => [
                        'title' => 'خصوصية',
                        'description' => 'خصوصية',
                    ],
                ],
            ],

            [
                'template' => 'terms',
                'translations' => [
                    'en' => [
                        'title' => 'Terms',
                        'description' => 'Terms',
                    ],
                    'ar' => [
                        'title' => 'شروط',
                        'description' => 'شروط',
                    ],
                ],
            ],

        ];

        foreach ($pages as $pageData) {

            $pageId = DB::table('pages')->insertGetId([
                'image' => null,
                'template' => $pageData['template'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $translations = [];

            foreach ($pageData['translations'] as $locale => $data) {

                $translations[] = [
                    'title' => $data['title'],
                    'slug' => $this->make_slug($data['title']),
                    'description' => $data['description'],
                    'locale' => $locale,
                    'page_id' => $pageId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            DB::table('page_translations')->insert($translations);
        }
    }
}
