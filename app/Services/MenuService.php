<?php

namespace App\Services;

use App\Models\Menu;
use Illuminate\Support\Facades\Cache;

class MenuService
{
    public static function cacheKey(int $menuId): string
    {
        return "frontend_menu_{$menuId}";
    }

    public static function get(int $menuId): ?Menu
    {
        $key = self::cacheKey($menuId);

        /*
        |--------------------------------------------------------------------------
        | Get cached menu
        |--------------------------------------------------------------------------
        */

        $cached = Cache::get($key);

        /*
        |--------------------------------------------------------------------------
        | Return valid cached Menu
        |--------------------------------------------------------------------------
        */

        if ($cached instanceof Menu) {
            return $cached;
        }

        /*
        |--------------------------------------------------------------------------
        | Remove invalid cached value
        |--------------------------------------------------------------------------
        */

        if ($cached !== null) {
            Cache::forget($key);
        }

        /*
        |--------------------------------------------------------------------------
        | Load fresh Menu
        |--------------------------------------------------------------------------
        */

        $menu = Menu::query()
            ->with([
                'items' => function ($query) {
                    $query
                        ->whereNull('parent_id')
                        ->orderBy('order')
                        ->with([
                            'page.translate:page_id,slug,title,locale',

                            'children' => function ($query) {
                                $query
                                    ->orderBy('order')
                                    ->with([
                                        'page.translate:page_id,slug,title,locale',

                                        'children' => function ($query) {
                                            $query
                                                ->orderBy('order')
                                                ->with('page.translate:page_id,slug,title,locale');
                                        },
                                    ]);
                            },
                        ]);
                },
            ])
            ->find($menuId);

        /*
        |--------------------------------------------------------------------------
        | Cache fresh Menu
        |--------------------------------------------------------------------------
        */

        if ($menu) {
            Cache::forever($key, $menu);
        }

        return $menu;
    }

    public static function forget(int $menuId): void
    {
        Cache::forget(self::cacheKey($menuId));
    }

    public static function forgetMany(array $menuIds): void
    {
        foreach ($menuIds as $menuId) {
            self::forget((int) $menuId);
        }
    }
}
