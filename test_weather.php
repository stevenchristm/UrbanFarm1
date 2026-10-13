<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$key = config('services.openweather.key');
echo "Key: " . $key . "\n";
$res = Illuminate\Support\Facades\Http::get('https://api.openweathermap.org/data/2.5/weather', [
    'q' => 'Malang',
    'appid' => $key,
    'units' => 'metric',
    'lang' => 'id'
]);
echo "Status: " . $res->status() . "\n";
echo "Body: " . $res->body() . "\n";
