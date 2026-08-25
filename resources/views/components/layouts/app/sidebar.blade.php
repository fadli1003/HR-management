<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<<<<<<< HEAD
    <head>
        @include('partials.head')
    </head>
    <body class="font-zhain min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo />
            </a>

            <div class="relative -mt-3 mb-4">
                @if(session()->has("sukses"))
                    <x-auth-session-status class="text-center absolute text-green-300" :status="session('sukses')"></x-auth-session-status>
                @elseif(session()->has("pesanError"))
                    <x-auth-session-status class="text-center absolute text-red-500" :status="session('pesanError')"></x-auth-session-status>
                @endif
            </div>
            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Platform')" class="grid">
                    <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
                </flux:navlist.group>
                <flux:navlist.group :heading="__('Perusahaan')" class="grid">
                    <flux:navlist.item icon="building-office" :href="route('perusahaan.index')" :current="request()->routeIs('perusahaan.index')" wire:navigate>{{ __('Perusahaan') }}</flux:navlist.item>
                    <flux:navlist.item icon="plus" :href="route('perusahaan.create')" :current="request()->routeIs('perusahaan.create')" wire:navigate>{{ __('Tambah Perusahaan') }}</flux:navlist.item>
                </flux:navlist.group>
                <flux:navlist.group :heading="__('Departement')" class="grid">
                    <flux:navlist.item icon="building-office-2" :href="route('departement.index')" :current="request()->routeIs('departement.index')" wire:navigate>{{ __('Departement') }}</flux:navlist.item>
                    <flux:navlist.item icon="plus" :href="route('departement.create')" :current="request()->routeIs('departement.create')" wire:navigate>{{ __('Tambah Departement') }}</flux:navlist.item>
                </flux:navlist.group>
                <flux:navlist.group :heading="__('Jabatan')" class="grid">
                    <flux:navlist.item icon="briefcase" :href="route('jabatan.index')" :current="request()->routeIs('jabatan.index')" wire:navigate>{{ __('Jabatan') }}</flux:navlist.item>
                    <flux:navlist.item icon="plus" :href="route('jabatan.create')" :current="request()->routeIs('jabatan.create')" wire:navigate>{{ __('Tambah Jabatan') }}</flux:navlist.item>
                </flux:navlist.group>
                <flux:navlist.group :heading="__('Karyawan')" class="grid">
                    <flux:navlist.item icon="users" :href="route('karyawan.index')" :current="request()->routeIs('karyawan.index')" wire:navigate>{{ __('Karyawan') }}</flux:navlist.item>
                    <flux:navlist.item icon="user-plus" :href="route('karyawan.create')" :current="request()->routeIs('karyawan.create')" wire:navigate>{{ __('Tambah Karyawan') }}</flux:navlist.item>
                </flux:navlist.group>
                <flux:navlist.group :heading="__('Kontrak')" class="grid">
                    <flux:navlist.item icon="" :href="route('kontrak.index')" :current="request()->routeIs('kontrak.index')" wire:navigate>{{ __('Kontrak') }}</flux:navlist.item>
                    <flux:navlist.item icon="" :href="route('kontrak.create')" :current="request()->routeIs('kontrak.create')" wire:navigate>{{ __('Tambah Kontrak') }}</flux:navlist.item>
                </flux:navlist.group>
                <flux:navlist.group :heading="__('Payroll')" class="grid">
                    <flux:navlist.item icon="" :href="route('payroll.index')" :current="request()->routeIs('payroll.index')" wire:navigate>{{ __('Payroll') }}</flux:navlist.item>
                    <flux:navlist.item icon="wallet" :href="route('pembayaran.index')" :current="request()->routeIs('pembayaran.index')" wire:navigate>{{ __('Pembayaran') }}</flux:navlist.item>
                </flux:navlist.group>
            </flux:navlist>

            <flux:spacer />
            {{-- costum --}}
            @php
                $perusahaan = App\Models\Perusahaan::find(session('perusahaan_id'));
            @endphp
            <flux:dropdown>
                <flux:profile
                 :name="$perusahaan->nama ?? 'Pilih Perusahaan'"
                 :initials="$perusahaan->initials() ?? 'N/A'"
                 icon-trailing="chevron-up-down" class="cursor-pointer"
                />
                <flux:menu>
                    @foreach (auth()->user()->perusahaan as $perusahaan)
                        <flux:menu.radio.group>
                            @livewire('perusahaan-switch', ['perusahaan' => $perusahaan], key($perusahaan->id))
                        </flux:menu.radio.group>
                    @endforeach
                </flux:menu>
            </flux:dropdown>

            <!-- Desktop User Menu -->
            <flux:dropdown class="hidden lg:block" position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon:trailing="chevrons-up-down"
                    data-test="sidebar-menu-button"
                />

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full" data-test="logout-button">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full" data-test="logout-button">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
=======

<head>
    @include('partials.head')
</head>

