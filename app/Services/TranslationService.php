<?php

namespace App\Services;

use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class TranslationService
{
    public array $translations = [];

    public function saveTrans($model, array $translations): void
    {
        foreach ($translations as $locale => $data) {
            $model->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'title' => $data['title'] ?? null,
                    'sub_title' => $data['sub_title'] ?? null,
                    'slug' => $data['slug'] ?? null,
                    'brief' => $data['brief'] ?? null,
                    'company' => $data['company'] ?? null,
                    'position' => $data['position'] ?? null,
                    'description' => $data['description'] ?? null,
                    'responsibilities' => $data['responsibilities'] ?? null,
                    'requirements' => $data['requirements'] ?? null,
                    'question' => $data['question'] ?? null,
                    'answer' => $data['answer'] ?? null,
                    'tooltip' => $data['tooltip'] ?? null,
                    'cover' => $data['cover'] ?? null,
                    'attend' => $data['attend'] ?? null,
                    'content' => $data['content'] ?? null,
                ],
            );
        }
        $model->touch();
    }

    public function mountTrans($model, array $fields = ['title', 'slug', 'description', 'responsibilities', 'requirements', 'brief', 'company', 'position', 'question', 'answer', 'tooltip', 'sub_title', 'cover', 'attend', 'content']): array
    {
        $locales = array_keys(LaravelLocalization::getSupportedLocales());

        $translations = [];

        foreach ($locales as $localeCode) {
            $trans = $model?->translations->firstWhere('locale', $localeCode);

            $translations[$localeCode] = collect($fields)->mapWithKeys(fn ($field) => [$field => $trans?->{$field}])->toArray();
        }

        return $translations;
    }
}
