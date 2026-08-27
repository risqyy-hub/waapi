<?php

require_once __DIR__ . '/functions/fonnte.php';

$nomor = '085947576748';

$nomor = formatNomorWhatsApp($nomor);

$pesan = 'Tes notifikasi WhatsApp dari project API Fonnte.';

$hasil = kirimWhatsApp($nomor, $pesan);

header('Content-Type: application/json');

echo json_encode(
    $hasil,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);