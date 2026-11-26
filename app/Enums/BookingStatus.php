<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Pending = 'pending';
    case Approved = 'disetujui';
    case Rejected = 'ditolak';
    case CancellationPending = 'pending_batal';
    case Cancelled = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu persetujuan',
            self::Approved => 'Disetujui',
            self::Rejected => 'Ditolak',
            self::CancellationPending => 'Menunggu pembatalan',
            self::Cancelled => 'Dibatalkan',
        };
    }
}