<body class="font-zhain min-h-screen bg-white dark:bg-zinc-800">
    <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

        <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
            <x-app-logo />
        </a>

        <div class="relative -mt-3 mb-4">
            @if (session()->has('sukses'))
                <x-auth-session-status class="text-center absolute text-green-300" :status="session('sukses')" />
            @elseif(session()->has('pesanError'))
                <x-auth-session-status class="text-center absolute text-red-500" :status="session('pesanError')" />
            @endif
        </div>
        <flux:navlist variant="outline">
            <flux:navlist.group :heading="__('Platform')" class="grid">
                <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')"
                    wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
            </flux:navlist.group>
            <flux:navlist.group :heading="__('Perusahaan')" class="grid">
                <flux:navlist.item icon="building-office" :href="route('perusahaan.index')"
                    :current="request()->routeIs('perusahaan.index')" wire:navigate>{{ __('Perusahaan') }}
                </flux:navlist.item>
                <flux:navlist.item icon="plus" :href="route('perusahaan.create')"
                    :current="request()->routeIs('perusahaan.create')" wire:navigate>{{ __('Tambah Perusahaan') }}
                </flux:navlist.item>
            </flux:navlist.group>
            <flux:navlist.group :heading="__('Departement')" class="grid">
                <flux:navlist.item icon="building-office-2" :href="route('departement.index')"
                    :current="request()->routeIs('departement.index')" wire:navigate>{{ __('Departement') }}
                </flux:navlist.item>
                <flux:navlist.item icon="plus" :href="route('departement.create')"
                    :current="request()->routeIs('departement.create')" wire:navigate>{{ __('Tambah Departement') }}
                </flux:navlist.item>
            </flux:navlist.group>
            <flux:navlist.group :heading="__('Jabatan')" class="grid">
                <flux:navlist.item icon="briefcase" :href="route('jabatan.index')"
                    :current="request()->routeIs('jabatan.index')" wire:navigate>{{ __('Jabatan') }}
                </flux:navlist.item>
                <flux:navlist.item icon="plus" :href="route('jabatan.create')"
                    :current="request()->routeIs('jabatan.create')" wire:navigate>{{ __('Tambah Jabatan') }}
                </flux:navlist.item>
            </flux:navlist.group>
            <flux:navlist.group :heading="__('Karyawan')" class="grid">
                <flux:navlist.item icon="users" :href="route('karyawan.index')"
                    :current="request()->routeIs('karyawan.index')" wire:navigate>{{ __('Karyawan') }}
                </flux:navlist.item>
                <flux:navlist.item icon="user-plus" :href="route('karyawan.create')"
                    :current="request()->routeIs('karyawan.create')" wire:navigate>{{ __('Tambah Karyawan') }}
                </flux:navlist.item>
            </flux:navlist.group>
            <flux:navlist.group :heading="__('Kontrak')" class="grid">
                <flux:navlist.item icon="" :href="route('kontrak.index')"
                    :current="request()->routeIs('kontrak.index')" wire:navigate>{{ __('Kontrak') }}
                </flux:navlist.item>
                <flux:navlist.item icon="" :href="route('kontrak.create')"
                    :current="request()->routeIs('kontrak.create')" wire:navigate>{{ __('Tambah Kontrak') }}
                </flux:navlist.item>
            </flux:navlist.group>
            <flux:navlist.group :heading="__('Payroll')" class="grid">
                <flux:navlist.item icon="" :href="route('payroll.index')"
                    :current="request()->routeIs('payroll.index')" wire:navigate>{{ __('Payroll') }}
                </flux:navlist.item>
                <flux:navlist.item icon="wallet" :href="route('pembayaran.index')"
                    :current="request()->routeIs('pembayaran.index')" wire:navigate>{{ __('Pembayaran') }}
                </flux:navlist.item>
            </flux:navlist.group>
        </flux:navlist>

        <flux:spacer />
        {{-- costum --}}
        <flux:dropdown>
            <flux:profile :name="App\Models\Perusahaan::find(session('perusahaan_id'))->nama ?? 'Pilih Perusahaan'"
                :initials="App\Models\Perusahaan::find(session('perusahaan_id'))->initials ?? 'N/A'"
                icon-trailing="chevron-up-down" class="cursor-pointer" />
            <flux:menu>
                @foreach (auth()->user()->perusahaan as $perusahaan)
                    <flux:menu.radio.group>
                        @livewire('perusahaan-switch', ['perusahaan' => $perusahaan], key($perusahaan->id))
                    </flux:menu.radio.group>
                @endforeach
            </flux:menu>
        </flux:dropdown>

        <!-- Desktop User Menu -->
        <flux:dropdown class="hidden lg:block" position="bottom" align="start">
            <flux:profile :name="auth()->user()->name" :initials="auth()->user()->initials()"
                icon:trailing="chevrons-up-down" data-test="sidebar-menu-button" />

            <flux:menu class="w-[220px]">
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                <span
                                    class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                                    {{ auth()->user()->initials() }}
                                </span>
                            </span>

                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full"
                        data-test="logout-button">
                        {{ __('Log Out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:sidebar>

    <!-- Mobile User Menu -->
    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />

        <flux:dropdown position="top" align="end">
            <flux:profile :initials="auth()->user()->initials()" icon-trailing="chevron-down" />

            <flux:menu>
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                <span
                                    class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                                    {{ auth()->user()->initials() }}
                                </span>
                            </span>

                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full"
                        data-test="logout-button">
                        {{ __('Log Out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    {{ $slot }}

    @fluxScripts
</body>

>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
</html>
