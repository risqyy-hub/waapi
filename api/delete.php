<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions/fonnte.php';
require_once __DIR__ . '/../config/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan. Gunakan POST.'
    ]);

    exit;
}

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'ID user tidak valid.'
    ]);

    exit;
}

try {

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

    // Jangan izinkan admin menghapus dirinya sendiri
    if ($user['id'] == $_SESSION['user']['id']) {

        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'Admin tidak dapat menghapus akun sendiri.'
        ]);

        exit;
    }

    $nama = $user['nama'];
    $no_hp = $user['no_hp'];

    // Hapus user
    $stmt = $pdo->prepare(
        "DELETE FROM users
         WHERE id = ?"
    );

    $stmt->execute([$id]);

    // Notifikasi WhatsApp
    $pesan = "Halo {$nama},\n\n"
        . "Akun Anda telah dihapus dari sistem.\n\n"
        . "Jika Anda merasa tidak melakukan tindakan ini, "
        . "silakan hubungi administrator.";

    $whatsapp = kirimWhatsApp(
        $no_hp,
        $pesan
    );

    echo json_encode([
        'success' => true,
        'message' => 'User berhasil dihapus.',
        'whatsapp' => $whatsapp
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada database.'
    ]);
}