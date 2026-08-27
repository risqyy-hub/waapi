<?php

$env = [];

if (file_exists(__DIR__ . '/../.env')) {
    $lines = file(
        __DIR__ . '/../.env',
        FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
    );

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        [$key, $value] = array_pad(
            explode('=', $line, 2),
            2,
            ''
        );

        $env[trim($key)] = trim($value);
    }
}

$fonnteToken = $env['FONNTE_TOKEN'] ?? '';

if ($fonnteToken === '') {
    die('Fonnte token belum dikonfigurasi.');
}