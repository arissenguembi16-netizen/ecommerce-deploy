<?php
session_start();

$API_BASE_URL = "http://localhost:8080/api";

function call_api(string $method, string $endpoint, ?array $data = null, ?string $token = null): array
{
    global $API_BASE_URL;

    $url = $API_BASE_URL . $endpoint;

    $ch = curl_init($url);

    $headers = ['Content-Type: application/json'];

    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    if (strtoupper($method) === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));
        }
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);
        return [
            'data' => null,
            'httpCode' => 0,
            'error' => $error
        ];
    }

    curl_close($ch);

    // On essaie de décoder en JSON
    $decoded = json_decode($response, true);

    // Si ce n'est pas du JSON mais juste une String, on garde tel quel
    if ($decoded === null && !empty($response)) {
        $decoded = $response;
    }

    return [
        'data' => $decoded,
        'httpCode' => $httpCode,
        'error' => null
    ];
}
