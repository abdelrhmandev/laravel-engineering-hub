                {{-- MENU NAME --}}
                @foreach (\LaravelLocalization::getSupportedLocales() as $langCode => $langName)
                    <div class="p-3 border rounded-lg border-zinc-200 dark:border-zinc-700 space-y-2">

                        <flux:badge size="sm" color="zinc" class="inline-flex items-center gap-1.5">
                            @php
                                $flagUrl = config("project.locale_flags.{$langCode}");
                            @endphp

                            @if ($flagUrl)
                                <img src="{{ $flagUrl }}" class="w-4 h-3 object-cover rounded-sm"
                                    alt="{{ $langName['native'] }}">
                            @endif

                            {{ $langName['native'] }}
                        </flux:badge>

                        <flux:field>
                            <flux:input wire:model.defer="name.{{ $langCode }}" placeholder="Menu Name {{ $langCode }}" />

                            <flux:error name="name.{{ $langCode }}" />
                        </flux:field>
                    </div>
                @endforeach

                {{-- MENU LOCATION --}}
                <flux:field>

                    <flux:label>
                        Menu Location
                    </flux:label>

                    <flux:select wire:model.live="location">

                        @foreach (config('project.admin.menu_locations', []) as $key => $label)
                            <flux:select.option value="{{ $key }}">
                                {{ $label }}
                            </flux:select.option>
                        @endforeach

                    </flux:select>

                    <flux:error name="location" />

                </flux:field>
