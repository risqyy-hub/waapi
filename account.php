<?php

require_once __DIR__ . '/config/auth.php';

requireLogin();

$user = currentUser();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Akun Saya - WAAPI</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;

            font-family:
                Inter,
                Arial,
                Helvetica,
                sans-serif;

            color: #102a43;

            background:
                radial-gradient(
                    circle at top left,
                    rgba(255,255,255,0.9),
                    transparent 35%
                ),
                linear-gradient(
                    135deg,
                    #dffaf0 0%,
                    #cceff4 48%,
                    #dbeafe 100%
                );

            padding: 35px 20px;
        }

        /* =========================
           CONTAINER
        ========================= */

        .container {
            width: 100%;
            max-width: 900px;
            margin: auto;
        }

        /* =========================
           TOPBAR
        ========================= */

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;

            margin-bottom: 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 15px;

            font-size: 23px;

            background:
                linear-gradient(
                    135deg,
                    #16a085,
                    #3498db
                );

            color: white;

            box-shadow:
                0 10px 25px rgba(22,160,133,0.25);
        }

        .brand-text h1 {
            margin: 0;

            font-size: 25px;
            font-weight: 800;

            letter-spacing: -0.5px;
        }

        .brand-text p {
            margin: 3px 0 0;

            color: #607d8b;

            font-size: 13px;
        }

        /* =========================
           BUTTON
        ========================= */

        .btn {
            border: none;

            text-decoration: none;

            cursor: pointer;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            gap: 8px;

            padding: 11px 17px;

            border-radius: 12px;

            font-size: 14px;
            font-weight: 700;

            transition:
                transform 0.15s ease,
                box-shadow 0.2s ease,
                background 0.2s ease;
        }

        .btn:active {
            transform: scale(0.94);
        }

        .btn-home {
            color: #1769aa;

            background: rgba(255,255,255,0.85);

            border: 1px solid rgba(52,152,219,0.15);

            box-shadow:
                0 5px 18px rgba(30,80,120,0.08);
        }

        .btn-home:hover {
            transform: translateY(-2px);

            box-shadow:
                0 9px 25px rgba(30,80,120,0.14);
        }

        .btn-logout {
            color: #c0392b;

            background: #fff5f4;

            border: 1px solid #ffd8d4;
        }

        .btn-logout:hover {
            background: #ffe9e6;

            transform: translateY(-2px);
        }

        /* =========================
           MAIN GRID
        ========================= */

        .content {
            display: grid;

            grid-template-columns:
                280px 1fr;

            gap: 22px;
        }

        /* =========================
           PROFILE CARD
        ========================= */

        .profile-card,
        .form-card {
            background:
                rgba(255,255,255,0.92);

            backdrop-filter: blur(12px);

            border-radius: 24px;

            border: 1px solid
                rgba(255,255,255,0.8);

            box-shadow:
                0 18px 45px
                rgba(30,80,90,0.10);
        }

        .profile-card {
            padding: 28px;

            text-align: center;

            height: fit-content;
        }

        .avatar {
            width: 90px;
            height: 90px;

            margin: 0 auto 17px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background:
                linear-gradient(
                    135deg,
                    #16a085,
                    #3498db
                );

            color: white;

            font-size: 34px;
            font-weight: 800;

            box-shadow:
                0 12px 28px
                rgba(52,152,219,0.25);
        }

        .profile-card h2 {
            margin: 0;

            font-size: 20px;

            color: #173f5f;

            word-break: break-word;
        }

        .profile-email {
            margin: 7px 0 17px;

            font-size: 13px;

            color: #78909c;

            word-break: break-word;
        }

        .role {
            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding: 7px 13px;

            border-radius: 30px;

            font-size: 12px;
            font-weight: 800;

            background: #e2f8ef;

            color: #168a68;
        }

        .profile-divider {
            height: 1px;

            margin: 24px 0;

            background: #e5eeee;
        }

        .profile-info {
            text-align: left;
        }

        .profile-info-item {
            display: flex;

            align-items: flex-start;

            gap: 10px;

            margin-bottom: 17px;
        }

        .profile-info-item:last-child {
            margin-bottom: 0;
        }

        .info-icon {
            width: 34px;
            height: 34px;

            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 10px;

            background: #eaf7ff;

            font-size: 15px;
        }

        .info-label {
            display: block;

            margin-bottom: 3px;

            color: #90a4ae;

            font-size: 11px;

            font-weight: 700;

            text-transform: uppercase;

            letter-spacing: 0.4px;
        }

        .info-value {
            color: #29465b;

            font-size: 13px;

            word-break: break-word;
        }

        /* =========================
           FORM CARD
        ========================= */

        .form-card {
            padding: 30px;
        }

        .form-header {
            margin-bottom: 25px;
        }

        .form-header h2 {
            margin: 0;

            color: #173f5f;

            font-size: 22px;
        }

        .form-header p {
            margin: 6px 0 0;

            color: #78909c;

            font-size: 13px;
        }

        /* =========================
           NOTIFICATION
        ========================= */

        .notification {
            display: none;

            padding: 13px 15px;

            margin-bottom: 20px;

            border-radius: 12px;

            font-size: 13px;

            font-weight: 600;
        }

        .notification.success {
            display: block;

            color: #146c4e;

            background: #e2f8ef;

            border: 1px solid #c3efdf;
        }

        .notification.error {
            display: block;

            color: #a52a2a;

            background: #fff0f0;

            border: 1px solid #ffd5d5;
        }

        /* =========================
           FORM
        ========================= */

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;

            margin-bottom: 8px;

            color: #345;

            font-size: 13px;

            font-weight: 700;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;

            left: 14px;

            top: 50%;

            transform: translateY(-50%);

            font-size: 15px;

            opacity: 0.75;

            pointer-events: none;
        }

        input {
            width: 100%;

            padding:
                13px
                14px
                13px
                42px;

            border:
                1px solid #d8e7eb;

            border-radius: 12px;

            outline: none;

            color: #173f5f;

            background: #f8fcfd;

            font-size: 14px;

            transition:
                border 0.2s ease,
                box-shadow 0.2s ease,
                background 0.2s ease;
        }

        input:focus {
            border-color: #42a5f5;

            background: white;

            box-shadow:
                0 0 0 4px
                rgba(66,165,245,0.12);
        }

        /* =========================
           SAVE BUTTON
        ========================= */

        .save-btn {
            width: 100%;

            margin-top: 5px;

            padding: 14px 20px;

            border: none;

            border-radius: 13px;

            cursor: pointer;

            color: white;

            font-size: 14px;

            font-weight: 800;

            background:
                linear-gradient(
                    135deg,
                    #16a085,
                    #3498db
                );

            box-shadow:
                0 10px 24px
                rgba(32,145,150,0.22);

            transition:
                transform 0.15s ease,
                box-shadow 0.2s ease,
                opacity 0.2s ease;
        }

        .save-btn:hover {
            transform: translateY(-2px);

            box-shadow:
                0 14px 30px
                rgba(32,145,150,0.30);
        }

        .save-btn:active {
            transform: scale(0.96);
        }

        .save-btn.loading {
            opacity: 0.7;

            cursor: wait;
        }

        /* =========================
           FOOTER
        ========================= */

        .footer {
            text-align: center;

            margin-top: 25px;

            color: #78909c;

            font-size: 12px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 700px) {

            body {
                padding: 20px 14px;
            }

            .topbar {
                align-items: flex-start;

                gap: 15px;
            }

            .brand-text h1 {
                font-size: 21px;
            }

            .btn-home {
                font-size: 0;

                width: 42px;
                height: 42px;

                padding: 0;
            }

            .content {
                grid-template-columns: 1fr;
            }

            .profile-card {
                padding: 23px;
            }

            .form-card {
                padding: 22px;
            }

        }

    </style>

