@use('App\Enums\PaymentMethod')
<x-layouts.shop :title="'Pembayaran '.$order->order_code">
    <x-checkout-steps :step="3" />

    <div
        class="grid gap-8 lg:grid-cols-5"
        x-data="{
            expiresAt: {{ $gateway['expires_at']->timestamp * 1000 }},
            remaining: '',
            expired: {{ $gateway['is_expired'] ? 'true' : 'false' }},
            processing: false,
            copied: false,
            init() {
                this.tick();
                setInterval(() => this.tick(), 1000);
            },
            tick() {
                const diff = Math.max(0, Math.floor((this.expiresAt - Date.now()) / 1000));
                if (diff <= 0) {
                    this.expired = true;
                    this.remaining = '00:00';
                    return;
                }
                const m = String(Math.floor(diff / 60)).padStart(2, '0');
                const s = String(diff % 60).padStart(2, '0');
                this.remaining = m + ':' + s;
            },
            copyText(text) {
                navigator.clipboard?.writeText(text);
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            }
        }"
    >
        <section class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm lg:col-span-3">
            <div class="flex flex-wrap items-center justify-between gap-4 bg-stone-900 px-6 py-5 text-white">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-amber-400">Web Coffee Pay &middot; Payment Gateway</p>
                    <h1 class="mt-1 text-xl font-extrabold">{{ $order->payment_method->label() }}</h1>
                </div>
                <div class="text-right">
                    <p class="text-[11px] uppercase tracking-wider text-stone-400">Batas Waktu</p>
                    <p class="mt-0.5 font-mono text-lg font-extrabold" :class="expired ? 'text-red-400' : 'text-amber-400'" x-text="remaining">--:--</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-stone-200 bg-stone-50 px-6 py-4">
                <div>
                    <p class="text-xs font-medium text-stone-500">Total Tagihan</p>
                    <p class="text-2xl font-extrabold tabular-nums text-stone-900"><x-money :value="$order->total" /></p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-stone-500">Kode Pesanan</p>
                    <p class="font-mono text-sm font-bold text-stone-900">{{ $order->order_code }}</p>
                    <p class="font-mono text-[11px] text-stone-400">Ref: {{ $gateway['reference'] }}</p>
                </div>
            </div>

            <div class="p-6">
                @if ($order->payment_method === PaymentMethod::Qris)
                    <div class="mx-auto max-w-sm rounded-2xl border border-stone-200 bg-white p-5 text-center shadow-sm">
                        <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                            <span class="rounded bg-stone-900 px-2.5 py-1 text-xs font-extrabold tracking-widest text-white">QRIS</span>
                            <span class="text-[11px] font-semibold text-stone-500">GPN &middot; Standar Nasional</span>
                        </div>

                        <p class="mt-3 text-sm font-extrabold tracking-wide text-stone-900">{{ $gateway['merchant_name'] }}</p>
                        <p class="font-mono text-[11px] text-stone-400">NMID: {{ $gateway['nmid'] }}</p>

                        <div class="mx-auto my-4 h-60 w-60 rounded-2xl border border-stone-200 bg-white p-2 shadow-inner">
                            {!! $gateway['qr_svg'] !!}
                        </div>

                        <p class="text-xs text-stone-500">
                            Scan QR menggunakan <span class="font-semibold text-stone-700">GoPay, OVO, DANA, ShopeePay, BCA Mobile, Livin', atau BRImo</span>.
                        </p>
                    </div>
                @else
                    <div class="rounded-2xl border border-stone-200 bg-stone-50 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">{{ $gateway['bank_name'] }}</p>
                        <div class="mt-2 flex flex-wrap items-center justify-between gap-3">
                            <p class="font-mono text-2xl font-extrabold tracking-wider text-stone-900">{{ $gateway['va_number'] }}</p>
                            <button
                                type="button"
                                @click="copyText('{{ str_replace(' ', '', $gateway['va_number']) }}')"
                                class="rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-xs font-bold text-stone-800 hover:bg-stone-100 transition"
                            >
                                <span x-show="!copied">Salin VA</span>
                                <span x-show="copied" x-cloak class="text-emerald-700">Tersalin!</span>
                            </button>
                        </div>
                        <p class="mt-3 text-xs text-stone-500">
                            Transfer tepat sejumlah <strong class="text-stone-900"><x-money :value="$order->total" /></strong> ke nomor Virtual Account di atas.
                        </p>
                    </div>
                @endif

                <div class="mt-6 rounded-xl border border-amber-200/80 bg-amber-50/70 p-4 text-xs text-amber-950">
                    <p class="font-bold">Mode Simulasi Payment Gateway</p>
                    <p class="mt-1 leading-relaxed text-amber-900/90">
                        Untuk keperluan demo tugas, klik tombol <strong>Simulasi Bayar Sekarang</strong> di bawah untuk mensimulasikan pembayaran sukses &amp; mengubah status pesanan otomatis menjadi <strong>Sudah dibayar</strong>.
                    </p>
                </div>

                <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <form
                        method="POST"
                        action="{{ route('payments.confirm', $order->order_code) }}"
                        class="flex-1"
                        @submit="processing = true"
                    >
                        @csrf
                        <button
                            type="submit"
                            :disabled="processing"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-sm hover:bg-emerald-700 disabled:opacity-60 transition"
                        >
                            <svg x-show="processing" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span x-text="processing ? 'Memverifikasi pembayaran...' : 'Simulasi Bayar Sekarang'">Simulasi Bayar Sekarang</span>
                        </button>
                    </form>

                    <form
                        method="POST"
                        action="{{ route('payments.cancel', $order->order_code) }}"
                        onsubmit="return confirm('Batalkan pesanan ini? Stok produk akan dikembalikan.')"
                    >
                        @csrf
                        <button
                            type="submit"
                            class="w-full rounded-xl border border-red-200 bg-white px-5 py-3 text-sm font-semibold text-red-700 hover:bg-red-50 transition sm:w-auto"
                        >
                            Batalkan Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <aside class="h-fit space-y-5 lg:col-span-2">
            <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-extrabold text-stone-900">Detail Pesanan</h2>
                    <x-status-badge :status="$order->status" />
                </div>

                <ul class="mt-4 divide-y divide-stone-100 text-sm">
                    @foreach ($order->items as $item)
                        <li class="flex justify-between gap-3 py-2.5">
                            <div>
                                <p class="font-semibold text-stone-900">{{ $item->product_name }}</p>
                                <p class="text-xs text-stone-500">{{ $item->quantity }} &times; <x-money :value="$item->price" /></p>
                            </div>
                            <span class="font-semibold tabular-nums text-stone-900"><x-money :value="$item->subtotal" /></span>
                        </li>
                    @endforeach
                </ul>

                <dl class="mt-4 space-y-2 border-t border-stone-200 pt-4 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-stone-500">Pemesan</dt>
                        <dd class="font-semibold text-stone-900">{{ $order->customer_name }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-stone-500">Telepon</dt>
                        <dd class="text-stone-700">{{ $order->customer_phone }}</dd>
                    </div>
                    @if ($order->notes)
                        <div class="pt-1">
                            <dt class="text-stone-500">Catatan</dt>
                            <dd class="mt-0.5 text-stone-800">{{ $order->notes }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <a href="{{ route('orders.show', $order->order_code) }}" class="block text-center text-sm font-semibold text-stone-500 hover:text-stone-900">
                Bayar nanti &middot; Lihat halaman pesanan
            </a>
        </aside>
    </div>
</x-layouts.shop>
