<?php

$ch = curl_init('https://app.usesenvor.com/api/transactional');
curl_setopt_array($ch, [
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . getenv('SENVOR_API_KEY'),
        'Content-Type: application/json',
        'Idempotency-Key: welcome/user_123',
    ],
    CURLOPT_POSTFIELDS => json_encode([
    'to' => 'ada@example.com',
    'from_name' => 'Acme',
    'from_address' => 'hi@acme.com',
    'subject' => 'Welcome to Acme',
    'html' => '<p>Hi Ada, thanks for signing up!</p>',
    'text' => 'Hi Ada, thanks for signing up!',
  ]),
]);

$response = json_decode(curl_exec($ch), true);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
if ($status >= 400) {
    throw new Exception('senvor: ' . $response['error']);
}
print_r($response);
