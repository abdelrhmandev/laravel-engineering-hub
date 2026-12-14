<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Frontend\PageLoader;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(PageLoader $pageLoader): View
    {
        $page = $pageLoader->loadHome();

        return view('frontend.pages.homepage', [
            'page' => $page,
            'seo' => $page->seo,
        ]);
    }
}
