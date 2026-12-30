<?php

namespace App\Helpers;

use App\Enums\Gender;
use App\Enums\UserRole;
use Illuminate\Support\Facades\Log;

class Common
{
    public static function dateFormat(string $date, string $format = 'dd mmmm yyyy'): string
    {
        $time = strtotime($date);
        $day = date('d', $time);
        $dayName = self::dayFormat((int) date('N', $time));
        $mmmm = self::monthFormat((int) date('n', $time));
        $mmm = self::monthFormat((int) date('n', $time), 'mmm');
        $mm = date('m', $time);
        $yyyy = date('Y', $time);
        $yy = date('y', $time);
        $hh = date('H', $time);
        $ii = date('i', $time);

        $search = ['day', 'dd', 'mmmm', 'mmm', 'mm', 'yyyy', 'yy', 'hh', 'ii'];
        $replace = [$dayName, $day, $mmmm, $mmm, $mm, $yyyy, $yy, $hh, $ii];

        return str_replace($search, $replace, $format);
    }

    public static function monthFormat(int $month, string $format = 'mmmm'): string
    {
        $fm = match ($format) {
            'mmm' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            'romawi' => ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'],
            default => ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
        };

        return $fm[$month - 1];
    }

    public static function dayFormat(int $day, string $format = 'dddd'): string
    {
        $fd = match ($format) {
            'ddd' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            default => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jum\'at', 'Sabtu', 'Minggu'],
        };

        return $fd[$day - 1];
    }

    /**
     * @return array<int|string, string>
     */
    public static function option(string $request): array
    {
        $opt = [
            'status_active' => [
                '1' => __('label.active'),
                '0' => __('label.inactive'),
            ],
            'gender' => [
                Gender::Male->value => __('label.male'),
                Gender::Female->value => __('label.female'),
            ],
            'role' => [
                UserRole::Admin->value => __('label.admin'),
                UserRole::Staff->value => __('label.staff'),
            ],
        ];

        return $opt[$request] ?? [];
    }

    public static function moneyFormat(int|float $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    public static function logFailed(string $message, \Throwable $exception): void
    {
        Log::error($message, [
            'error' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
        ]);
    }
}