</head>

<body>

<div class="container">

    <!-- TOPBAR -->

    <div class="topbar">

        <div class="brand">

            <div class="brand-icon">
                👤
            </div>

            <div class="brand-text">

                <h1>Akun Saya</h1>

                <p>
                    Kelola informasi akun Anda
                </p>

            </div>

        </div>

        <a
    href="logout.php"
    class="btn btn-logout"
>
    🚪 <span>Logout</span>
</a>    

    </div>


    <!-- CONTENT -->

    <div class="content">


        <!-- PROFILE -->

        <div class="profile-card">

            <div class="avatar">

                <?= strtoupper(
                    substr(
                        htmlspecialchars($user['nama']),
                        0,
                        1
                    )
                ) ?>

            </div>

            <h2>
                <?= htmlspecialchars($user['nama']) ?>
            </h2>

            <div class="profile-email">

                <?= htmlspecialchars($user['email']) ?>

            </div>

            <div class="role">

                🟢 User

            </div>


            <div class="profile-divider"></div>


            <div class="profile-info">

                <div class="profile-info-item">

                    <div class="info-icon">
                        📧
                    </div>

                    <div>

                        <span class="info-label">
                            Email
                        </span>

                        <div class="info-value">
                            <?= htmlspecialchars($user['email']) ?>
                        </div>

                    </div>

                </div>


                <div class="profile-info-item">

                    <div class="info-icon">
                        📱
                    </div>

                    <div>

                        <span class="info-label">
                            WhatsApp
                        </span>

                        <div class="info-value">
                            <?= htmlspecialchars($user['no_hp']) ?>
                        </div>

                    </div>

                </div>


                <div class="profile-info-item">

                    <div class="info-icon">
                        🔐
                    </div>

                    <div>

                        <span class="info-label">
                            Akses
                        </span>

                        <div class="info-value">
                            Akun pengguna
                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- FORM -->

        <div class="form-card">

            <div class="form-header">

                <h2>
                    ✏️ Edit Informasi
                </h2>

                <p>
                    Perbarui data akun Anda di bawah ini.
                </p>

            </div>


            <div
                id="notification"
                class="notification"
            ></div>


            <form id="accountForm">

                <input
                    type="hidden"
                    name="id"
                    value="<?= htmlspecialchars($user['id']) ?>"
                >


                <!-- NAMA -->

                <div class="form-group">

                    <label for="nama">
                        Nama Lengkap
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            👤
                        </span>

                        <input
                            id="nama"
                            type="text"
                            name="nama"
                            value="<?= htmlspecialchars($user['nama']) ?>"
                            placeholder="Masukkan nama lengkap"
                            required
                        >

                    </div>

                </div>


                <!-- EMAIL -->

                <div class="form-group">

                    <label for="email">
                        Email
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            ✉️
                        </span>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="<?= htmlspecialchars($user['email']) ?>"
                            placeholder="Masukkan email"
                            required
                        >

                    </div>

                </div>


                <!-- WHATSAPP -->

                <div class="form-group">

                    <label for="no_hp">
                        Nomor WhatsApp
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            📱
                        </span>

                        <input
                            id="no_hp"
                            type="text"
                            name="no_hp"
                            value="<?= htmlspecialchars($user['no_hp']) ?>"
                            placeholder="Contoh: 628123456789"
                            required
                        >

                    </div>

                </div>


                <!-- SAVE -->

                <button
                    type="submit"
                    class="save-btn"
                    id="saveButton"
                >
                    💾 Simpan Perubahan
                </button>

            </form>

        </div>

    </div>


    <div class="footer">

        WAAPI • Account Management

    </div>

