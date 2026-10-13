<?php
$env = file_get_contents(__DIR__ . '/.env');
preg_match('/GROQ_API_KEY=(.*)/', $env, $matches);
$key = trim($matches[1]);

$ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $key",
    "Content-Type: application/json"
]);
$data = [
    "model" => "openai/gpt-oss-120b",
    "messages" => [
        ["role" => "user", "content" => "Hello"]
    ]
];
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
$response = curl_exec($ch);
curl_close($ch);

echo $response;
