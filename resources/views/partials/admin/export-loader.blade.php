@if ($exportStatus === 'processing')
    <div wire:poll.2s="checkExportStatus" class="flex flex-wrap items-center gap-3">
    @else
        <div class="flex flex-wrap items-center gap-3">
@endif

@if (session()->has('success'))
    <span class="text-sm text-green-600">
        {{ session('success') }}
    </span>
@endif

@if (session()->has('error'))
    <span class="text-sm text-red-600">
        {{ session('error') }}
    </span>
@endif

@if ($exportStatus === 'processing')
    @php
        $fmt = fn($s) => $s === null ? '--:--' : sprintf('%02d:%02d', intdiv($s, 60), $s % 60);

        $percent = (int) ($exportProgress['percent'] ?? 0);
    @endphp

    <div class="w-full max-w-sm space-y-1">
        <div class="flex items-center justify-between gap-3 text-sm text-gray-600">
            <span class="inline-flex items-center gap-2">
                <svg class="size-4 animate-spin text-teal-700" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
                        transform="translate(0 4)" />
                </svg>

                <span>{{ __('Preparing Excel file...') }} {{ $percent }}%</span>
            </span>

            <span class="shrink-0">
                {{ __('Remaining') }}:
                {{ $fmt($exportProgress['remaining'] ?? null) }}
            </span>
        </div>

        <div class="h-2 w-full overflow-hidden rounded-full bg-gray-200" role="progressbar" aria-valuemin="0"
            aria-valuemax="100" aria-valuenow="{{ $percent }}" aria-label="{{ __('Export progress') }}">
            <div class="h-full rounded-full bg-teal-700 transition-[width] duration-500 ease-out"
                style="width: {{ $percent }}%"></div>
        </div>

        <div class="flex justify-between gap-3 text-xs text-gray-500">
            <span>
                {{ number_format($exportProgress['rows'] ?? 0) }}
                {{ __('rows') }}
            </span>

            <span>
                {{ __('Elapsed') }}:
                {{ $fmt($exportProgress['elapsed'] ?? 0) }}
            </span>
        </div>
    </div>
@elseif ($exportStatus === 'completed')
    <flux:button wire:click="downloadExport" wire:loading.attr="disabled" wire:target="downloadExport">
        <span wire:loading.remove wire:target="downloadExport">
            {{ __('Download Excel') }}
        </span>

        <span wire:loading wire:target="downloadExport" class="inline-flex items-center gap-2">
            <svg class="size-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                aria-hidden="true">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                    stroke-width="4" />
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
                    transform="translate(0 4)" />
            </svg>

            {{ __('Downloading...') }}
        </span>
    </flux:button>
@elseif ($exportStatus === 'failed')
    <span class="text-sm text-red-600">
        {{ __('Export failed. Check the Laravel log.') }}
    </span>

    <flux:button variant="primary" wire:click="export" wire:loading.attr="disabled" wire:target="export">
        <span wire:loading.remove wire:target="export">
            {{ __('Try Export Again') }}
        </span>

        <span wire:loading wire:target="export" class="inline-flex items-center gap-2">
            <svg class="size-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                aria-hidden="true">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                    stroke-width="4" />
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
                    transform="translate(0 4)" />
            </svg>

            {{ __('Starting export...') }}
        </span>
    </flux:button>
@else
    <flux:button variant="primary" wire:click="export" wire:loading.attr="disabled" wire:target="export">
        <span wire:loading.remove wire:target="export">
            {{ __('Export Excel') }}
        </span>

        <span wire:loading wire:target="export" class="inline-flex items-center gap-2">
            <svg class="size-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                aria-hidden="true">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                    stroke-width="4" />
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
                    transform="translate(0 4)" />
            </svg>

            {{ __('Starting export...') }}
        </span>
    </flux:button>
@endif
</div>
