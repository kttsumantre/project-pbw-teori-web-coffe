<x-layouts.shop title="Checkout">
    <x-checkout-steps :step="2" />

    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-stone-900 sm:text-3xl">Checkout Pesanan</h1>
        <p class="mt-1 text-sm text-stone-500">Lengkapi data pemesan dan pilih metode pembayaran yang diinginkan.</p>
    </div>

    <div class="mt-6 grid gap-8 lg:grid-cols-5" x-data="{ method: @js(old('payment_method', 'qris')) }">
        <form method="POST" action="{{ route('checkout.store') }}" class="space-y-6 lg:col-span-3">
            @csrf

            <section class="space-y-4 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="text-base font-bold text-stone-900">1. Data Pemesan</h2>

                <x-field label="Nama pemesan" name="customer_name">
                    <x-input name="customer_name" :value="auth()->user()->name" required />
                </x-field>

                <x-field label="Nomor telepon / WhatsApp" name="customer_phone" hint="Kami hubungi lewat nomor ini saat pesananmu sudah siap diambil.">
                    <x-input name="customer_phone" type="tel" :value="auth()->user()->phone" placeholder="08xxxxxxxxxx" required />
                </x-field>

                <x-field label="Catatan untuk barista (opsional)" name="notes">
                    <x-textarea name="notes" rows="2" placeholder="Contoh: less sugar, es terpisah, ambil jam 10.00" />
                </x-field>
            </section>

            <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-stone-900">2. Metode Pembayaran</h2>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Koneksi Aman</span>
                </div>

                <div class="mt-4 space-y-3">
                    @foreach ($paymentMethods as $method)
                        <label
                            @click="method = '{{ $method->value }}'"
                            :class="method === '{{ $method->value }}'
                                ? 'border-amber-700 bg-amber-50/50 ring-2 ring-amber-700/20'
                                : 'border-stone-200 bg-white hover:border-stone-300'"
                            class="flex cursor-pointer items-start gap-3.5 rounded-xl border p-4 transition"
                        >
                            <input
                                type="radio"
                                name="payment_method"
                                value="{{ $method->value }}"
                                x-model="method"
                                class="mt-1 text-amber-700 focus:ring-amber-700"
                            >
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-stone-900">{{ $method->label() }}</span>
                                    <span class="rounded-full bg-stone-100 px-2 py-0.5 text-[11px] font-semibold text-stone-700">
                                        {{ $method->badge() }}
                                    </span>
                                </div>
                                <p class="mt-1 text-xs leading-relaxed text-stone-500">{{ $method->description() }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
                <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />

                <div class="mt-4 rounded-xl border border-stone-200 bg-stone-50 px-4 py-3 text-xs text-stone-600">
                    <template x-if="method === 'qris'">
                        <p><strong class="text-stone-900">QRIS Instan:</strong> Setelah klik tombol di bawah, kode QRIS unik akan langsung ditampilkan di halaman Payment Gateway.</p>
                    </template>
                    <template x-if="method === 'transfer'">
                        <p><strong class="text-stone-900">Virtual Account:</strong> Nomor VA otomatis akan muncul di halaman berikutnya untuk konfirmasi pembayaran.</p>
                    </template>
                    <template x-if="method === 'cash'">
                        <p><strong class="text-stone-900">Bayar di Tempat:</strong> Pesanan langsung masuk ke antrean kasir. Tunjukkan kode pesanan saat pengambilan.</p>
                    </template>
                </div>
            </section>

            <div class="flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('cart.index') }}" class="text-sm font-semibold text-stone-600 hover:text-stone-900">
                    &larr; Kembali ke Keranjang
                </a>
                <x-button class="rounded-xl px-6 py-3 text-sm font-bold">
                    <span x-text="method === 'cash' ? 'Buat Pesanan Sekarang' : 'Lanjut ke Pembayaran →'">Lanjut ke Pembayaran &rarr;</span>
                </x-button>
            </div>
        </form>

        <aside class="h-fit rounded-2xl border border-stone-200 bg-white p-6 shadow-sm lg:sticky lg:top-24 lg:col-span-2">
            <h2 class="text-base font-extrabold text-stone-900">Ringkasan Pesanan</h2>

            <ul class="mt-4 divide-y divide-stone-100 text-sm">
                @foreach ($lines as $line)
                    <li class="flex items-start justify-between gap-4 py-2.5">
                        <div>
                            <p class="font-semibold text-stone-900">{{ $line->product->name }}</p>
                            <p class="text-xs text-stone-500">{{ $line->quantity }} &times; <x-money :value="$line->product->price" /></p>
                        </div>
                        <span class="font-semibold tabular-nums text-stone-900"><x-money :value="$line->subtotal()" /></span>
                    </li>
                @endforeach
            </ul>

            <dl class="mt-4 space-y-2 border-t border-stone-200 pt-4 text-sm">
                <div class="flex justify-between text-stone-600">
                    <dt>Subtotal</dt>
                    <dd class="tabular-nums"><x-money :value="$total" /></dd>
                </div>
                <div class="flex justify-between text-stone-600">
                    <dt>Biaya Payment Gateway</dt>
                    <dd class="font-semibold text-emerald-700">Rp 0</dd>
                </div>
                <div class="flex items-baseline justify-between border-t border-stone-100 pt-3">
                    <dt class="font-bold text-stone-900">Total Pembayaran</dt>
                    <dd class="text-xl font-extrabold tabular-nums text-stone-900"><x-money :value="$total" /></dd>
                </div>
            </dl>
        </aside>
    </div>
</x-layouts.shop>
