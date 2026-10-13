<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$weatherKey = config('services.openweather.key');
echo "Key: " . $weatherKey . "\n";
try {
    $weatherResponse = Illuminate\Support\Facades\Http::timeout(5)->get("https://api.openweathermap.org/data/2.5/weather?q=Malang&appid={$weatherKey}&units=metric&lang=id");
    
    if ($weatherResponse->successful()) {
        echo "SUCCESS: " . $weatherResponse->body() . "\n";
    } else {
        echo "NOT SUCCESSFUL: " . $weatherResponse->status() . " - " . $weatherResponse->body() . "\n";
    }
} catch (\Exception $e) {
    echo "EXCEPTION: " . $e->getMessage() . "\n";
}
