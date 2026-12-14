<?php

namespace App\Services\Frontend;

use App\Models\Page;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapService
{
    public function generate(): Sitemap
    {
        $sitemap = Sitemap::create();

        $this->addStaticPages($sitemap);
        $this->addPages($sitemap);

        return $sitemap;
    }

    protected function addStaticPages(Sitemap $sitemap): void
    {
        $sitemap
            ->add(Url::create(url('/')))
            ->add(Url::create(url('/about-us')));
    }

    protected function addPages(Sitemap $sitemap): void
    {
        Page::query()
            ->where('is_active', true)
            ->with('translations')
            ->get()
            ->each(function (Page $page) use ($sitemap) {
                foreach ($page->translations as $translation) {
                    $sitemap->add(
                        Url::create(
                            url("/pages/{$translation->slug}")
                        )
                    );
                }
            });
    }
}
