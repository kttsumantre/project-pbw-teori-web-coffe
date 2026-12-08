<x-layouts.admin title="Ringkasan">
    <!-- Banner Sapaan Admin -->
    <div class="mb-6 flex flex-col justify-between gap-4 rounded-2xl bg-stone-900 p-6 text-white shadow-sm sm:flex-row sm:items-center">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-amber-400">
                Web Coffee • Dashboard Admin
            </p>
            <h2 class="mt-1 text-xl sm:text-2xl font-bold">
                Halo, {{ auth()->user()->name }}!
            </h2>
            <p class="mt-1 text-sm text-stone-300">
                Pantau pesanan masuk, stok menu, dan performa penjualan hari ini.
            </p>
        </div>

        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-amber-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-amber-500 transition">
                <span>+ Tambah Menu</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/20 transition">
                <span>Kelola Pesanan</span>
            </a>
        </div>
    </div>

    <!-- 4 Kartu Statistik Utama -->
    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Pesanan Hari Ini -->
        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <dt class="text-sm font-medium text-stone-500">Pesanan hari ini</dt>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-stone-100 text-stone-700">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                    </svg>
                </span>
            </div>
            <dd class="mt-3 text-3xl font-extrabold tabular-nums text-stone-900">{{ $stats['orders_today'] }}</dd>
            <p class="mt-1 text-xs text-stone-400">Transaksi masuk hari ini</p>
        </div>

        <!-- Pendapatan Hari Ini -->
        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <dt class="text-sm font-medium text-stone-500">Pendapatan hari ini</dt>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
            </div>
            <dd class="mt-3 text-3xl font-extrabold tabular-nums text-stone-900">
                <x-money :value="$stats['revenue_today']" />
            </dd>
            <p class="mt-1 text-xs text-stone-400">Total omzet hari ini</p>
        </div>

        <!-- Menunggu Diproses -->
        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <dt class="text-sm font-medium text-stone-500">Menunggu diproses</dt>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
            </div>
            <dd class="mt-3 text-3xl font-extrabold tabular-nums text-stone-900">{{ $stats['pending_orders'] }}</dd>
            <p class="mt-1 text-xs text-stone-400">Perlu segera disiapkan</p>
        </div>

        <!-- Menu Aktif -->
        <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <dt class="text-sm font-medium text-stone-500">Menu aktif</dt>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100/70 text-amber-900">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                    </svg>
                </span>
            </div>
            <dd class="mt-3 text-3xl font-extrabold tabular-nums text-stone-900">{{ $stats['active_products'] }}</dd>
            <p class="mt-1 text-xs text-stone-400">Tampil di katalog toko</p>
        </div>
    </dl>

    <!-- Menu Terlaris & Stok Menipis -->
    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <!-- Menu Terlaris -->
        <section class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between border-b border-stone-100 pb-4">
                <div>
                    <h2 class="text-base font-bold text-stone-900">Menu terlaris</h2>
                    <p class="text-xs text-stone-500">Produk dengan penjualan tertinggi</p>
                </div>
                <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-900">Top Menu</span>
            </div>

            @if ($stats['best_sellers']->isEmpty())
                <div class="py-8 text-center">
                    <p class="text-sm text-stone-500">Belum ada penjualan. Angka ini muncul setelah pesanan pertama masuk.</p>
                </div>
            @else
                <ol class="mt-4 divide-y divide-stone-100 text-sm">
                    @foreach ($stats['best_sellers'] as $index => $row)
                        <li class="flex items-center justify-between gap-3 py-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <span @class([
                                    'flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-bold',
                                    'bg-amber-600 text-white' => $index === 0,
                                    'bg-stone-200 text-stone-800' => $index === 1,
                                    'bg-stone-100 text-stone-600' => $index >= 2,
                                ])>
                                    {{ $index + 1 }}
                                </span>
                                <span class="truncate font-medium text-stone-800">{{ $row->product_name }}</span>
                            </div>
                            <span class="shrink-0 rounded-lg bg-stone-100 px-2.5 py-1 text-xs font-semibold tabular-nums text-stone-700">
                                {{ $row->total_qty }} terjual
                            </span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>

        <!-- Stok Menipis -->
        <section class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between border-b border-stone-100 pb-4">
                <div>
                    <h2 class="text-base font-bold text-stone-900">Stok menipis</h2>
                    <p class="text-xs text-stone-500">Perlu segera diisi ulang</p>
                </div>
                <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-amber-800 hover:underline">
                    Kelola stok →
                </a>
            </div>

            @if ($stats['low_stock']->isEmpty())
                <div class="py-8 text-center">
                    <p class="text-sm font-medium text-emerald-700">Semua menu aktif stoknya masih aman.</p>
                </div>
            @else
                <ul class="mt-4 divide-y divide-stone-100 text-sm">
                    @foreach ($stats['low_stock'] as $product)
                        <li class="flex items-center justify-between gap-3 py-3">
                            <a href="{{ route('admin.products.edit', $product) }}" class="truncate font-medium text-stone-800 hover:text-amber-800 hover:underline">
                                {{ $product->name }}
                            </a>
                            <span @class([
                                'shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold tabular-nums',
                                'bg-red-100 text-red-700' => $product->stock === 0,
                                'bg-amber-100 text-amber-800' => $product->stock > 0,
                            ])>
                                {{ $product->stock === 0 ? 'Habis' : 'Sisa '.$product->stock }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <!-- Tabel Pesanan Terbaru -->
    <section class="mt-6 rounded-2xl border border-stone-200/80 bg-white shadow-sm overflow-hidden">
        <div class="flex items-center justify-between border-b border-stone-100 px-6 py-4">
            <div>
                <h2 class="text-base font-bold text-stone-900">Pesanan terbaru</h2>
                <p class="text-xs text-stone-500">Daftar transaksi pelanggan terakhir</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="rounded-xl bg-stone-100 px-3.5 py-2 text-xs font-semibold text-stone-800 hover:bg-stone-200 transition">
                Semua pesanan →
            </a>
        </div>

        @if ($stats['recent_orders']->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm text-stone-500">Belum ada pesanan masuk.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">
                        <tr>
                            <th class="px-6 py-3.5">Kode Pesanan</th>
                            <th class="px-6 py-3.5">Pelanggan</th>
                            <th class="px-6 py-3.5">Waktu</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Total</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 bg-white">
                        @foreach ($stats['recent_orders'] as $order)
                            <tr class="hover:bg-stone-50/80 transition">
                                <td class="whitespace-nowrap px-6 py-4 font-bold text-stone-900">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="hover:text-amber-800 hover:underline">
                                        {{ $order->order_code }}
                                    </a>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-stone-700">{{ $order->customer_name }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-stone-500">{{ $order->created_at->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('d M Y, H:i') }} WIB</td>
                                <td class="whitespace-nowrap px-6 py-4"><x-status-badge :status="$order->status" /></td>
                                <td class="whitespace-nowrap px-6 py-4 text-right font-semibold tabular-nums text-stone-900">
                                    <x-money :value="$order->total" />
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-semibold text-amber-800 hover:text-amber-950 hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-layouts.admin>