<div class="min-w-0 max-w-full overflow-hidden">
    <flux:breadcrumbs class="flex flex-wrap items-center gap-y-1">
        @foreach ($breadcrumbs as $item)
            @if (!empty($item['active']))
                <flux:breadcrumbs.item current>
                    {{ $item['label'] }}
                </flux:breadcrumbs.item>
            @else
                <flux:breadcrumbs.item href="{{ $item['url'] }}" wire:navigate>
                    {{ $item['label'] }}
                </flux:breadcrumbs.item>
            @endif
        @endforeach
    </flux:breadcrumbs>
</div>
