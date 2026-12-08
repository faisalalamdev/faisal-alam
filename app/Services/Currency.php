<?php

namespace App\Services;

/**
 * Formats money in the site currency (Bangladeshi Taka, ৳).
 *
 * Amounts are grouped the way they are written in Bangladesh: the last three digits,
 * then groups of two (৳1,20,000 rather than ৳120,000).
 */
class Currency
{
    /**
     * The currency code, e.g. "BDT".
     */
    public static function code(): string
    {
        return (string) config('app.currency.code', 'BDT');
    }

    /**
     * The currency symbol, e.g. "৳".
     */
    public static function symbol(): string
    {
        return (string) config('app.currency.symbol', '৳');
    }

    /**
     * "৳28,000" — whole taka, no decimals.
     */
    public static function format(int|float|string|null $amount): string
    {
        return self::symbol().self::group((int) round((float) $amount));
    }

    /**
     * Digits grouped in the Bangladeshi (lakh / crore) style: 1250000 → "12,50,000".
     */
    public static function group(int $amount): string
    {
        $sign = $amount < 0 ? '-' : '';
        $digits = (string) abs($amount);

        if (strlen($digits) <= 3) {
            return $sign.$digits;
        }

        $lastThree = substr($digits, -3);
        $rest = substr($digits, 0, -3);
        $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);

        return $sign.$rest.','.$lastThree;
    }
}
