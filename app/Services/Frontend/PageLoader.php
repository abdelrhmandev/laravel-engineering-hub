<?php

namespace App\Services\Frontend;

use App\Models\Page;
use Illuminate\Database\Eloquent\Builder;

class PageLoader
{
    /**
     * Load the homepage.
     */
    public function loadHome(): Page
    {
        return $this->load(
            Page::query()->where('template', 'homepage')
        );
    }

    /**
     * Load a page by its slug.
     */
    public function loadBySlug(string $slug): Page
    {
        return $this->load(
            Page::query()->whereHas('translate', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })
        );
    }

    /**
     * Load a page with all frontend data required for rendering.
     */
    protected function load(Builder $query): Page
    {
        $page = $query
            ->where('is_active', true)
            ->with([
                'translate:page_id,title,sub_title,description,slug,locale',

                'seo',

                'blocks' => function ($query) {
                    $query
                        ->where('blocks.is_active', true)
                        ->where('page_block.is_visible', true)
                        ->with([
                            'fields' => function ($query) {
                                $query
                                    ->whereNull('parent_id')
                                    ->orderBy('order');
                            },

                            'fields.children' => function ($query) {
                                $query->orderBy('order');
                            },
                        ]);
                },
            ])
            ->firstOrFail();

        $this->validateTemplate($page);

        return $page;
    }

    /**
     * Make sure the page has a valid frontend template.
     */
    protected function validateTemplate(Page $page): void
    {
        if (empty($page->template)) {
            abort(404);
        }

        $view = "frontend.pages.{$page->template}";

        if (! view()->exists($view)) {
            abort(404);
        }
    }
}
