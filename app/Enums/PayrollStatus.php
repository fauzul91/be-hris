<?php

namespace App\Enums;

enum PayrollStatus: string
{
    case DRAFT = 'draft';
    case CALCULATED = 'calculated';
    case APPROVED = 'approved';
    case PAID = 'paid';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draf',
            self::CALCULATED => 'Dihitung',
            self::APPROVED => 'Disetujui',
            self::PAID => 'Dibayarkan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::DRAFT => 'gray',
            self::CALCULATED => 'blue',
            self::APPROVED => 'green',
            self::PAID => 'success',
        };
    }
}
