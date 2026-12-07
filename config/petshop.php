<?php

return [
    'wa_number' => env('PETSHOP_WA_NUMBER', '6281515382222'),
    'weight_big' => (float) env('PETSHOP_WEIGHT_BIG', 2),
    'weight_extra_from' => (float) env('PETSHOP_WEIGHT_EXTRA_FROM', 5),
    'weight_extra_fee' => (int) env('PETSHOP_WEIGHT_EXTRA_FEE', 10000),
];
