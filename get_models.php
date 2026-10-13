<?php
$env = file_get_contents(__DIR__ . '/.env');
preg_match('/GROQ_API_KEY=(.*)/', $env, $matches);
$key = trim($matches[1]);

$ch = curl_init('https://api.groq.com/openai/v1/models');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $key"
]);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
if (isset($data['data'])) {
    foreach ($data['data'] as $model) {
        echo $model['id'] . "\n";
    }
} else {
    echo "Error: $response";
}
