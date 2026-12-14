<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqPage = Page::query()
            ->where('template', 'faqs')
            ->firstOrFail();

        $faqs = [
            [
                'category' => 'Services & Solutions',
                'translations' => [
                    'en' => [
                        'question' => 'What HR services does your team provide?',
                        'answer' => 'We support organizations with HR outsourcing, salary administration, recruitment, and personnel consulting. The exact services can be tailored to your needs.',
                    ],
                    'ar' => [
                        'question' => 'ما خدمات الموارد البشرية التي يقدمها فريقكم؟',
                        'answer' => 'ندعم المؤسسات في تعهيد خدمات الموارد البشرية وإدارة الرواتب والتوظيف واستشارات شؤون الموظفين. ويمكن تخصيص الخدمات بما يناسب احتياجاتكم.',
                    ],
                ],
            ],
            [
                'category' => 'Services & Solutions',
                'translations' => [
                    'en' => [
                        'question' => 'Can your services be tailored to our organization?',
                        'answer' => 'Yes. We learn about your organization, workforce, and objectives before recommending a service scope that fits your requirements.',
                    ],
                    'ar' => [
                        'question' => 'هل يمكن تخصيص خدماتكم لتناسب مؤسستنا؟',
                        'answer' => 'نعم. نتعرف على مؤسستكم والقوى العاملة وأهدافكم قبل اقتراح نطاق خدمات يلائم متطلباتكم.',
                    ],
                ],
            ],
            [
                'category' => 'Working With Us',
                'translations' => [
                    'en' => [
                        'question' => 'How do we get started working with your team?',
                        'answer' => 'Contact us to arrange an initial discussion. We will learn about your needs, explain the available options, and outline suitable next steps.',
                    ],
                    'ar' => [
                        'question' => 'كيف نبدأ العمل مع فريقكم؟',
                        'answer' => 'تواصلوا معنا لترتيب مناقشة أولية. سنتعرف على احتياجاتكم ونوضح الخيارات المتاحة ونقترح الخطوات المناسبة.',
                    ],
                ],
            ],
            [
                'category' => 'Working With Us',
                'translations' => [
                    'en' => [
                        'question' => 'What should we prepare before an initial consultation?',
                        'answer' => 'A brief overview of your organization, current HR processes, priorities, and any challenges you would like to address will help us make the discussion productive.',
                    ],
                    'ar' => [
                        'question' => 'ما المعلومات التي ينبغي تجهيزها قبل الاستشارة الأولية؟',
                        'answer' => 'يساعدنا تقديم نبذة عن مؤسستكم وإجراءات الموارد البشرية الحالية وأولوياتكم والتحديات التي ترغبون في معالجتها على جعل المناقشة أكثر فاعلية.',
                    ],
                ],
            ],
            [
                'category' => 'Support & Contact',
                'translations' => [
                    'en' => [
                        'question' => 'How can we get support for an ongoing service?',
                        'answer' => 'Reach out to your service contact or use the contact page to send our team a message. Include your organization name and a short description of the help you need.',
                    ],
                    'ar' => [
                        'question' => 'كيف يمكننا الحصول على دعم بشأن خدمة قائمة؟',
                        'answer' => 'تواصلوا مع مسؤول الخدمة أو أرسلوا رسالة إلى فريقنا عبر صفحة التواصل. يرجى ذكر اسم المؤسسة ووصف موجز للمساعدة المطلوبة.',
                    ],
                ],
            ],
            [
                'category' => 'Support & Contact',
                'translations' => [
                    'en' => [
                        'question' => 'How can we contact your team?',
                        'answer' => 'Use the contact page to share your enquiry and preferred contact details. Our team will follow up to discuss how we can help.',
                    ],
                    'ar' => [
                        'question' => 'كيف يمكننا التواصل مع فريقكم؟',
                        'answer' => 'استخدموا صفحة التواصل لإرسال استفساركم وبيانات التواصل المناسبة لكم، وسيتابع فريقنا معكم لمناقشة كيفية المساعدة.',
                    ],
                ],
            ],
        ];

        foreach ($faqs as $faqData) {
            $category = FaqCategory::query()
                ->whereHas('translations', function (Builder $query) use ($faqData): void {
                    $query->where('locale', 'en')
                        ->where('title', $faqData['category']);
                })
                ->firstOrFail();

            $englishQuestion = $faqData['translations']['en']['question'];

            $faq = Faq::query()
                ->where('faq_category_id', $category->id)
                ->whereHas('translations', function (Builder $query) use ($englishQuestion): void {
                    $query->where('locale', 'en')
                        ->where('question', $englishQuestion);
                })
                ->firstOrNew();

            $faq->fill([
                'page_id' => $faqPage->id,
                'faq_category_id' => $category->id,
            ]);
            $faq->save();

            foreach ($faqData['translations'] as $locale => $translationData) {
                $faq->translations()->updateOrCreate(
                    ['locale' => $locale],
                    $translationData,
                );
            }
        }
    }
}
