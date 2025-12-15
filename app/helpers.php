<?php

if (!function_exists('format_currency')) {
    /**
     * Format a number as Bolivianos currency
     *
     * @param float $amount
     * @param int $decimals
     * @return string
     */
    function format_currency($amount, $decimals = 2)
    {
        return 'Bs ' . number_format($amount, $decimals, ',', '.');
    }
}
