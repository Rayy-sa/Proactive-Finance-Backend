<?php
$data = json_encode([
    'categoryId' => '2',
    'amount' => 50000,
    'date' => '2026-05-10T12:00:00.000Z',
    'description' => 'Test',
]);

$ch = curl_init('http://127.0.0.1:8000/api/transactions');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

echo "HTTP Code: $httpCode\n";
echo "Response: $response\n";
