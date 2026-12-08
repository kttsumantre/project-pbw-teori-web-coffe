@props(['step' => 1])
@php
    $steps = [
        1 => ['label' => 'Keranjang', 'route' => route('cart.index')],
        2 => ['label' => 'Checkout', 'route' => route('checkout.create')],
        3 => ['label' => 'Pembayaran', 'route' => null],
    ];
@endphp

<nav aria-label="Tahapan pesanan" class="mb-8">
    <ol class="flex items-center gap-2 sm:gap-4">
        @foreach ($steps as $num => $item)
            @php
                $isDone = $num < $step;
                $isCurrent = $num === $step;
            @endphp
            <li class="flex items-center gap-2 sm:gap-3 {{ ! $loop->last ? 'flex-1' : '' }}">
                <div class="flex items-center gap-2">
                    <span @class([
                        'flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-bold transition',
                        'bg-emerald-600 text-white' => $isDone,
                        'bg-stone-900 text-amber-400 ring-4 ring-amber-500/20' => $isCurrent,
                        'border border-stone-300 bg-white text-stone-400' => ! $isDone && ! $isCurrent,
                    ])>
                        @if ($isDone)
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        @else
                            {{ $num }}
                        @endif
                    </span>

                    @if ($isDone && $item['route'])
                        <a href="{{ $item['route'] }}" class="text-xs font-semibold text-stone-700 hover:text-amber-800 sm:text-sm">
                            {{ $item['label'] }}
                        </a>
                    @else
                        <span @class([
                            'text-xs sm:text-sm',
                            'font-bold text-stone-900' => $isCurrent,
                            'font-medium text-stone-400' => ! $isCurrent,
                        ])>
                            {{ $item['label'] }}
                        </span>
                    @endif
                </div>

                @if (! $loop->last)
                    <div @class([
                        'h-0.5 flex-1 rounded-full',
                        'bg-emerald-500' => $isDone,
                        'bg-stone-200' => ! $isDone,
                    ])></div>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
