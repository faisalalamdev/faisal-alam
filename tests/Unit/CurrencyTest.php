<?php

use App\Services\Currency;

it('groups taka amounts the Bangladeshi way', function (int $amount, string $expected) {
    expect(Currency::group($amount))->toBe($expected);
})->with([
    [0, '0'],
    [950, '950'],
    [12000, '12,000'],
    [120000, '1,20,000'],
    [12500000, '1,25,00,000'],
    [-65000, '-65,000'],
]);
