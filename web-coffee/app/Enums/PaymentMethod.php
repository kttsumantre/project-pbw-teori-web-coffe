<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Qris = 'qris';
    case Transfer = 'transfer';
    case Cash = 'cash';

    public function label(): string
    {
        return match ($this) {
            self::Qris => 'QRIS',
            self::Transfer => 'Transfer Bank (VA)',
            self::Cash => 'Bayar di tempat',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Qris => 'Scan QR dari GoPay, OVO, DANA, ShopeePay, atau m-Banking. Verifikasi instan.',
            self::Transfer => 'Transfer ke nomor Virtual Account Web Coffee (simulasi gateway).',
            self::Cash => 'Bayar tunai atau EDC langsung di kasir saat mengambil pesanan.',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Qris => 'Instan',
            self::Transfer => 'Otomatis',
            self::Cash => 'Di Kasir',
        };
    }

    public function requiresGateway(): bool
    {
        return $this !== self::Cash;
    }
}
