@props(['title' => null])
@inject('cart', 'App\Services\CartService')
@php($cartCount = $cart->count())
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' · ' : '' }}{{ config('app.name', 'Web Coffee') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:400,500,600,700,800&display=swap" rel="stylesheet">
    <style>[x-cloak] { display: none !important; } body { font-family: 'Bricolage Grotesque', ui-sans-serif, system-ui, sans-serif; }</style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-stone-50 text-stone-800 antialiased">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-50 focus:rounded-md focus:bg-white focus:px-3 focus:py-2">Lewati ke konten</a>

    <header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-stone-200/80 bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4">
            <!-- Brand / Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-xl font-extrabold tracking-tight text-stone-900">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-stone-900 text-amber-400">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4">
                        <path d="M5 4h11a3 3 0 0 1 3 3v1h1a2 2 0 0 1 0 4h-1v1a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5V6a2 2 0 0 1 2-2Zm14 6h1v-1h-1v1ZM4 20h14a1 1 0 1 1 0 2H4a1 1 0 1 1 0-2Z" />
                    </svg>
                </span>
                <span>{{ config('app.name', 'Web Coffee') }}</span>
            </a>

            <!-- Menu Navigasi Tengah/Kanan (Desktop) -->
            <nav aria-label="Navigasi utama" class="hidden md:ml-auto md:flex md:items-center md:gap-7">
                <a href="{{ route('home') }}#menu" class="text-sm font-medium text-stone-600 hover:text-stone-900 transition">Menu</a>
                <a href="{{ route('feedback.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900 transition">Ulasan</a>
                @auth
                    <a href="{{ route('orders.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900 transition">Pesanan saya</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-900 hover:bg-amber-200 transition">Panel admin</a>
                    @endif
                @endauth
            </nav>

            <!-- Aksi Kanan: Keranjang & Profil di Pojok Paling Kanan -->
            <div class="flex items-center gap-2.5 sm:gap-3">
                <!-- Tombol Keranjang (Real-time Badge) -->
                <a
                    href="{{ route('cart.index') }}"
                    x-data="{ count: {{ (int) $cartCount }} }"
                    @cart-updated.window="count = Number($event.detail.count ?? count)"
                    class="inline-flex items-center gap-2 rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2 text-sm font-semibold text-stone-800 hover:border-stone-300 hover:bg-stone-100 transition"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4 text-amber-800">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                    </svg>
                    <span class="hidden sm:inline">Keranjang</span>
                    <span
                        x-show="count > 0"
                        x-cloak
                        x-text="count"
                        class="rounded-full bg-amber-700 px-2 py-0.5 text-xs font-bold text-white"
                    >{{ $cartCount }}</span>
                </a>

                @auth
                    <!-- Dropdown Profil User di Pojok Kanan Atas -->
                    <div x-data="{ profileOpen: false }" class="relative">
                        <button
                            type="button"
                            @click="profileOpen = !profileOpen"
                            @click.outside="profileOpen = false"
                            class="flex items-center gap-2 rounded-full border border-stone-200 bg-white pl-1.5 pr-3 py-1 text-sm font-medium text-stone-800 shadow-sm hover:border-amber-700/40 hover:bg-stone-50 transition focus:outline-none"
                            aria-label="Menu profil pengguna"
                        >
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-stone-900 text-xs font-bold uppercase text-amber-400">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </span>
                            <span class="hidden sm:inline max-w-[120px] truncate font-semibold text-stone-800">
                                {{ auth()->user()->name }}
                            </span>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-3.5 w-3.5 text-stone-500 transition-transform" :class="profileOpen ? 'rotate-180' : ''">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <!-- Isi Dropdown Profil -->
                        <div
                            x-show="profileOpen"
                            x-transition.origin.top.right
                            x-cloak
                            class="absolute right-0 mt-2 w-60 rounded-2xl border border-stone-200 bg-white py-2 shadow-xl z-50"
                        >
                            <div class="border-b border-stone-100 px-4 py-3">
                                <p class="text-[11px] font-medium uppercase tracking-wider text-stone-400">Akun Pelanggan</p>
                                <p class="mt-0.5 truncate text-sm font-bold text-stone-900">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-stone-500">{{ auth()->user()->email }}</p>
                            </div>

                            <div class="py-1">
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-stone-700 hover:bg-amber-50 hover:text-amber-900 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" class="h-4 w-4 text-stone-400">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                    </svg>
                                    <span>Profil Saya</span>
                                </a>

                                <a href="{{ route('orders.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-stone-700 hover:bg-amber-50 hover:text-amber-900 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" class="h-4 w-4 text-stone-400">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                                    </svg>
                                    <span>Pesanan Saya</span>
                                </a>

                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm font-medium text-amber-800 hover:bg-amber-50 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" class="h-4 w-4 text-amber-700">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                        </svg>
                                        <span>Panel Admin</span>
                                    </a>
                                @endif
                            </div>

                            <div class="my-1 border-t border-stone-100"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2.5 px-4 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" class="h-4 w-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                    </svg>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Jika Belum Login -->
                    <div class="hidden md:flex items-center gap-2">
                        <a href="{{ route('login') }}" class="rounded-xl px-3.5 py-2 text-sm font-medium text-stone-700 hover:bg-stone-100 transition">Masuk</a>
                        <x-button :href="route('register')" class="rounded-xl">Daftar</x-button>
                    </div>
                @endauth

                <!-- Tombol Hamburger Mobile -->
                <button type="button" @click="open = !open" :aria-expanded="open" aria-label="Buka menu"
                        class="rounded-xl border border-stone-200 p-2 text-stone-700 hover:bg-stone-100 md:hidden">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </div>

        <!-- Menu Dropdown Mobile -->
        <div x-show="open" x-cloak class="border-t border-stone-200 bg-white px-4 py-3 space-y-1 md:hidden">
            <a href="{{ route('home') }}#menu" class="block rounded-lg px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-100">Menu</a>
            <a href="{{ route('feedback.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-100">Ulasan</a>
            @auth
                <a href="{{ route('orders.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-100">Pesanan saya</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-amber-800 hover:bg-amber-50">Panel admin</a>
                @endif
            @else
                <div class="pt-2 flex gap-2">
                    <a href="{{ route('login') }}" class="flex-1 rounded-xl border border-stone-300 py-2 text-center text-sm font-semibold text-stone-800">Masuk</a>
                    <a href="{{ route('register') }}" class="flex-1 rounded-xl bg-stone-900 py-2 text-center text-sm font-semibold text-white">Daftar</a>
                </div>
            @endauth
        </div>
    </header>

    @isset($hero)
        {{ $hero }}
    @endisset

    <main id="konten" class="mx-auto w-full max-w-6xl flex-1 px-4 py-10">
        <x-flash />
        {{ $slot }}
    </main>

    <footer class="bg-stone-900 text-stone-400">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 md:grid-cols-3">
            {{-- Brand --}}
            <div>
                <p class="text-lg font-extrabold text-white">Web Coffee</p>
                <p class="mt-3 max-w-xs text-sm leading-relaxed">Kopi diseduh fresh setiap pesanan. Pesan online, ambil di toko saat masih hangat.</p>
            </div>

            {{-- Jelajahi --}}
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-stone-200">Jelajahi</p>
                <ul class="mt-4 space-y-2 text-sm">
                    <li><a href="{{ route('home') }}#menu" class="hover:text-white">Semua Menu</a></li>
                    <li><a href="{{ route('feedback.index') }}" class="hover:text-white">Ulasan Pelanggan</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-white">Keranjang</a></li>
                    <li><a href="{{ route('orders.index') }}" class="hover:text-white">Pesanan Saya</a></li>
                </ul>
            </div>

            {{-- Toko --}}
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-stone-200">Toko Kami</p>
                <ul class="mt-4 space-y-2 text-sm">
                    <li>Jl. Kopi No. 12, Jakarta</li>
                    <li>Senin - Jumat · 08.00 - 21.00</li>
                    <li>Sabtu - Minggu · 09.00 - 22.00</li>
                    <li>(021) 555-0199</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="mx-auto flex max-w-6xl flex-col gap-1 px-4 py-5 text-sm sm:flex-row sm:items-center sm:justify-between">
                <p class="font-semibold text-stone-200">Web Coffee</p>
                <p>Pesan online, ambil di toko. &copy; {{ date('Y') }}</p>
            </div>
        </div>
    </footer>
    {{-- Floating Toast Notifikasi (AJAX Add-to-Cart / Update Keranjang) --}}
    <div
        x-data="{
            show: false,
            message: '',
            type: 'success',
            timeout: null,
            openToast(detail) {
                this.message = detail.message || '';
                this.type = detail.type || 'success';
                this.show = true;
                clearTimeout(this.timeout);
                this.timeout = setTimeout(() => { this.show = false; }, 2800);
            }
        }"
        @toast.window="openToast($event.detail)"
        x-show="show"
        x-transition
        x-cloak
        role="status"
        style="position: fixed; bottom: 1.25rem; right: 1.25rem; z-index: 60; max-width: 22rem;"
        :class="type === 'error'
            ? 'border-red-200 bg-red-600 text-white'
            : 'border-stone-700 bg-stone-900 text-white'"
        class="flex items-center gap-3 rounded-2xl border px-4 py-3 text-sm font-semibold shadow-2xl"
    >
        <span x-show="type !== 'error'" class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-400 text-xs font-extrabold text-stone-900">&check;</span>
        <span x-show="type === 'error'" class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white text-xs font-extrabold text-red-600">!</span>
        <span x-text="message" class="leading-snug"></span>
    </div>
</body>
</html>