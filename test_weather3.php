<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$weatherKey = config('services.openweather.key');
$start = microtime(true);
$weatherResponse = Illuminate\Support\Facades\Http::timeout(5)->get("https://api.openweathermap.org/data/2.5/weather?q=Malang&appid={$weatherKey}&units=metric&lang=id");
$end = microtime(true);
echo "Time: " . ($end - $start) . " seconds\n";
echo "Success: " . ($weatherResponse->successful() ? 'Yes' : 'No') . "\n";
