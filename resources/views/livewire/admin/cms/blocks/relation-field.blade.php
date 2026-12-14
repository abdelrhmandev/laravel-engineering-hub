@if ($f_type === 'relation')

    <div class="space-y-4 border-t border-zinc-200 dark:border-zinc-700 pt-4">

        <p class="text-xs font-medium text-zinc-500 uppercase tracking-wide">
            {{ __('Relation Settings') }}
        </p>

        {{-- Module --}}
        <flux:field>

            <flux:label>
                {{ __('Module') }}
            </flux:label>

            <select wire:model.live="relation.module"
                class="w-full rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-3 py-2 text-sm">
                <option value="">
                    {{ __('Select Module') }}
                </option>

                @foreach ($modules as $key => $module)
                    <option value="{{ $key }}">
                        {{ is_array($module) ? $module['label'] ?? $key : $key }}
                    </option>
                @endforeach
            </select>

            @error('relation.module')
                <p class="mt-1 text-xs text-red-500">
                    {{ $message }}
                </p>
            @enderror

        </flux:field>


        {{-- Limit --}}
        <flux:field>

            <flux:label>
                {{ __('Limit') }}
            </flux:label>

            <flux:input type="number" min="1" wire:model="relation.limit"
                placeholder="{{ __('Number of records') }}" />

            @error('relation.limit')
                <p class="mt-1 text-xs text-red-500">
                    {{ $message }}
                </p>
            @enderror

        </flux:field>





        <flux:field>
            <flux:label>Order Direction</flux:label>

            <flux:select wire:model="relation.order_direction">
                <flux:select.option value="asc">
                    Ascending
                </flux:select.option>

                <flux:select.option value="desc">
                    Descending
                </flux:select.option>
            </flux:select>

             @error('relation.order_direction')
                <p class="mt-1 text-xs text-red-500">
                    {{ $message }}
                </p>
            @enderror


        </flux:field>

    </div>

@endif
