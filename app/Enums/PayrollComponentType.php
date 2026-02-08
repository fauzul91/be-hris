<?php

namespace App\Enums;

enum PayrollComponentType: string
{
    case EARNING = 'earning';
    case DEDUCTION = 'deduction';

    public function label(): string
    {
        return match ($this) {
            self::EARNING => 'Penghasilan',
            self::DEDUCTION => 'Potongan',
        };
    }
}
