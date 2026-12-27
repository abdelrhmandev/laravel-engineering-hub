<div class="w-full min-w-0 space-y-6">



    <div class="flex items-center justify-between">
        @if ($Id)
            <flux:heading size="xl">{{ __('Edit ' . ucfirst(\Str::singular($module))) }}</flux:heading>
        @else
            <flux:heading size="xl">{{ __('Add New ' . ucfirst(\Str::singular($module))) }}</flux:heading>
        @endif
    </div>


    <flux:card class="min-w-0">



        @if ($errors->any())
            <div wire:key="validation-toast-{{ md5(json_encode($errors->getMessages())) }}" x-data x-init="Flux.toast({
                variant: 'danger',
                heading: '{{ __('Error!') }}',
                text: '{{ __('Please check the highlighted fields') }}'
            })"
                class="hidden"></div>
        @endif


        <form wire:submit.prevent="save">


            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Main content: translatable fields --}}
                <div class="lg:col-span-2 space-y-6">




                    <flux:card>
                        <div class="space-y-4">
                            <x-admin.form.text-input label="{{ __('Title') }} " model="title" :required="true" />
                        </div>

                        <div class="space-y-4 mt-5">
                            <x-admin.form.text-input label="{{ __('Link') }} " model="iframe" :required="true" />



                            <div>
                                @php
                                    $embedUrl = $video->getEmbedUrl();
                                @endphp

                                @if ($embedUrl)
                                    <iframe class="aspect-video w-full" src="{{ $embedUrl }}" title="{{ $video->title }}" frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        allowfullscreen>
                                    </iframe>
                                @endif
                            </div>


                        </div>





                    </flux:card>








                </div>






            </div>

            {{-- Footer --}}
            <div class="mt-6 flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:justify-end sm:gap-3">
                <flux:button href="{{ route('admin.' . $route . '.index') }}" variant="ghost" wire:navigate class="w-full sm:w-auto">
                    {{ __('Cancel') }}
                </flux:button>

                <flux:button variant="primary" type="submit" wire:loading.attr="disabled" wire:target="save" class="w-full sm:w-auto">
                    <span wire:loading.remove wire:target="save">{{ $Id ? __('Update') : __('Save') }}</span>
                    <span wire:loading wire:target="save">{{ __('Saving...') }}</span>
                </flux:button>

                @if ($Id)
                    <x-admin.delete-button :id="$Id" :permission="$permissionPrefix" class="w-full sm:w-auto" />
                @endif
            </div>


        </form>
    </flux:card>

    @if ($Id)
        <x-admin.confirm-delete-js :module="$module" delete-action="delete" />
    @endif
</div>
