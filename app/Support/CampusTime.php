<?php

namespace App\Support;

use DateTimeInterface;
use Illuminate\Support\Carbon;

class CampusTime
{
    public const ZONE = 'Asia/Jakarta';

    public static function fromLocal(string $value): Carbon
    {
        return Carbon::parse($value, self::ZONE)->utc();
    }

    public static function dayStart(int $offset = 0): Carbon
    {
        return today(self::ZONE)->addDays($offset)->utc();
    }

    public static function display(DateTimeInterface $date, string $format = 'd/m/Y H:i'): string
    {
        return Carbon::instance($date)->setTimezone(self::ZONE)->format($format);
    }
}