</div>


<script>

const accountForm =
    document.getElementById('accountForm');

const notification =
    document.getElementById('notification');

const saveButton =
    document.getElementById('saveButton');


function showNotification(
    message,
    type
) {

    notification.className =
        'notification ' + type;

    notification.textContent =
        message;

}


accountForm.addEventListener(
    'submit',
    async function(event) {

        event.preventDefault();


        saveButton.classList.add('loading');

        saveButton.disabled = true;

        saveButton.textContent =
            '⏳ Menyimpan...';


        const formData =
            new FormData(accountForm);


        try {

            const response =
                await fetch(
                    'api/update.php',
                    {
                        method: 'POST',
                        body: formData
                    }
                );


            const result =
                await response.json();


            if (result.success) {

                let message =
                    '✓ Data akun berhasil diperbarui.';


                if (
                    result.whatsapp &&
                    result.whatsapp.success
                ) {

                    message +=
                        ' Notifikasi WhatsApp berhasil dikirim.';

                }


                showNotification(
                    message,
                    'success'
                );


                /*
                 * Refresh halaman setelah beberapa saat
                 * agar data profil terbaru tampil.
                 */

                setTimeout(
                    function() {
                        window.location.reload();
                    },
                    1800
                );


            } else {

                showNotification(
                    result.message ||
                    'Gagal memperbarui data.',
                    'error'
                );

            }


        } catch (error) {

            showNotification(
                'Terjadi kesalahan pada server.',
                'error'
            );

        } finally {

            saveButton.classList.remove(
                'loading'
            );

            saveButton.disabled = false;

            saveButton.textContent =
                '💾 Simpan Perubahan';

        }

    }
);


/*
 * Efek POP ketika tombol diklik
 */

document.querySelectorAll(
    '.btn, .save-btn'
).forEach(
    function(button) {

        button.addEventListener(
            'click',
            function() {

                button.animate(
                    [
                        {
                            transform: 'scale(1)'
                        },
                        {
                            transform: 'scale(0.92)'
                        },
                        {
                            transform: 'scale(1.04)'
                        },
                        {
                            transform: 'scale(1)'
                        }
                    ],
                    {
                        duration: 220,
                        easing: 'ease-out'
                    }
                );

            }
        );

    }
);

</script>

</body>

</html>