<x-layouts.shop title="Menu">
<x-slot:hero>
    <section class="relative overflow-hidden bg-stone-950 text-stone-100">
        <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=1800&auto=format&fit=crop" alt="" aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-35 scale-105">
        <div class="absolute inset-0 bg-gradient-to-r from-stone-950 via-stone-950/90 to-stone-950/75" aria-hidden="true"></div>

        <div class="relative mx-auto grid max-w-6xl gap-10 px-4 py-14 md:grid-cols-12 md:items-center md:py-20">
            <!-- Kolom Kiri Hero -->
            <div class="md:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full border border-amber-500/30 bg-amber-500/10 px-3.5 py-1 text-xs font-semibold uppercase tracking-widest text-amber-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                    <span>Web Coffee — Jakarta</span>
                </div>

                @auth
                    <p class="mt-4 text-sm font-medium text-amber-200/90">
                        Halo, <span class="font-bold text-white">{{ auth()->user()->name }}</span>! Mau ngopi apa hari ini?
                    </p>
                @endauth

                <h1 class="mt-3 text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">
                    Pesan sekarang,<br>
                    <span class="text-amber-400">ambil saat masih hangat.</span>
                </h1>
                <p class="mt-5 max-w-lg text-base leading-relaxed text-stone-300">
                    Pilih kopi dan camilan favoritmu dari rumah, lalu ambil di toko begitu pesananmu siap. Gak perlu antre.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <x-button variant="light" href="#menu" class="rounded-xl px-6 py-3 text-sm font-bold shadow-lg shadow-black/25">
                        Lihat menu
                    </x-button>
                    <a href="{{ route('feedback.index') }}" class="inline-flex items-center rounded-xl border border-stone-600/80 bg-white/5 px-5 py-3 text-sm font-semibold text-stone-100 hover:bg-white/10 transition">
                        Baca masukan pelanggan
                    </a>
                </div>

                <!-- Info Singkat Toko -->
                <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-white/10 pt-5 text-xs sm:text-sm text-stone-300">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Buka hari ini · 08.00 – 21.00
                    </span>
                    <span>📍 Jl. Kopi No. 12, Jakarta</span>
                </div>
            </div>

            <!-- Kolom Kanan Hero: Baru di Bar -->
            <div class="md:col-span-5">
                <div class="rounded-3xl border border-white/15 bg-stone-900/80 p-6 shadow-2xl backdrop-blur-md md:p-7">
                    <div class="flex items-center justify-between border-b border-white/10 pb-4">
                        <div>
                            <h2 class="text-lg font-bold text-white">Baru di bar</h2>
                            <p class="text-xs text-stone-400">Rekomendasi segar minggu ini</p>
                        </div>
                        <span class="rounded-full bg-amber-500/15 px-3 py-1 text-xs font-semibold text-amber-300">
                            Fresh Brew
                        </span>
                    </div>

                    @if ($featured->isEmpty())
                        <p class="mt-5 text-sm text-stone-400">Menu belum tersedia. Silakan cek lagi nanti.</p>
                    @else
                        <ul class="mt-5 space-y-3.5">
                            @foreach ($featured as $item)
                                <li class="group flex items-baseline gap-3">
                                    <a href="{{ route('products.show', $item->slug) }}" class="font-medium text-stone-100 group-hover:text-amber-400 transition">
                                        {{ $item->name }}
                                    </a>
                                    <span class="flex-1 border-b border-dotted border-stone-700 group-hover:border-amber-500/50 transition" aria-hidden="true"></span>
                                    <span class="shrink-0 tabular-nums font-bold text-amber-400">
                                        <x-money :value="$item->price" />
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <a href="#menu" class="mt-6 inline-flex w-full items-center justify-center rounded-xl border border-white/15 bg-white/5 py-2.5 text-sm font-semibold text-white hover:bg-white/10 transition">
                        Lihat semua menu →
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-slot:hero>

    <!-- Bagian Daftar Menu -->
    <section id="menu" class="scroll-mt-24">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-amber-800">Pilihan Kami</p>
                <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight text-stone-900">Daftar Menu</h2>
            </div>

            <!-- Form Pencarian -->
            <form method="GET" action="{{ route('home') }}#menu" class="flex w-full gap-2 sm:w-auto">
                @if ($activeCategory)
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                @endif
                <label for="q" class="sr-only">Cari menu</label>
                <div class="relative flex-1 sm:w-72">
                    <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Cari kopi atau camilan..."
                           class="w-full rounded-xl border-stone-300 bg-white pl-3.5 pr-3 py-2 text-sm text-stone-900 shadow-sm focus:border-amber-700 focus:ring-amber-700">
                </div>
                <x-button variant="ghost" class="rounded-xl px-4">Cari</x-button>
            </form>
        </div>

        <!-- Tab Kategori Bergaya Pill -->
        <nav class="mt-6 flex gap-2.5 overflow-x-auto pb-2 text-sm" aria-label="Kategori menu">
            <a href="{{ route('home', ['q' => $search ?: null]) }}#menu"
               @class([
                   'whitespace-nowrap rounded-full px-4 py-2 font-semibold transition',
                   'bg-stone-900 text-white shadow-sm' => ! $activeCategory,
                   'bg-white text-stone-600 border border-stone-200 hover:border-stone-300 hover:text-stone-900' => $activeCategory,
               ])>Semua</a>

            @foreach ($categories as $category)
                <a href="{{ route('home', ['category' => $category->slug, 'q' => $search ?: null]) }}#menu"
                   @class([
                       'whitespace-nowrap rounded-full px-4 py-2 font-semibold transition',
                       'bg-stone-900 text-white shadow-sm' => $activeCategory === $category->slug,
                       'bg-white text-stone-600 border border-stone-200 hover:border-stone-300 hover:text-stone-900' => $activeCategory !== $category->slug,
                   ])>{{ $category->name }}</a>
            @endforeach
        </nav>

        @if ($products->isEmpty())
            <div class="mt-8 rounded-2xl border border-dashed border-stone-300 bg-white p-12 text-center">
                <p class="text-base font-bold text-stone-900">Tidak ada menu yang cocok.</p>
                <p class="mt-1 text-sm text-stone-600">Coba kata kunci lain, atau tampilkan semua kategori.</p>
                <x-button variant="ghost" :href="route('home').'#menu'" class="mt-5 rounded-xl">Tampilkan semua menu</x-button>
            </div>
        @else
            <div class="mt-7 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <div class="mt-10">{{ $products->links() }}</div>
        @endif
    </section>

    <!-- Bagian Ulasan Pelanggan -->
    @if ($latestFeedback->isNotEmpty())
        <section class="mt-20 border-t border-stone-200 pt-12">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-amber-800">Testimoni</p>
                    <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight text-stone-900">Kata pelanggan</h2>
                </div>
                <a href="{{ route('feedback.index') }}" class="text-sm font-semibold text-amber-800 hover:text-amber-950 hover:underline">
                    Lihat semua masukan →
                </a>
            </div>

            <div class="mt-7 grid gap-6 md:grid-cols-3">
                @foreach ($latestFeedback as $item)
                    <figure class="flex flex-col justify-between rounded-2xl border border-stone-200/80 bg-white p-6 shadow-sm">
                        <div>
                            <x-stars :rating="$item->rating" />
                            <blockquote class="mt-3 text-sm leading-relaxed text-stone-700">“{{ $item->message }}”</blockquote>
                        </div>
                        <figcaption class="mt-5 flex items-center gap-3 border-t border-stone-100 pt-4">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-amber-100 text-xs font-bold uppercase text-amber-900">
                                {{ mb_substr($item->name, 0, 1) }}
                            </span>
                            <span class="text-sm font-bold text-stone-900">{{ $item->name }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.shop>