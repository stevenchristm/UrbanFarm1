<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Testing Dashboard Weather Logic ===\n";
$weatherKey = config('services.openweather.key');

$defaultWeather = [
    'temp' => 28, 
    'desc' => 'Partly cloudy', 
    'humidity' => 68, 
    'wind' => 6,
    'icon' => '02d'
];

$weather = $defaultWeather;

try {
    $weatherResponse = Illuminate\Support\Facades\Http::timeout(5)->get("https://api.openweathermap.org/data/2.5/weather?q=Malang&appid={$weatherKey}&units=metric&lang=id");
    echo "Response status: " . $weatherResponse->status() . "\n";
    
    if ($weatherResponse->successful()) {
        $wData = $weatherResponse->json();
        $weather = [
            'temp' => round($wData['main']['temp']),
            'desc' => ucfirst($wData['weather'][0]['description']),
            'humidity' => $wData['main']['humidity'],
            'wind' => round($wData['wind']['speed'] * 3.6),
            'icon' => $wData['weather'][0]['icon']
        ];
        echo "SUCCESS! Weather data:\n";
        print_r($weather);
    } else {
        echo "NOT SUCCESSFUL (but not exception)\n";
        echo "Body: " . $weatherResponse->body() . "\n";
    }
} catch (\Exception $e) {
    echo "EXCEPTION: " . $e->getMessage() . "\n";
    echo "Using default weather.\n";
}

echo "\nFinal weather used:\n";
print_r($weather);
