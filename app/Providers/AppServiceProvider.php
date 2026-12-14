<?php

namespace App\Providers;

use App\Models\ActivityLogSetting;
use App\Models\Menu;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Schema::defaultStringLength(255);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::anonymousComponentPath(resource_path('views/layouts'), 'layouts');

        Blade::anonymousComponentPath(resource_path('views/admin'), 'admin');

        Blade::anonymousComponentNamespace('admin', 'admin');

        $this->configureDefaults();
        $this->registerGates();
        $this->forceHttpsInProduction();
        ActivityLogSetting::registerLoggingListeners();

        View::composer('partials.frontend.*', function ($view) {
            $settings = app('settings');

            $locale = app()->getLocale();

            $appTitle = $settings['site_title_'.$locale] ?? '';

            $logoPath = $settings['site_logo'] ?? null;
            $faviconPath = $settings['site_favicon'] ?? null;

            if ($logoPath && Storage::disk('public')->exists($logoPath)) {
                $logoUrl = Storage::disk('public')->url($logoPath);
            } else {
                $logoUrl = asset(config('project.app.logo'));
            }

            if ($faviconPath && Storage::disk('public')->exists($faviconPath)) {
                $faviconUrl = Storage::disk('public')->url($faviconPath);
            } else {
                $faviconUrl = asset(config('project.app.favicon'));
            }

            $view->with([
                'appTitle' => $appTitle,
                'logoUrl' => $logoUrl,
                'faviconUrl' => $faviconUrl,
            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | Header Menu
        |--------------------------------------------------------------------------
        */
        View::composer('partials.frontend.header', function ($view) {
            $headerMenu = Cache::rememberForever('frontend_header_menu', function () {
                $menu = Menu::query()
                    ->with([
                        'items' => function ($query) {
                            $query
                                ->whereNull('parent_id')
                                ->orderBy('order')
                                ->with([
                                    'page.translate',
                                    'children' => function ($query) {
                                        $query->orderBy('order')->with([
                                            'page.translate',
                                            'children' => function ($query) {
                                                $query->orderBy('order')->with('page.translate');
                                            },
                                        ]);
                                    },
                                ]);
                        },
                    ])
                    ->where('location', 'header')
                    ->first();

                return $menu?->toArray();
            });

            $view->with([
                'headerMenu' => $headerMenu,
            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | Footer Menus
        |--------------------------------------------------------------------------
        */
        View::composer('partials.frontend.footer', function ($view) {
            $footerMenus = Cache::rememberForever('frontend_footer_menus', function () {
                return Menu::query()
                    ->with([
                        'items' => function ($query) {
                            $query
                                ->whereNull('parent_id')
                                ->orderBy('order')
                                ->with([
                                    'page.translate',
                                    'children' => function ($query) {
                                        $query->orderBy('order')->with([
                                            'page.translate',
                                            'children' => function ($query) {
                                                $query->orderBy('order')->with('page.translate');
                                            },
                                        ]);
                                    },
                                ]);
                        },
                    ])
                    ->whereIn('location', ['footer-col-1', 'footer-col-2', 'footer-col-3'])
                    ->get()
                    ->keyBy('location')
                    ->map(fn ($menu) => $menu->toArray())
                    ->toArray();
            });

            $view->with([
                'footerCol1' => $footerMenus['footer-col-1'] ?? null,
                'footerCol2' => $footerMenus['footer-col-2'] ?? null,
                'footerCol3' => $footerMenus['footer-col-3'] ?? null,
            ]);
        });
    }

    /**
     * Register authorization gates.
     */
    private function registerGates(): void
    {
        Gate::before(function ($user, $ability) {
            return $user->hasRole('super-admin') ? true : null;
        });
    }

    /**
     * Force HTTPS in production.
     */
    private function forceHttpsInProduction(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(app()->isProduction());

        Password::defaults(fn (): ?Password => app()->isProduction() ? Password::min(12)->mixedCase()->letters()->numbers()->symbols()->uncompromised() : null);
    }
}
