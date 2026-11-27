<?php

namespace App\Support;

use Carbon\Carbon;
use DateTimeInterface;

class Format
{
    /**
     * Format angka dengan pemisah ribuan Indonesia.
     */
    public static function number(
        int|float|string|null $value,
        int $decimals = 0
    ): string {
        if ($value === null || $value === '') {
            return '-';
        }

        return number_format((float) $value, $decimals, ',', '.');
    }

    /**
     * Format tanggal Indonesia.
     */
    public static function date(
        DateTimeInterface|string|null $value
    ): string {
        if ($value === null || $value === '') {
            return '-';
        }

        return Carbon::parse($value)
            ->locale('id')
            ->translatedFormat('j F Y');
    }

    /**
     * Format tanggal dan waktu Indonesia.
     */
    public static function dateTime(
        DateTimeInterface|string|null $value
    ): string {
        if ($value === null || $value === '') {
            return '-';
        }

        return Carbon::parse($value)
            ->timezone(config('app.timezone'))
            ->locale('id')
            ->translatedFormat('j F Y, H:i') . ' WIB';
    }
}
