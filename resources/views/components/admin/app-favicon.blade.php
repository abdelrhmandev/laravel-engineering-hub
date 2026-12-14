@props([
    'sidebar' => false,
])

@php
    $name = app('settings')['site_title_' . app()->getLocale()] ?? '';
    $faviconPath = data_get(app('settings'), 'site_admin_favicon');
    if ($faviconPath && Storage::disk('public')->exists($faviconPath)) {
        $faviconUrl = Storage::url($faviconPath);
    } else {
        $faviconUrl = asset(config('project.app.favicon'));
    }
@endphp




@if ($sidebar)
    <flux:sidebar.brand name="{{ $name }}" {{ $attributes }}>
        <x-slot name="logo"
            class="flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
            @if ($faviconUrl)
                <img src="{{ $faviconUrl }}" alt="{{ $name }}" />
            @else
                <x-admin.app-logo-icon class="size-10 text-zinc-800 dark:text-white" />
            @endif

        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="{{ $name }}" {{ $attributes }}>
        <x-slot name="logo"
            class="flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
            <x-admin.app-logo-icon class="size-5 fill-current text-white dark:text-black" />
        </x-slot>
    </flux:brand>
@endif
