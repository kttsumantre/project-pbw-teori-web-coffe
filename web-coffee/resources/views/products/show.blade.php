@php
    $img = $product->displayImageUrl(900);
    $maxQty = max(1, min($product->stock, 99));
@endphp
<x-layouts.shop :title="$product->name">
    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-sm text-stone-500">
        <a href="{{ route('home') }}#menu" class="font-medium hover:text-stone-900 transition">&larr; Semua Menu</a>
        @if ($product->category)
            <span>/</span>
            <a href="{{ route('home', ['category' => $product->category->slug]) }}#menu" class="hover:text-stone-900 transition">
                {{ $product->category->name }}
            </a>
        @endif
        <span>/</span>
        <span class="font-semibold text-stone-800">{{ $product->name }}</span>
    </nav>

    {{-- Kartu Detail Menu --}}
    <section class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
        <div class="grid md:grid-cols-2">
            {{-- Foto Produk --}}
            <div class="relative bg-stone-100" style="min-height: 320px;">
                <img src="{{ $img }}" alt="{{ $product->name }}"
                     class="h-full w-full object-cover"
                     style="height: 100%; min-height: 320px; max-height: 480px; width: 100%; object-fit: cover; display: block;">
                <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-xs font-bold text-stone-800 shadow-sm">
                    {{ $product->category?->name ?? 'Menu Pilihan' }}
                </span>
            </div>

            {{-- Informasi & Deskripsi Lengkap --}}
            <div
                class="flex flex-col justify-between p-6 sm:p-8"
                x-data="{
                    qty: 1,
                    maxQty: {{ $maxQty }},
                    loading: false,
                    added: false,
                    async submitCart(event) {
                        if (this.loading) return;
                        this.loading = true;
                        const form = event.target;
                        try {
                            const res = await fetch(form.action, {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                },
                                body: new FormData(form),
                            });
                            const data = await res.json();
                            if (!res.ok) {
                                window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'error', message: data.message || 'Gagal menambah ke keranjang.' } }));
                                return;
                            }
                            this.added = true;
                            window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: data.cart_count } }));
                            window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', message: data.message } }));
                            setTimeout(() => { this.added = false; }, 1400);
                        } catch (e) {
                            form.submit();
                        } finally {
                            this.loading = false;
                        }
                    }
                }"
            >
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($product->stock > 0)
                            <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-900">
                                Tersedia &middot; Sisa {{ $product->stock }} porsi
                            </span>
                        @else
                            <span class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-700">
                                Stok Habis
                            </span>
                        @endif
                    </div>

                    <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-stone-900 sm:text-3xl">
                        {{ $product->name }}
                    </h1>

                    <p class="mt-3 text-2xl font-extrabold tabular-nums text-amber-800">
                        <x-money :value="$product->price" />
                        <span class="text-sm font-medium text-stone-500">/ porsi</span>
                    </p>

                    <div class="mt-6 border-t border-stone-100 pt-5">
                        <h2 class="text-xs font-bold uppercase tracking-widest text-stone-400">Deskripsi Menu</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-stone-700 sm:text-base">
                            {{ $product->description ?: 'Dibuat fresh setiap pesanan dari bahan pilihan untuk menemani harimu.' }}
                        </p>
                    </div>
                </div>

                {{-- Form Tambah ke Keranjang --}}
                <div class="mt-8 border-t border-stone-100 pt-6">
                    @if ($product->stock > 0)
                        <form method="POST" action="{{ route('cart.store', $product) }}" @submit.prevent="submitCart($event)" class="space-y-4">
                            @csrf
                            <div class="flex flex-wrap items-center gap-4">
                                <div>
                                    <label for="detail-qty" class="block text-xs font-semibold text-stone-500">Jumlah Pesanan</label>
                                    <div class="mt-1 inline-flex items-center rounded-xl border border-stone-200 bg-stone-50 p-1">
                                        <button type="button" @click="qty = Math.max(1, qty - 1)" :disabled="qty <= 1"
                                                class="flex h-8 w-8 items-center justify-center rounded-lg text-stone-700 hover:bg-white hover:shadow-sm disabled:opacity-35 transition">
                                            &minus;
                                        </button>
                                        <input id="detail-qty" type="number" name="quantity" x-model.number="qty"
                                               min="1" max="{{ $maxQty }}"
                                               @change="qty = Math.min(maxQty, Math.max(1, parseInt(qty) || 1))"
                                               class="w-12 border-0 bg-transparent text-center text-sm font-bold tabular-nums text-stone-900 focus:ring-0"
                                               style="width: 3rem; text-align: center;">
                                        <button type="button" @click="qty = Math.min(maxQty, qty + 1)" :disabled="qty >= maxQty"
                                                class="flex h-8 w-8 items-center justify-center rounded-lg text-stone-700 hover:bg-white hover:shadow-sm disabled:opacity-35 transition">
                                            +
                                        </button>
                                    </div>
                                </div>

                                <div class="flex-1 text-right">
                                    <p class="text-xs font-medium text-stone-500">Subtotal</p>
                                    <p class="text-lg font-extrabold tabular-nums text-stone-900"
                                       x-text="'Rp ' + ({{ (int) $product->price }} * (parseInt(qty) || 1)).toLocaleString('id-ID')">
                                        <x-money :value="$product->price" />
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-3">
                                <x-button type="submit" x-bind:disabled="loading" class="flex-1 rounded-xl px-5 py-3 text-sm font-bold">
                                    <span x-show="!loading && !added">+ Tambah ke Keranjang</span>
                                    <span x-show="loading" x-cloak>Menambahkan...</span>
                                    <span x-show="added && !loading" x-cloak>&check; Masuk Keranjang</span>
                                </x-button>
                                <x-button variant="ghost" :href="route('cart.index')" class="rounded-xl px-5 py-3 text-sm font-semibold">
                                    Lihat Keranjang
                                </x-button>
                            </div>
                        </form>
                    @else
                        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                            Maaf, stok menu ini sedang habis. Silakan pilih menu favorit lainnya di bawah.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Rekomendasi Menu Lainnya --}}
    @if ($relatedProducts->isNotEmpty())
        <section class="mt-12">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-amber-800">Rekomendasi</p>
                    <h2 class="mt-1 text-xl font-extrabold text-stone-900 sm:text-2xl">Menu Lainnya</h2>
                </div>
                <a href="{{ route('home') }}#menu" class="text-sm font-semibold text-amber-800 hover:underline">
                    Lihat semua &rarr;
                </a>
            </div>

            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($relatedProducts as $item)
                    <x-product-card :product="$item" />
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.shop>
