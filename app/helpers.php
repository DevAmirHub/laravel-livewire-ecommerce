<?php

if (! function_exists('format_price')) {
    function format_price(float|int|string|null $amount): string
    {
        if ($amount === null || $amount === '') {
            return '—';
        }

        return number_format((float) $amount, 0, '.', ',').' '.__('shop.currency');
    }
}
