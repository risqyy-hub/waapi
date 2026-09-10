<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions/fonnte.php';
require_once __DIR__ . '/../config/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan. Gunakan POST.'
    ]);

    exit;
}

$sessionUser = currentUser();

$id = intval($_POST['id'] ?? 0);

$nama = trim($_POST['nama'] ?? '');

$email = trim($_POST['email'] ?? '');

$no_hp = trim($_POST['no_hp'] ?? '');

if (
    $id <= 0 ||
    $nama === '' ||
    $email === '' ||
    $no_hp === ''
) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Data wajib diisi.'
    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| USER HANYA BOLEH EDIT DIRINYA SENDIRI
|--------------------------------------------------------------------------
*/

if ($sessionUser['role'] !== 'admin') {

    if ($id !== intval($sessionUser['id'])) {

        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'Anda hanya dapat mengedit akun sendiri.'
        ]);

        exit;
    }
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Format email tidak valid.'
    ]);

    exit;
}

$no_hp = formatNomorWhatsApp($no_hp);

try {

    // Ambil user lama
    $stmt = $pdo->prepare(
        "SELECT * FROM users
         WHERE id = ?
         LIMIT 1"
    );

    $stmt->execute([$id]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {

        http_response_code(404);

        echo json_encode([
            'success' => false,
            'message' => 'User tidak ditemukan.'
        ]);

        exit;
    }

    // Cek email
    $stmt = $pdo->prepare(
        "SELECT id FROM users
         WHERE email = ?
         AND id != ?
         LIMIT 1"
    );

    $stmt->execute([
        $email,
        $id
    ]);

    if ($stmt->fetch()) {

        http_response_code(409);

        echo json_encode([
            'success' => false,
            'message' => 'Email sudah digunakan user lain.'
        ]);

        exit;
    }

    // Cek nomor WhatsApp
    $stmt = $pdo->prepare(
        "SELECT id FROM users
         WHERE no_hp = ?
         AND id != ?
         LIMIT 1"
    );

    $stmt->execute([
        $no_hp,
        $id
    ]);

    if ($stmt->fetch()) {

        http_response_code(409);

        echo json_encode([
            'success' => false,
            'message' => 'Nomor WhatsApp sudah digunakan user lain.'
        ]);

        exit;
    }

    // Update
    $stmt = $pdo->prepare(
        "UPDATE users
         SET nama = ?, email = ?, no_hp = ?
         WHERE id = ?"
    );

    $stmt->execute([
        $nama,
        $email,
        $no_hp,
        $id
    ]);

    /*
    |--------------------------------------------------------------------------
    | UPDATE SESSION
    |--------------------------------------------------------------------------
    */

    if ($sessionUser['id'] == $id) {

        $_SESSION['user']['nama'] = $nama;
        $_SESSION['user']['email'] = $email;
        $_SESSION['user']['no_hp'] = $no_hp;
    }

    // Notifikasi WhatsApp
    $pesan = "Halo {$nama},\n\n"
        . "Data akun Anda berhasil diperbarui.\n\n"
        . "Nama: {$nama}\n"
        . "Email: {$email}\n"
        . "No. WhatsApp: {$no_hp}\n\n"
        . "Terima kasih.";

    $whatsapp = kirimWhatsApp(
        $no_hp,
        $pesan
    );

    echo json_encode([
        'success' => true,
        'message' => 'Data user berhasil diperbarui.',
        'whatsapp' => $whatsapp
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada database.'
    ]);
}