<div class="space-y-6">



    <div class="flex items-center justify-between">
        @if ($Id)
            <flux:heading size="xl">{{ __('Edit ' . ucfirst(\Str::singular($module))) }}</flux:heading>
        @else
            <flux:heading size="xl">{{ __('Add New ' . ucfirst(\Str::singular($module))) }}</flux:heading>
        @endif
    </div>


    <flux:card>



        @if ($errors->any())
            <div wire:key="validation-toast-{{ md5(json_encode($errors->getMessages())) }}" x-data x-init="Flux.toast({
                variant: 'danger',
                heading: '{{ __('Error!') }}',
                text: '{{ __('Please check the highlighted fields') }}'
            })"
                class="hidden"></div>
        @endif


        <form wire:submit.prevent="save">


            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Main content: translatable fields --}}
                <div class="lg:col-span-2 space-y-6">




                    <flux:card>
                        <div class="space-y-4">
                            <x-admin.form.text-input label="{{ __('Title') }} " model="title" :required="true" />
                        </div>
                    </flux:card>

                    <flux:card>
                        <flux:heading size="sm" class="mb-4">{{ __(' Image') }}</flux:heading>
                        <div class="space-y-4">
                            <x-admin.form.image-field model="image" :value="$image" :existingValue="$existingImage"
                                hint="PNG, JPG, WEBP (Max 2MB)" shape="rounded-full" />
                        </div>
                    </flux:card>




                </div>
                <div class="lg:col-span-1 space-y-6">





                    <flux:card>
                        <div class="space-y-4">
                            <x-admin.form.select-input label="{{ __('Category') }}" model="client_category_id"
                                :options="$categories" placeholder="{{ __('Client Category') }}" />
                        </div>
                    </flux:card>


                    <flux:card>
                        <div class="space-y-4">
                            <x-admin.form.select-input label="{{ __('Page') }}" model="page_id" :options="$pages"
                                placeholder="{{ __('Select page') }}" />
                        </div>
                    </flux:card>









                </div>





            </div>

            {{-- Footer --}}
            <div class="flex justify-end gap-3 mt-6">
                <flux:button href="{{ route('admin.' . $route . '.index') }}" variant="ghost" wire:navigate>
                    {{ __('Cancel') }}
                </flux:button>

                <flux:button variant="primary" type="submit" wire:loading.attr="disabled" wire:target="save">
                    <span wire:loading.remove wire:target="save">{{ $Id ? __('Update') : __('Save') }}</span>
                    <span wire:loading wire:target="save">{{ __('Saving...') }}</span>
                </flux:button>

                @if ($Id)
                    <x-admin.delete-button :id="$Id" :permission="$permissionPrefix" />
                @endif
            </div>


        </form>
    </flux:card>

    @if ($Id)
        <x-admin.confirm-delete-js :module="$module" delete-action="delete" />
    @endif
</div>
