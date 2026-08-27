<?php

require_once __DIR__ . '/../config/fonnte.php';

function formatNomorWhatsApp($nomor)
{
    $nomor = preg_replace('/[^0-9]/', '', $nomor);

    if (substr($nomor, 0, 1) === '0') {
        $nomor = '62' . substr($nomor, 1);
    }

    return $nomor;
}

function kirimWhatsApp($nomor, $pesan)
{
    global $fonnteToken;

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://api.fonnte.com/send',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => [
            'target' => $nomor,
            'message' => $pesan
        ],
        CURLOPT_HTTPHEADER => [
            'Authorization: ' . $fonnteToken
        ],
        CURLOPT_TIMEOUT => 30
    ]);

    $response = curl_exec($curl);

    if ($response === false) {
        $error = curl_error($curl);

        curl_close($curl);

        return [
            'success' => false,
            'message' => 'Gagal menghubungi Fonnte.',
            'error' => $error
        ];
    }

    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    $result = json_decode($response, true);

    return [
        'success' => isset($result['status']) && $result['status'] === true,
        'http_code' => $httpCode,
        'response' => $result
    ];
}