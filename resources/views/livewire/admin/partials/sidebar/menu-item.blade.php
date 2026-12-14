@php
    $originalChildren = $item['children'] ?? [];
    $itemHasChildren = count($originalChildren) > 0;
    $children = collect($originalChildren)
        ->filter(fn($child) => !isset($child['can']) || auth('admin')->user()?->can($child['can']))
        ->values()
        ->all();
    $hasChildren = count($children) > 0;
    $hasPermission = !isset($item['can']) || auth('admin')->user()?->can($item['can']);
    $shouldRender = $itemHasChildren ? $hasChildren : $hasPermission;
    $url = isset($item['url']) ? route($item['url']) : '#';

    $routePrefix = isset($item['url']) ? preg_replace('/\.index$/', '', $item['url']) : null;

    $isActive = $routePrefix ? request()->routeIs($routePrefix . '.*') : false;

    $isParentActive = false;
    if ($hasChildren) {
        foreach ($children as $child) {
            $childRoutePrefix = preg_replace('/\.index$/', '', $child['url']);

            if (request()->routeIs($childRoutePrefix . '.*')) {
                $isParentActive = true;
                break;
            }
        }
    }
@endphp

@if ($shouldRender)
    @if (!$hasChildren)
        <flux:sidebar.item icon="{{ $item['icon'] }}" :href="$url" :current="$isActive" wire:navigate>
            {{ $item['title'] }}
        </flux:sidebar.item>
    @else
        <flux:navlist>

            <flux:navlist.group :expandable="true" :expanded="$isParentActive"
                class="
    [&>button]:flex-row-reverse
    [&>button]:flex
    [&>button]:justify-between
    [&>button]:w-full
    [&>button]:px-3
    [&>button]:py-0
    [&>button>div:first-child]:transition-transform
    [&>button>div:first-child]:rotate-180
    [&_[data-flux-navlist-group-expanded]>button>div:first-child]:rotate-90">
                <x-slot:heading>
                    <span @class([
                        'flex items-center gap-2 w-full text-sm',
                        'text-zinc-900 dark:text-white font-medium' => $isParentActive,
                        'text-zinc-500 dark:text-zinc-400' => !$isParentActive,
                    ])>
                        <flux:icon name="{{ $item['icon'] }}" variant="outline" class="size-4 shrink-0" />
                        {{ $item['title'] }}
                    </span>
                </x-slot:heading>

                @foreach ($children as $child)
                    @include('livewire.admin.partials.sidebar.submenu', ['item' => $child])
                @endforeach
            </flux:navlist.group>
        </flux:navlist>
    @endif
@endif
