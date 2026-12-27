<flux:card class="min-w-0 p-0 lg:p-6">

    <div class="mb-6">
        <flux:heading size="lg">
            Menu Structure
        </flux:heading>

        <flux:text variant="muted" class="mt-1">
            Drag and drop items to organize your menu.
        </flux:text>
    </div>

    @if ($items && $items->count())
        <div id="menu-items-container" wire:ignore>
            <div id="menu-builder" wire:key="menu-tree-{{ $treeVersion }}">
                {!! \App\Helpers\MenuHelper::buildNestedHtml($items) !!}
            </div>
        </div>
    @else
        <div class="text-center py-12">

            <flux:icon.bars-3 class="mx-auto size-10 text-zinc-300 dark:text-zinc-600 mb-3" />

            <flux:text variant="muted">
                No items in this menu yet.
            </flux:text>

            <flux:text size="sm" variant="muted" class="mt-1">
                Add pages or custom links from the left panel.
            </flux:text>

        </div>
    @endif

</flux:card>

@script
    <script>
        $wire.intercept('__dispatch', ({ action, onError, onFailure }) => {
            const [eventName, eventParams] = action.params ?? [];
            const operationId = eventName === 'refresh-builder'
                ? eventParams?.operationId
                : null;

            if (!operationId) {
                return;
            }

            const notifyRefreshFailure = () => {
                window.Livewire?.dispatch('menu-structure-refresh-failed', { operationId });
            };

            onError(notifyRefreshFailure);
            onFailure(notifyRefreshFailure);
        });
    </script>
@endscript
