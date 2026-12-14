<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.admin.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">
    <flux:sidebar sticky collapsible="mobile"
        class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:sidebar.header>
            <x-admin.app-favicon :sidebar="true" href="{{ route('admin.dashboard') }}" wire:navigate />
            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>

        <flux:sidebar.nav>
            <flux:sidebar.group :heading="__('Administration')" class="grid">


                @foreach (config('backendsidebar_menu') as $item)
                    @include('livewire.admin.partials.sidebar.menu-item', ['item' => $item])
                @endforeach

            </flux:sidebar.group>
        </flux:sidebar.nav>

        <flux:spacer />



        <x-admin.desktop-user-menu class="hidden lg:block" :name="auth('admin')->user()->name" />
    </flux:sidebar>

    <!-- Mobile User Menu -->
    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />

        <flux:dropdown position="top" align="end">
            <flux:profile :initials="auth('admin')->user()->initials()" icon-trailing="chevron-down" />

            <flux:menu>
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <flux:avatar :name="auth('admin')->user()->name"
                                :initials="auth('admin')->user()->initials()" />

                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <flux:heading class="truncate">{{ auth('admin')->user()->name }}</flux:heading>
                                <flux:text class="truncate">{{ auth('admin')->user()->email }}</flux:text>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item :href="route('admin.profile')" icon="cog" wire:navigate>
                        {{ __('Settings') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('admin.logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle"
                        class="w-full cursor-pointer" data-test="logout-button">
                        {{ __('Log out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    <div class="ml-2 px-6 mt-5">
        <div class="flex items-center justify-between gap-4">

            {{-- Breadcrumbs --}}
            <livewire:admin.breadcrumbs />

            {{-- Top Right Actions --}}
            <div class="flex items-center gap-2">

                {{-- Live Site --}}
                <flux:button href="{{ url('/') }}" target="_blank" variant="subtle"
                    icon="arrow-top-right-on-square">
                    Live Site
                </flux:button>

                {{-- Theme Toggle --}}
                <flux:button x-data x-on:click="$flux.appearance = $flux.appearance === 'dark' ? 'light' : 'dark'"
                    variant="subtle" square title="Toggle theme">
                    <flux:icon x-show="$flux.appearance === 'dark'" name="sun" class="size-5" />

                    <flux:icon x-show="$flux.appearance !== 'dark'" name="moon" class="size-5" />
                </flux:button>

            </div>

        </div>
    </div>
    {{ $slot }}



    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts



</body>

</html>
