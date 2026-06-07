<?php

use Hekmatinasser\Verta\Verta;
use Carbon\Carbon;

// app/helpers.php

if (!function_exists('getPersianMonthName')) {
    function getPersianMonthName($month)
    {
        $months = [
            1 => 'فروردین',
            2 => 'اردیبهشت',
            3 => 'خرداد',
            4 => 'تیر',
            5 => 'مرداد',
            6 => 'شهریور',
            7 => 'مهر',
            8 => 'آبان',
            9 => 'آذر',
            10 => 'دی',
            11 => 'بهمن',
            12 => 'اسفند'
        ];

        return $months[$month] ?? 'نامشخص';
    }
}

if (!function_exists('getCurrentPersianYear')) {
    function getCurrentPersianYear()
    {
        return Verta::now()->format('Y');
    }
}

if (!function_exists('getCurrentPersianMonth')) {
    function getCurrentPersianMonth()
    {
        return Verta::now()->format('n');
    }
}

if (!function_exists('getPersianMonthRange')) {


    function getPersianMonthRange($year, $month)
    {
        // ایجاد تاریخ شروع ماه شمسی
        $startJalali = Verta::createJalali($year, $month, 1, 0, 0, 0);

        // محاسبه پایان ماه شمسی
        $endJalali = (clone $startJalali)->endMonth();

        // تبدیل به میلادی
        $startGregorian = $startJalali->datetime();
        $endGregorian = $endJalali->datetime();

        return [
            'start' => Carbon::instance($startGregorian),
            'end' => Carbon::instance($endGregorian)->endOfDay(),
            'start_jalali' => $startJalali->format('Y-m-d'),
            'end_jalali' => $endJalali->format('Y-m-d')
        ];
    }
}

if (!function_exists('convertToPersian')) {
    function convertToPersian($carbonDate)
    {
        return Verta::instance($carbonDate);
    }
}

if (!function_exists('getPersianDate')) {
    function getPersianDate($carbonDate = null)
    {
        if (!$carbonDate) {
            $carbonDate = Carbon::now();
        }
        return Verta::instance($carbonDate);
    }
}

if (!function_exists('normalizePersianDigits')) {
    function normalizePersianDigits(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return strtr($value, [
            '۰' => '0',
            '۱' => '1',
            '۲' => '2',
            '۳' => '3',
            '۴' => '4',
            '۵' => '5',
            '۶' => '6',
            '۷' => '7',
            '۸' => '8',
            '۹' => '9',
            '٠' => '0',
            '١' => '1',
            '٢' => '2',
            '٣' => '3',
            '٤' => '4',
            '٥' => '5',
            '٦' => '6',
            '٧' => '7',
            '٨' => '8',
            '٩' => '9',
        ]);
    }
}

if (!function_exists('jalaliToGregorianDate')) {
    function jalaliToGregorianDate(?string $value): ?string
    {
        $value = trim((string) normalizePersianDigits($value));

        if ($value === '') {
            return null;
        }

        try {
            $normalized = str_replace('/', '-', $value);

            return Carbon::instance(Verta::parse($normalized)->datetime())->format('Y-m-d');
        } catch (Throwable) {
            return null;
        }
    }
}

if (!function_exists('gregorianToJalaliDate')) {
    function gregorianToJalaliDate($value): string
    {
        if (!$value) {
            return '';
        }

        try {
            return Verta::instance($value)->format('Y/m/d');
        } catch (Throwable) {
            return '';
        }
    }
}

if (!function_exists('todayJalaliDate')) {
    function todayJalaliDate(): string
    {
        return Verta::now()->format('Y/m/d');
    }
}

if (!function_exists('jalaliDateInputValue')) {
    function jalaliDateInputValue($value = null, $fallback = null): string
    {
        $value = trim((string) normalizePersianDigits($value));

        if ($value === '') {
            return gregorianToJalaliDate($fallback);
        }

        $normalized = str_replace('-', '/', $value);
        $year = (int) substr($normalized, 0, 4);

        if ($year >= 1700) {
            return gregorianToJalaliDate($value);
        }

        return $normalized;
    }
}
