<?php

use Illuminate\Support\Facades\Schema;

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Update currency_symbol and decimal_point
settings()->set([
    'currency_symbol' => 'Rp ',
    'decimal_point' => 0
]);

echo "Settings updated successfully: currency_symbol=Rp , decimal_point=0\n";
