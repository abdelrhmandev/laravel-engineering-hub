<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Page;
use App\Services\Frontend\PageLoader;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(string $slug, PageLoader $pageLoader, ?string $param = null): View
    {
        $page = $pageLoader->loadBySlug($slug);

        $data = [
            'page' => $page,
        ];

        if ($page->template === 'sidebar') {
            $parentId = $page->parent_id ?: $page->id;

            $sidebarChildPages = Page::with('translate:title,sub_title,slug,description,page_id')
                ->where(function ($query) use ($parentId) {
                    $query->where('id', $parentId)
                        ->orWhere('parent_id', $parentId);
                })
                ->orderBy('created_at', 'asc')
                ->get();

            $data = [
                'sidebarChildPages' => $sidebarChildPages,
            ];
        }
        if ($page->template === 'faqs') {
            $faqPages = Page::query()
                ->where('is_active', true)
                ->whereHas('faqs')
                ->with(['faqs', 'translate:id,title,slug,locale,page_id'])
                ->get();
            $data = [
                'faqPages' => $faqPages,
            ];
        }

        return view("frontend.pages.{$page->template}", [
            'page' => $page,
            'data' => $data ?? null,
        ]);
    }

    public function filterFaqs(Request $request)
    {
        $pageId = $request->get('page_id');

        $faqs = Faq::query()->with('translate')->when($pageId, fn ($query) => $query->where('page_id', $pageId))->get();

        return response()->json([
            'html' => view('partials.frontend.faq-list', [
                'faqs' => $faqs,
            ])->render(),

            'count' => $faqs->count(),

            'title' => $pageId ? Page::with('translate')->findOrFail($pageId)->translate->title : __('All'),
        ]);
    }
}
