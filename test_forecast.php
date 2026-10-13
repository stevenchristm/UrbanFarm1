<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$weatherKey = config('services.openweather.key');
$weatherUrl = "https://api.openweathermap.org/data/2.5/forecast?q=Malang&appid={$weatherKey}&units=metric&lang=id";
$responseWeather = Illuminate\Support\Facades\Http::get($weatherUrl);
echo "Status: " . $responseWeather->status() . "\n";
echo "Body: " . substr($responseWeather->body(), 0, 500) . "...\n";
