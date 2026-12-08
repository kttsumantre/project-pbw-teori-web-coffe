@php
    $cartItemsPayload = $lines->map(fn ($line) => [
        'id' => $line->product->id,
        'name' => $line->product->name,
        'slug' => $line->product->slug,
        'url' => route('products.show', $line->product->slug),
        'img' => $line->product->displayImageUrl(400),
        'price' => (int) $line->product->price,
        'quantity' => (int) $line->quantity,
        'stock' => (int) $line->product->stock,
        'maxQty' => min((int) $line->product->stock, 99),
        'updateUrl' => route('cart.update', $line->product),
        'deleteUrl' => route('cart.destroy', $line->product),
    ])->values();
@endphp
<x-layouts.shop title="Keranjang">
    <x-checkout-steps :step="1" />

    <div
        x-data="{
            items: @js($cartItemsPayload),
            syncingCount: 0,
            timers: {},
            formatRupiah(value) {
                return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
            },
            get totalItems() {
                return this.items.reduce((sum, item) => sum + (parseInt(item.quantity) || 0), 0);
            },
            get grandTotal() {
                return this.items.reduce((sum, item) => sum + (item.price * (parseInt(item.quantity) || 0)), 0);
            },
            clampQty(item, rawQty) {
                const parsed = parseInt(rawQty);
                if (isNaN(parsed) || parsed < 1) return 1;
                return Math.min(item.maxQty, parsed);
            },
            stepQty(item, delta) {
                const next = this.clampQty(item, (parseInt(item.quantity) || 1) + delta);
                if (next === item.quantity) return;
                item.quantity = next;
                window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: this.totalItems } }));
                this.syncQty(item, true);
            },
            onQtyInput(item) {
                if (item.quantity === '' || item.quantity === null) return;
                const next = this.clampQty(item, item.quantity);
                item.quantity = next;
                window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: this.totalItems } }));
                this.syncQty(item, false);
            },
            onQtyBlur(item) {
                item.quantity = this.clampQty(item, item.quantity);
                window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: this.totalItems } }));
                this.syncQty(item, true);
            },
            syncQty(item, immediate = false) {
                clearTimeout(this.timers[item.id]);
                const delay = immediate ? 0 : 250;
                this.timers[item.id] = setTimeout(async () => {
                    this.syncingCount++;
                    try {
                        const res = await fetch(item.updateUrl, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                            },
                            body: JSON.stringify({ quantity: item.quantity }),
                        });
                        if (res.ok) {
                            const data = await res.json();
                            if (data.quantity >= 1) {
                                item.quantity = data.quantity;
                            }
                            window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: data.total_items } }));
                        }
                    } catch (err) {
                        window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'error', message: 'Gagal menyimpan jumlah pesanan. Coba lagi.' } }));
                    } finally {
                        this.syncingCount = Math.max(0, this.syncingCount - 1);
                    }
                }, delay);
            },
            async removeItem(item) {
                clearTimeout(this.timers[item.id]);
                this.syncingCount++;
                try {
                    const res = await fetch(item.deleteUrl, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        },
                    });
                    if (res.ok) {
                        const data = await res.json();
                        this.items = this.items.filter(i => i.id !== item.id);
                        window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: data.total_items } }));
                        window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', message: data.message } }));
                    }
                } catch (err) {
                    window.location.reload();
                } finally {
                    this.syncingCount = Math.max(0, this.syncingCount - 1);
                }
            }
        }"
    >
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-stone-900 sm:text-3xl">Keranjang Belanja</h1>
                <p x-show="items.length > 0" class="mt-1 text-sm text-stone-500">
                    <span x-text="totalItems"></span> item dipilih &middot; Total harga otomatis diperbarui
                </p>
            </div>

            <form x-show="items.length > 0" method="POST" action="{{ route('cart.clear') }}" onsubmit="return confirm('Kosongkan seluruh isi keranjang?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-stone-200 bg-white px-3 py-1.5 text-xs font-semibold text-stone-600 hover:border-red-200 hover:bg-red-50 hover:text-red-700 transition">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                    <span>Kosongkan Keranjang</span>
                </button>
            </form>
        </div>

        {{-- State Kosong --}}
        <div x-show="items.length === 0" x-cloak class="mt-8 rounded-2xl border border-dashed border-stone-300 bg-white p-12 text-center">
            <div class="mx-auto flex items-center justify-center rounded-2xl bg-amber-50 text-amber-700" style="height: 3.5rem; width: 3.5rem;">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                </svg>
            </div>
            <p class="mt-4 text-lg font-bold text-stone-900">Keranjangmu masih kosong</p>
            <p class="mt-1 text-sm text-stone-500">Pilih kopi atau camilan favorit dari menu kami untuk mulai memesan.</p>
            <x-button :href="route('home').'#menu'" class="mt-5 rounded-xl px-5 py-2.5">Jelajahi Menu</x-button>
        </div>

        {{-- Daftar Item + Ringkasan --}}
        <div x-show="items.length > 0" class="mt-6 grid gap-8 lg:grid-cols-3">
            <div class="space-y-3 lg:col-span-2">
                <template x-for="item in items" :key="item.id">
                    <article class="flex flex-col gap-4 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
                        <a :href="item.url" class="shrink-0">
                            <img :src="item.img" :alt="item.name" class="h-20 w-20 rounded-xl object-cover" style="height: 80px; width: 80px; object-fit: cover;">
                        </a>

                        <div class="min-w-0 flex-1">
                            <a :href="item.url" class="font-bold text-stone-900 hover:text-amber-800 transition" x-text="item.name"></a>
                            <p class="mt-0.5 text-sm tabular-nums text-stone-500">
                                <span x-text="formatRupiah(item.price)"></span> / porsi
                            </p>
                            <p class="mt-1 text-xs text-stone-400">
                                Sisa stok:
                                <span class="font-semibold" :class="item.stock <= 5 ? 'text-amber-700' : 'text-stone-600'" x-text="item.stock"></span>
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 sm:justify-end">
                            {{-- Stepper + Input Otomatis tanpa tombol Ubah --}}
                            <div class="inline-flex items-center rounded-xl border border-stone-200 bg-stone-50 p-1">
                                <button
                                    type="button"
                                    @click="stepQty(item, -1)"
                                    :disabled="item.quantity <= 1"
                                    :aria-label="'Kurangi jumlah ' + item.name"
                                    class="flex h-7 w-7 items-center justify-center rounded-lg text-stone-700 hover:bg-white hover:shadow-sm disabled:opacity-35 transition"
                                >
                                    &minus;
                                </button>

                                <input
                                    type="number"
                                    min="1"
                                    :max="item.maxQty"
                                    x-model="item.quantity"
                                    @input="onQtyInput(item)"
                                    @blur="onQtyBlur(item)"
                                    :aria-label="'Jumlah ' + item.name"
                                    class="border-0 bg-transparent text-center text-sm font-bold tabular-nums text-stone-900 focus:ring-0"
                                    style="width: 3rem; text-align: center; padding: 0;"
                                >

                                <button
                                    type="button"
                                    @click="stepQty(item, 1)"
                                    :disabled="item.quantity >= item.maxQty"
                                    :aria-label="'Tambah jumlah ' + item.name"
                                    class="flex h-7 w-7 items-center justify-center rounded-lg text-stone-700 hover:bg-white hover:shadow-sm disabled:opacity-35 transition"
                                >
                                    +
                                </button>
                            </div>

                            <p class="w-28 text-right text-base font-extrabold tabular-nums text-stone-900"
                               x-text="formatRupiah(item.price * (parseInt(item.quantity) || 0))"></p>

                            <button
                                type="button"
                                @click="removeItem(item)"
                                :title="'Hapus ' + item.name"
                                class="rounded-lg p-2 text-stone-400 hover:bg-red-50 hover:text-red-600 transition"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </article>
                </template>

                <div class="pt-2">
                    <a href="{{ route('home') }}#menu" class="inline-flex items-center gap-1.5 text-sm font-semibold text-amber-800 hover:text-amber-900">
                        <span>&larr; Tambah menu lainnya</span>
                    </a>
                </div>
            </div>

            <aside class="h-fit rounded-2xl border border-stone-200 bg-white p-6 shadow-sm lg:sticky lg:top-24">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-extrabold text-stone-900">Ringkasan Belanja</h2>
                    <span x-show="syncingCount > 0" x-cloak class="text-xs font-medium text-amber-700">Menyimpan...</span>
                </div>

                <dl class="mt-4 space-y-2.5 text-sm">
                    <div class="flex justify-between text-stone-600">
                        <dt>Total item</dt>
                        <dd class="font-semibold text-stone-900"><span x-text="totalItems"></span> porsi</dd>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <dt>Subtotal menu</dt>
                        <dd class="font-semibold tabular-nums text-stone-900" x-text="formatRupiah(grandTotal)"></dd>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <dt>Biaya layanan</dt>
                        <dd class="font-semibold text-emerald-700">Gratis</dd>
                    </div>
                    <div class="flex items-baseline justify-between border-t border-stone-200 pt-3">
                        <dt class="font-bold text-stone-900">Total Bayar</dt>
                        <dd class="text-xl font-extrabold tabular-nums text-stone-900" x-text="formatRupiah(grandTotal)"></dd>
                    </div>
                </dl>

                <a
                    href="{{ route('checkout.create') }}"
                    :class="syncingCount > 0 ? 'pointer-events-none opacity-50' : ''"
                    class="mt-6 inline-flex w-full items-center justify-center rounded-xl bg-amber-700 px-4 py-3 text-sm font-bold text-white hover:bg-amber-800 transition"
                >
                    Lanjut ke Checkout &rarr;
                </a>

                @guest
                    <p class="mt-3 text-center text-xs text-stone-500">Kamu akan diminta masuk atau daftar dulu sebelum checkout.</p>
                @endguest

                <div class="mt-5 rounded-xl bg-stone-50 p-3 text-xs text-stone-600">
                    Mendukung pembayaran <span class="font-semibold text-stone-800">QRIS</span>, <span class="font-semibold text-stone-800">Transfer VA</span>, dan <span class="font-semibold text-stone-800">Bayar di Tempat</span>.
                </div>
            </aside>
        </div>
    </div>
</x-layouts.shop>
