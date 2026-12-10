@props(['product'])
@php
    $name = strtolower($product->name);
    $img = $product->displayImageUrl(800);
    $emoji = str_contains($name, 'croissant') || str_contains($name, 'kentang') ? '🥐' : '☕';
@endphp
<article
    class="group flex flex-col overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm transition hover:shadow-lg hover:-translate-y-1"
    x-data="{
        adding: false,
        added: false,
        async addToCart(event) {
            if (this.adding) return;
            this.adding = true;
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
                setTimeout(() => { this.added = false; }, 1200);
            } catch (err) {
                form.submit();
            } finally {
                this.adding = false;
            }
        }
    }"
>
    <a href="{{ route('products.show', $product->slug) }}" class="relative block overflow-hidden bg-stone-100" style="height: 192px; display: block;">
        <img src="{{ $img }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover transition group-hover:scale-105" style="height: 192px; width: 100%; object-fit: cover; display: block;">
        <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold text-stone-800">{{ $product->category?->name ?? 'Lainnya' }}</span>
        <span class="absolute right-3 top-3 rounded-full bg-white/90 px-2 py-1 text-sm">{{ $emoji }}</span>
    </a>

    <div class="flex flex-1 flex-col p-4">
        <a href="{{ route('products.show', $product->slug) }}" class="block flex-1">
            <h3 class="text-base font-bold text-stone-900 group-hover:text-amber-800 transition">
                {{ $product->name }}
            </h3>
            <p class="mt-1 line-clamp-2 text-sm text-stone-500">
                {{ $product->description ?? 'Dibuat fresh, disajikan hangat untuk nemenin hari kamu.' }}
            </p>
            <span class="mt-2 inline-block text-xs font-semibold text-amber-800 hover:underline">
                Lihat detail &rarr;
            </span>
        </a>

        <div class="mt-auto flex items-center justify-between gap-3 pt-4">
            <span class="text-lg font-extrabold tabular-nums text-stone-900"><x-money :value="$product->price" /></span>

            @if ($product->stock > 0)
                <form method="POST" action="{{ route('cart.store', $product) }}" @submit.prevent="addToCart($event)">
                    @csrf
                    <x-button type="submit" x-bind:disabled="adding" class="px-4 py-2">
                        <span x-show="!adding && !added">+ Tambah</span>
                        <span x-show="adding" x-cloak>...</span>
                        <span x-show="added && !adding" x-cloak>&check; Masuk</span>
                    </x-button>
                </form>
            @else
                <span class="rounded-full bg-red-50 px-3 py-1 text-sm font-medium text-red-700">Habis</span>
            @endif
        </div>
    </div>
</article>
