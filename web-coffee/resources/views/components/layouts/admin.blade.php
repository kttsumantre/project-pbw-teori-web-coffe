@props(['title'])
@php
    // [nama route, pola route aktif, label]
    $links = [
        ['admin.dashboard', 'admin.dashboard', 'Ringkasan'],
        ['admin.products.index', 'admin.products.*', 'Menu'],
        ['admin.categories.index', 'admin.categories.*', 'Kategori'],
        ['admin.orders.index', 'admin.orders.*', 'Pesanan'],
        ['admin.feedback.index', 'admin.feedback.*', 'Masukan'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · Admin {{ config('app.name', 'Web Coffee') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:400,500,600,700,800&display=swap" rel="stylesheet">
    <style>[x-cloak] { display: none !important; } body { font-family: 'Bricolage Grotesque', ui-sans-serif, system-ui, sans-serif; }</style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100/70 text-stone-800 antialiased">
    <div class="flex min-h-screen flex-col md:flex-row">
        <!-- Sidebar Admin -->
        <aside class="bg-stone-900 text-stone-300 md:flex md:w-64 md:shrink-0 md:flex-col md:justify-between">
            <div>
                <!-- Brand Header Sidebar -->
                <div class="flex items-center justify-between border-b border-white/10 px-5 py-5">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-500/15 text-amber-400 ring-1 ring-amber-400/30">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                                <path d="M5 4h11a3 3 0 0 1 3 3v1h1a2 2 0 0 1 0 4h-1v1a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5V6a2 2 0 0 1 2-2Zm14 6h1v-1h-1v1ZM4 20h14a1 1 0 1 1 0 2H4a1 1 0 1 1 0-2Z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-base font-extrabold leading-tight text-white">{{ config('app.name', 'Web Coffee') }}</p>
                            <p class="text-[11px] font-medium uppercase tracking-wider text-amber-400/90">Panel Admin</p>
                        </div>
                    </a>
                </div>

                <!-- Navigasi Sidebar -->
                <nav class="flex gap-1.5 overflow-x-auto px-3 py-3 md:flex-col md:gap-1 md:py-5" aria-label="Menu admin">
                    <p class="hidden px-3 pb-2 text-[11px] font-bold uppercase tracking-widest text-stone-500 md:block">
                        Menu Utama
                    </p>

                    @foreach ($links as [$route, $pattern,$label])
                        @php($isActive = request()->routeIs($pattern))
                        <a href="{{ route($route) }}"
                           @class([
                               'flex items-center gap-3 whitespace-nowrap rounded-xl px-3.5 py-2.5 text-sm font-medium transition',
                               'bg-amber-600 text-white shadow-sm shadow-black/20 font-semibold' => $isActive,
                               'text-stone-300 hover:bg-white/5 hover:text-white' => ! $isActive,
                           ])>
                            @if ($route === 'admin.dashboard')
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4 shrink-0">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                </svg>
                            @elseif ($route === 'admin.products.index')
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4 shrink-0">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                                </svg>
                            @elseif ($route === 'admin.categories.index')
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4 shrink-0">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                                </svg>
                            @elseif ($route === 'admin.orders.index')
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4 shrink-0">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4 shrink-0">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                                </svg>
                            @endif
                            <span>{{ $label }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <!-- Bagian Bawah Sidebar (Desktop) -->
            <div class="hidden border-t border-white/10 p-3 md:block space-y-1">
                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium text-stone-300 hover:bg-white/5 hover:text-white transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                    <span>Lihat Toko</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3.5 py-2.5 text-left text-sm font-medium text-red-400 hover:bg-red-500/10 hover:text-red-300 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Area Konten Utama -->
        <div class="min-w-0 flex-1 flex flex-col">
            <!-- Top Bar Admin -->
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-stone-200/80 bg-white/90 px-4 backdrop-blur-md md:px-8">
                <div class="flex items-center gap-3">
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-stone-900">{{ $title }}</h1>
                </div>

                <div class="flex items-center gap-3">
                    @isset($actions)
                        <div>{{ $actions }}</div>
                    @endisset

                    <!-- Profil Admin di Pojok Kanan Atas -->
                    <div x-data="{ open: false }" class="relative">
                        <button
                            type="button"
                            @click="open = !open"
                            @click.outside="open = false"
                            class="flex items-center gap-2.5 rounded-full border border-stone-200 bg-white pl-1.5 pr-3 py-1 text-sm font-medium text-stone-800 shadow-sm hover:border-amber-700/40 hover:bg-stone-50 transition focus:outline-none"
                        >
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-stone-900 text-xs font-bold uppercase text-amber-400">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </span>
                            <div class="hidden text-left sm:block">
                                <p class="max-w-[120px] truncate text-xs font-bold leading-tight text-stone-900">{{ auth()->user()->name }}</p>
                                <p class="text-[10px] font-medium text-amber-800">Administrator</p>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-3.5 w-3.5 text-stone-500 transition-transform" :class="open ? 'rotate-180' : ''">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <!-- Dropdown Profil Admin -->
                        <div
                            x-show="open"
                            x-transition.origin.top.right
                            x-cloak
                            class="absolute right-0 mt-2 w-56 rounded-2xl border border-stone-200 bg-white py-2 shadow-xl z-50"
                        >
                            <div class="border-b border-stone-100 px-4 py-2.5">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-amber-800">Admin Panel</p>
                                <p class="truncate text-sm font-bold text-stone-900">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-stone-500">{{ auth()->user()->email }}</p>
                            </div>

                            <div class="py-1">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-stone-700 hover:bg-amber-50 hover:text-amber-900 transition">
                                    Profil Saya
                                </a>
                                <a href="{{ route('home') }}" class="block px-4 py-2 text-sm text-stone-700 hover:bg-amber-50 hover:text-amber-900 transition">
                                    Lihat Halaman Toko
                                </a>
                            </div>

                            <div class="my-1 border-t border-stone-100"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50 transition">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Konten Halaman Admin -->
            <main class="flex-1 p-4 md:p-8">
                <div class="mx-auto max-w-6xl">
                    <x-flash />
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>
</html>