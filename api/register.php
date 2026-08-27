<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions/fonnte.php';

// Pastikan request menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan. Gunakan POST.'
    ]);

    exit;
}

// Ambil data dari request
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$password = $_POST['password'] ?? '';

// Validasi data kosong
if ($nama === '' || $email === '' || $no_hp === '' || $password === '') {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Semua data wajib diisi.'
    ]);

    exit;
}

// Validasi email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Format email tidak valid.'
    ]);

    exit;
}

// Validasi panjang password
if (strlen($password) < 6) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Password minimal 6 karakter.'
    ]);

    exit;
}

// Bersihkan nomor WhatsApp
$no_hp = formatNomorWhatsApp($no_hp);

try {

    // Cek email
    $stmt = $pdo->prepare(
        "SELECT id FROM users WHERE email = ? LIMIT 1"
    );

    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        http_response_code(409);

        echo json_encode([
            'success' => false,
            'message' => 'Email sudah terdaftar.'
        ]);

        exit;
    }

    // Cek nomor WhatsApp
    $stmt = $pdo->prepare(
        "SELECT id FROM users WHERE no_hp = ? LIMIT 1"
    );

    $stmt->execute([$no_hp]);

    if ($stmt->fetch()) {
        http_response_code(409);

        echo json_encode([
            'success' => false,
            'message' => 'Nomor WhatsApp sudah terdaftar.'
        ]);

        exit;
    }

    // Hash password
    $password_hash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Simpan user
    $stmt = $pdo->prepare(
        "INSERT INTO users (nama, email, no_hp, password)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->execute([
        $nama,
        $email,
        $no_hp,
        $password_hash
    ]);
    // Buat pesan WhatsApp
$pesan = "🎉 REGISTRASI BERHASIL\n\n"
       . "Halo, $nama!\n\n"
       . "Selamat, akun Anda telah berhasil dibuat.\n\n"
       . "📧 Email:\n$email\n\n"
       . "📱 WhatsApp:\n$no_hp\n\n"
       . "Terima kasih telah melakukan registrasi.";

// Kirim WhatsApp
$hasilWhatsApp = kirimWhatsApp($no_hp, $pesan);

   echo json_encode([
    'success' => true,
    'message' => 'Registrasi berhasil.',
    'data' => [
        'id' => $pdo->lastInsertId(),
        'nama' => $nama,
        'email' => $email,
        'no_hp' => $no_hp
    ],
    'whatsapp' => [
        'success' => $hasilWhatsApp['success'],
        'message' => $hasilWhatsApp['success']
            ? 'Notifikasi WhatsApp berhasil dikirim.'
            : 'Registrasi berhasil, tetapi notifikasi WhatsApp gagal dikirim.',
        'response' => $hasilWhatsApp['response'] ?? null
    ]
]);
} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada database.'
    ]);
}