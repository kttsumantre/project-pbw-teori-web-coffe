<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Order;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PaymentService
{
    public const EXPIRY_MINUTES = 15;

    /**
     * Siapkan metadata transaksi untuk halaman payment gateway.
     *
     * @return array<string, mixed>
     */
    public function gatewayPayload(Order $order): array
    {
        $reference = $order->payment_reference
            ?? 'PAY-'.strtoupper($order->payment_method->value).'-'.str_replace('WC-', '', $order->order_code);

        $expiresAt = $order->payment_expires_at
            ?? $order->created_at->copy()->addMinutes(self::EXPIRY_MINUTES);

        // Nomor VA deterministik & aman untuk PHP 32-bit maupun 64-bit
        $unsignedHash = sprintf('%u', crc32($order->order_code));
        $vaDigits = str_pad(substr($unsignedHash, 0, 10), 10, '0', STR_PAD_LEFT);
        $vaNumber = '8808 '.substr($vaDigits, 0, 4).' '.substr($vaDigits, 4, 4).' '.substr($vaDigits, 8, 2);

        $qrisString = sprintf(
            '00020101021226580014ID.WEBCOFFEE.WWW0118936009140000000010215%s5303360540%d5802ID5910WEB COFFEE6007JAKARTA6218%s6304ABCD',
            $reference,
            $order->total,
            $order->order_code
        );

        return [
            'reference' => $reference,
            'expires_at' => $expiresAt,
            'is_expired' => $order->status === OrderStatus::Pending && now()->greaterThan($expiresAt),
            'va_number' => $vaNumber,
            'bank_name' => 'Bank Mandiri / BCA Virtual Account (Simulasi)',
            'merchant_name' => 'WEB COFFEE JAKARTA',
            'nmid' => 'ID102604524210033',
            'qris_string' => $qrisString,
            'qr_svg' => $this->generateQrSvg($qrisString),
        ];
    }

    /**
     * Simulasi callback/webhook berhasil dari payment gateway.
     */
    public function confirmPayment(Order $order): Order
    {
        if ($order->status === OrderStatus::Paid || $order->status === OrderStatus::Completed) {
            return $order;
        }

        if ($order->status === OrderStatus::Cancelled) {
            throw new DomainException('Pesanan sudah dibatalkan sehingga tidak dapat dibayar.');
        }

        return DB::transaction(function () use ($order) {
            $payload = ['status' => OrderStatus::Paid];

            if (Schema::hasColumn('orders', 'paid_at')) {
                $payload['paid_at'] = now();
            }

            if (Schema::hasColumn('orders', 'payment_reference') && ! $order->payment_reference) {
                $payload['payment_reference'] = $this->generateReference($order->payment_method);
            }

            $order->update($payload);

            return $order->refresh();
        });
    }

    public function generateReference(PaymentMethod $method): string
    {
        return 'PAY-'.strtoupper($method->value).'-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
    }

    /**
     * Generate SVG QR Code 25x25 deterministik dengan finder, timing, dan alignment pattern standar.
     */
    private function generateQrSvg(string $seed): string
    {
        $size = 25;
        $matrix = array_fill(0, $size, array_fill(0, $size, false));
        $reserved = array_fill(0, $size, array_fill(0, $size, false));

        // 1. Tiga Finder Pattern (kiri atas, kanan atas, kiri bawah)
        $drawFinder = function (int $startRow, int $startCol) use (&$matrix, &$reserved, $size): void {
            for ($r = -1; $r <= 7; $r++) {
                for ($c = -1; $c <= 7; $c++) {
                    $nr = $startRow + $r;
                    $nc = $startCol + $c;
                    if ($nr < 0 || $nr >= $size || $nc < 0 || $nc >= $size) {
                        continue;
                    }
                    $reserved[$nr][$nc] = true;
                    $inOuter = ($r === 0 || $r === 6 || $c === 0 || $c === 6) && $r >= 0 && $r <= 6 && $c >= 0 && $c <= 6;
                    $inInner = ($r >= 2 && $r <= 4 && $c >= 2 && $c <= 4);
                    $matrix[$nr][$nc] = $inOuter || $inInner;
                }
            }
        };

        $drawFinder(0, 0);
        $drawFinder(0, $size - 7);
        $drawFinder($size - 7, 0);

        // 2. Alignment Pattern (posisi standar 18,18 untuk versi 2 / 25x25)
        for ($r = -2; $r <= 2; $r++) {
            for ($c = -2; $c <= 2; $c++) {
                $nr = 18 + $r;
                $nc = 18 + $c;
                $reserved[$nr][$nc] = true;
                $matrix[$nr][$nc] = (abs($r) === 2 || abs($c) === 2 || ($r === 0 && $c === 0));
            }
        }

        // 3. Timing Pattern (baris 6 & kolom 6)
        for ($i = 8; $i < $size - 8; $i++) {
            $reserved[6][$i] = true;
            $reserved[$i][6] = true;
            $matrix[6][$i] = ($i % 2 === 0);
            $matrix[$i][6] = ($i % 2 === 0);
        }

        // 4. Area tengah dikosongkan untuk badge QR
        for ($r = 10; $r <= 14; $r++) {
            for ($c = 10; $c <= 14; $c++) {
                $reserved[$r][$c] = true;
                $matrix[$r][$c] = false;
            }
        }

        // 5. Isi modul data secara deterministik berdasarkan hash SHA-256 dari payload
        $bits = '';
        for ($round = 0; $round < 4; $round++) {
            $hash = hash('sha256', $seed.'#'.$round, true);
            for ($i = 0; $i < strlen($hash); $i++) {
                $bits .= str_pad(decbin(ord($hash[$i])), 8, '0', STR_PAD_LEFT);
            }
        }

        $bitIndex = 0;
        $bitLen = strlen($bits);
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if (! $reserved[$r][$c]) {
                    $matrix[$r][$c] = $bits[$bitIndex % $bitLen] === '1';
                    $bitIndex++;
                }
            }
        }

        // Render SVG
        $cell = 10;
        $quiet = 2;
        $viewBox = ($size + $quiet * 2) * $cell;
        $rects = '';

        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if ($matrix[$r][$c]) {
                    $x = ($c + $quiet) * $cell;
                    $y = ($r + $quiet) * $cell;
                    $rects .= "<rect x=\"{$x}\" y=\"{$y}\" width=\"{$cell}\" height=\"{$cell}\" rx=\"1.5\" fill=\"#1c1917\" />";
                }
            }
        }

        $centerX = ($size / 2 + $quiet) * $cell;
        $centerY = ($size / 2 + $quiet) * $cell;

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$viewBox} {$viewBox}" class="h-full w-full" role="img" aria-label="Kode QRIS Pembayaran">
    <rect width="{$viewBox}" height="{$viewBox}" rx="14" fill="#ffffff" />
    {$rects}
    <rect x="{$centerX}" y="{$centerY}" width="44" height="44" transform="translate(-22,-22)" rx="10" fill="#ffffff" stroke="#e7e5e4" stroke-width="2" />
    <rect x="{$centerX}" y="{$centerY}" width="34" height="34" transform="translate(-17,-17)" rx="7" fill="#1c1917" />
    <text x="{$centerX}" y="{$centerY}" dy="4.5" text-anchor="middle" fill="#fbbf24" font-family="ui-sans-serif, system-ui, sans-serif" font-size="11" font-weight="800">QR</text>
</svg>
SVG;
    }
}
