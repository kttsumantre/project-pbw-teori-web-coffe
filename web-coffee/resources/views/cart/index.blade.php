@php
    $totalItems = $lines->sum(fn ($line) => $line->quantity);
@endphp
<x-layouts.shop title="Keranjang">
    <x-checkout-steps :step="1" />

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-stone-900 sm:text-3xl">Keranjang Belanja</h1>
            @if ($lines->isNotEmpty())
                <p class="mt-1 text-sm text-stone-500">{{ $totalItems }} item dipilih &middot; Siap lanjut ke checkout</p>
            @endif
        </div>

        @if ($lines->isNotEmpty())
            <form method="POST" action="{{ route('cart.clear') }}" onsubmit="return confirm('Kosongkan seluruh isi keranjang?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs font-semibold text-stone-600 hover:border-red-200 hover:bg-red-50 hover:text-red-700 transition">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                    <span>Kosongkan Keranjang</span>
                </button>
            </form>
        @endif
    </div>

    @if ($lines->isEmpty())
        <div class="mt-8 rounded-2xl border border-dashed border-stone-300 bg-white p-12 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-50 text-amber-700">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                </svg>
            </div>
            <p class="mt-4 text-lg font-bold text-stone-900">Keranjangmu masih kosong</p>
            <p class="mt-1 text-sm text-stone-500">Pilih kopi atau camilan favorit dari menu kami untuk mulai memesan.</p>
            <x-button :href="route('home').'#menu'" class="mt-5 rounded-xl px-5 py-2.5">Jelajahi Menu</x-button>
        </div>
    @else
        <div class="mt-6 grid gap-8 lg:grid-cols-3">
            <div class="space-y-3 lg:col-span-2">
                @foreach ($lines as $line)
                    @php
                        $name = strtolower($line->product->name);
                        $img = $line->product->image
                            ? $line->product->image_url
                            : match(true) {
                                str_contains($name, 'cappuccino') => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?w=400&q=80',
                                str_contains($name, 'espresso') => 'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?w=400&q=80',
                                str_contains($name, 'cold brew') => 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?w=400&q=80',
                                str_contains($name, 'coklat') => 'https://images.unsplash.com/photo-1517578239113-b03992dcdd25?w=400&q=80',
                                str_contains($name, 'croissant') => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&q=80',
                                str_contains($name, 'kentang') => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=400&q=80',
                                str_contains($name, 'tubruk') => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&q=80',
                                str_contains($name, 'susu') => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&q=80',
                                default => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=400&q=80',
                            };
                        $maxQty = min($line->product->stock, 99);
                    @endphp
                    <article class="flex flex-col gap-4 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
                        <img src="{{ $img }}" alt="{{ $line->product->name }}" class="h-20 w-20 shrink-0 rounded-xl object-cover">

                        <div class="min-w-0 flex-1">
                            <a href="{{ route('products.show', $line->product->slug) }}" class="font-bold text-stone-900 hover:text-amber-800 transition">
                                {{ $line->product->name }}
                            </a>
                            <p class="mt-0.5 text-sm tabular-nums text-stone-500">
                                <x-money :value="$line->product->price" /> / porsi
                            </p>
                            <p class="mt-1 text-xs text-stone-400">
                                Sisa stok: <span class="font-semibold {{ $line->product->stock <= 5 ? 'text-amber-700' : 'text-stone-600' }}">{{ $line->product->stock }}</span>
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 sm:justify-end">
                            <div class="inline-flex items-center rounded-xl border border-stone-200 bg-stone-50 p-1">
                                <form method="POST" action="{{ route('cart.update', $line->product) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="quantity" value="{{ max(1, $line->quantity - 1) }}">
                                    <button type="submit" @disabled($line->quantity <= 1)
                                            aria-label="Kurangi jumlah {{ $line->product->name }}"
                                            class="flex h-7 w-7 items-center justify-center rounded-lg text-stone-700 hover:bg-white hover:shadow-sm disabled:opacity-35 transition">
                                        &minus;
                                    </button>
                                </form>

                                <span class="w-9 text-center text-sm font-bold tabular-nums text-stone-900">{{ $line->quantity }}</span>

                                <form method="POST" action="{{ route('cart.update', $line->product) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="quantity" value="{{ min($maxQty, $line->quantity + 1) }}">
                                    <button type="submit" @disabled($line->quantity >= $maxQty)
                                            aria-label="Tambah jumlah {{ $line->product->name }}"
                                            class="flex h-7 w-7 items-center justify-center rounded-lg text-stone-700 hover:bg-white hover:shadow-sm disabled:opacity-35 transition">
                                        +
                                    </button>
                                </form>
                            </div>

                            <p class="w-28 text-right text-base font-extrabold tabular-nums text-stone-900">
                                <x-money :value="$line->subtotal()" />
                            </p>

                            <form method="POST" action="{{ route('cart.destroy', $line->product) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus {{ $line->product->name }}"
                                        class="rounded-lg p-2 text-stone-400 hover:bg-red-50 hover:text-red-600 transition">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach

                <div class="pt-2">
                    <a href="{{ route('home') }}#menu" class="inline-flex items-center gap-1.5 text-sm font-semibold text-amber-800 hover:text-amber-900">
                        <span>&larr; Tambah menu lainnya</span>
                    </a>
                </div>
            </div>

            <aside class="h-fit rounded-2xl border border-stone-200 bg-white p-6 shadow-sm lg:sticky lg:top-24">
                <h2 class="text-base font-extrabold text-stone-900">Ringkasan Belanja</h2>

                <dl class="mt-4 space-y-2.5 text-sm">
                    <div class="flex justify-between text-stone-600">
                        <dt>Total item</dt>
                        <dd class="font-semibold text-stone-900">{{ $totalItems }} porsi</dd>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <dt>Subtotal menu</dt>
                        <dd class="font-semibold tabular-nums text-stone-900"><x-money :value="$total" /></dd>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <dt>Biaya layanan</dt>
                        <dd class="font-semibold text-emerald-700">Gratis</dd>
                    </div>
                    <div class="flex items-baseline justify-between border-t border-stone-200 pt-3">
                        <dt class="font-bold text-stone-900">Total Bayar</dt>
                        <dd class="text-xl font-extrabold tabular-nums text-stone-900"><x-money :value="$total" /></dd>
                    </div>
                </dl>

                <x-button :href="route('checkout.create')" class="mt-6 w-full rounded-xl py-3 text-sm font-bold">
                    Lanjut ke Checkout &rarr;
                </x-button>

                @guest
                    <p class="mt-3 text-center text-xs text-stone-500">Kamu akan diminta masuk atau daftar dulu sebelum checkout.</p>
                @endguest

                <div class="mt-5 rounded-xl bg-stone-50 p-3 text-xs text-stone-600">
                    Mendukung pembayaran <span class="font-semibold text-stone-800">QRIS</span>, <span class="font-semibold text-stone-800">Transfer VA</span>, dan <span class="font-semibold text-stone-800">Bayar di Tempat</span>.
                </div>
            </aside>
        </div>
    @endif
</x-layouts.shop>
