<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case PRESENT = 'present';
    case ABSENT = 'absent';
    case LATE = 'late';
    case LEAVE = 'leave';
    case SICK = 'sick';

    public function label(): string
    {
        return match ($this) {
            self::PRESENT => 'Hadir',
            self::ABSENT => 'Absen',
            self::LATE => 'Terlambat',
            self::LEAVE => 'Cuti',
            self::SICK => 'Sakit',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PRESENT => 'success',
            self::ABSENT => 'danger',
            self::LATE => 'warning',
            self::LEAVE => 'info',
            self::SICK => 'secondary',
        };
    }
}
