<x-layouts.shop :title="'Pesanan '.$order->order_code">
    <a href="{{ route('orders.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">&larr; Semua pesanan</a>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-extrabold text-stone-900">{{ $order->order_code }}</h1>
                <x-status-badge :status="$order->status" />
            </div>
            <p class="mt-1 text-sm text-stone-500">Dibuat {{ $order->created_at->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('d F Y, H:i') }} WIB</p>
        </div>

        @if ($order->needsOnlinePayment())
            <x-button :href="route('payments.show', $order->order_code)" class="rounded-xl px-5 py-2.5">
                Lanjutkan Pembayaran ({{ $order->payment_method->label() }}) &rarr;
            </x-button>
        @endif
    </div>

    @if ($order->needsOnlinePayment())
        <div class="mt-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-950">
            <div>
                <p class="font-bold">Menunggu Pembayaran</p>
                <p class="mt-0.5 text-amber-900/80">Selesaikan pembayaran melalui {{ $order->payment_method->label() }} agar pesananmu segera diproses barista.</p>
            </div>
            <a href="{{ route('payments.show', $order->order_code) }}" class="rounded-xl bg-amber-700 px-4 py-2 text-xs font-bold text-white hover:bg-amber-800 transition">
                Buka Halaman QR / Bayar
            </a>
        </div>
    @endif

    <div class="mt-8 grid gap-10 lg:grid-cols-3">
        <div class="overflow-x-auto rounded-2xl border border-stone-200 bg-white lg:col-span-2">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-100 text-left text-stone-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">Menu</th>
                        <th class="px-4 py-3 text-right font-medium">Harga</th>
                        <th class="px-4 py-3 text-right font-medium">Jumlah</th>
                        <th class="px-4 py-3 text-right font-medium">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="px-4 py-3 font-medium text-stone-900">{{ $item->product_name }}</td>
                            <td class="px-4 py-3 text-right tabular-nums"><x-money :value="$item->price" /></td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ $item->quantity }}</td>
                            <td class="px-4 py-3 text-right tabular-nums"><x-money :value="$item->subtotal" /></td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t border-stone-200">
                        <th colspan="3" class="px-4 py-3 text-right font-medium text-stone-600">Total</th>
                        <td class="px-4 py-3 text-right text-base font-extrabold tabular-nums text-stone-900"><x-money :value="$order->total" /></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <dl class="h-fit space-y-4 rounded-2xl border border-stone-200 bg-white p-6 text-sm">
            <div>
                <dt class="text-stone-500">Pemesan</dt>
                <dd class="font-semibold text-stone-900">{{ $order->customer_name }}</dd>
                <dd class="text-stone-600">{{ $order->customer_phone }}</dd>
            </div>
            <div>
                <dt class="text-stone-500">Pembayaran</dt>
                <dd class="font-semibold text-stone-900">{{ $order->payment_method->label() }}</dd>
                @if ($order->payment_reference)
                    <dd class="mt-0.5 font-mono text-xs text-stone-500">Ref: {{ $order->payment_reference }}</dd>
                @endif
                @if ($order->paid_at)
                    <dd class="mt-1 inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                        Lunas &middot; {{ $order->paid_at->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('d M Y, H:i') }} WIB
                    </dd>
                @endif
            </div>
            @if ($order->notes)
                <div>
                    <dt class="text-stone-500">Catatan</dt>
                    <dd class="text-stone-900">{{ $order->notes }}</dd>
                </div>
            @endif
        </dl>
    </div>
</x-layouts.shop>
