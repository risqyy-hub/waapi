<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>WAAPI - Registrasi User</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(255,255,255,0.15), transparent 35%),
                linear-gradient(135deg, #087f5b 0%, #0b8f68 45%, #087ea4 100%);
            color: #102a43;
            padding: 30px 20px;
        }

        /* =========================
           NAVBAR
        ========================= */

        .navbar {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 22px;

            background: rgba(255,255,255,0.96);
            border-radius: 18px;

            box-shadow:
                0 10px 30px rgba(0,0,0,0.12);

            animation: slideDown 0.5s ease;
        }

        .brand {
            font-size: 22px;
            font-weight: 800;
            color: #087f5b;
            letter-spacing: 0.5px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-btn {
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 10px;

            font-size: 14px;
            font-weight: 700;

            transition: all 0.25s ease;
        }

        .nav-login {
            color: #087f5b;
            background: #e7f8f2;
        }

        .nav-login:hover {
            background: #c9f0e3;
            transform: translateY(-2px);
        }

        .nav-manage {
            color: white;
            background: #1769aa;
        }

        .nav-manage:hover {
            background: #0f5791;
            transform: translateY(-2px);
        }

        .nav-btn:active {
            transform: scale(0.94);
        }


        /* =========================
           MAIN CARD
        ========================= */

        .container {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;

            display: grid;
            grid-template-columns: 0.85fr 1.15fr;

            background: rgba(255,255,255,0.98);
            border-radius: 26px;

            overflow: hidden;

            box-shadow:
                0 25px 60px rgba(0,0,0,0.18);

            animation: fadeUp 0.6s ease;
        }


        /* =========================
           LEFT SECTION
        ========================= */

        .info-section {
            position: relative;

            padding: 55px 45px;

            background:
                linear-gradient(
                    145deg,
                    #086f50,
                    #07916a
                );

            color: white;

            overflow: hidden;
        }

        .info-section::before {
            content: "";
            position: absolute;

            width: 250px;
            height: 250px;

            border-radius: 50%;

            background: rgba(255,255,255,0.08);

            top: -80px;
            right: -70px;
        }

        .info-section::after {
            content: "";
            position: absolute;

            width: 180px;
            height: 180px;

            border-radius: 50%;

            background: rgba(91,192,235,0.20);

            bottom: -70px;
            left: -50px;
        }

        .info-content {
            position: relative;
            z-index: 2;
        }

        .logo-icon {
            width: 62px;
            height: 62px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 18px;

            background: rgba(255,255,255,0.16);

            font-size: 30px;

            margin-bottom: 25px;

            border: 1px solid rgba(255,255,255,0.20);
        }

        .info-section h1 {
            font-size: 38px;
            line-height: 1.15;
            margin-bottom: 18px;
        }

        .info-section p {
            color: rgba(255,255,255,0.86);
            line-height: 1.7;
            font-size: 15px;
            margin-bottom: 30px;
        }

        .features {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 12px;

            font-size: 14px;
            color: rgba(255,255,255,0.95);
        }

        .feature-icon {
            width: 34px;
            height: 34px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 10px;

            background: rgba(255,255,255,0.13);

            color: #bdefff;

            flex-shrink: 0;
        }


        /* =========================
           FORM SECTION
        ========================= */

        .form-section {
            padding: 50px 55px;
        }

        .form-header {
            margin-bottom: 32px;
        }

        .form-header .badge {
            display: inline-block;

            padding: 7px 12px;

            border-radius: 30px;

            background: #e5f5ff;
            color: #1769aa;

            font-size: 12px;
            font-weight: 800;

            margin-bottom: 14px;
        }

        .form-header h2 {
            font-size: 30px;
            color: #102a43;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #627d98;
            font-size: 14px;
        }


        /* =========================
           FORM
        ========================= */

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;

            font-size: 14px;
            font-weight: 700;

            color: #243b53;

            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;

            left: 15px;
            top: 50%;

            transform: translateY(-50%);

            font-size: 16px;

            pointer-events: none;
        }

        input {
            width: 100%;

            border: 1px solid #c7dce8;

            background: #f2f9fd;

            padding: 14px 16px 14px 44px;

            border-radius: 12px;

            font-size: 14px;

            color: #102a43;

            outline: none;

            transition: all 0.25s ease;
        }

        input::placeholder {
            color: #829ab1;
        }

        input:focus {
            background: white;

            border-color: #2f9ed1;

            box-shadow:
                0 0 0 4px rgba(47,158,209,0.12);

            transform: translateY(-1px);
        }


        /* =========================
           REGISTER BUTTON
        ========================= */

        .btn-register {
            width: 100%;

            border: none;

            padding: 15px;

            border-radius: 12px;

            background:
                linear-gradient(
                    135deg,
                    #087f5b,
                    #0b9a70
                );

            color: white;

            font-size: 15px;
            font-weight: 800;

            cursor: pointer;

            box-shadow:
                0 8px 20px rgba(8,127,91,0.22);

            transition: all 0.25s ease;

            margin-top: 8px;
        }

        .btn-register:hover {
            transform: translateY(-2px);

            box-shadow:
                0 12px 25px rgba(8,127,91,0.30);
        }

        .btn-register:active {
            transform: scale(0.97);
        }

        .btn-register.loading {
            opacity: 0.7;
            cursor: wait;
        }


        /* =========================
           FOOTER
        ========================= */

        .footer-text {
            text-align: center;

            margin-top: 20px;

            font-size: 13px;

            color: #829ab1;
        }

        .footer-text a {
            color: #1769aa;
            font-weight: 700;
            text-decoration: none;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }


        /* =========================
           TOAST POPUP
        ========================= */

        .toast-container {
            position: fixed;

            top: 25px;
            right: 25px;

            z-index: 9999;

            display: flex;
            flex-direction: column;

            gap: 12px;

            width: min(380px, calc(100% - 40px));
        }

        .toast {
            background: white;

            border-radius: 16px;

            padding: 16px 18px;

            display: flex;
            align-items: flex-start;

            gap: 12px;

            box-shadow:
                0 15px 40px rgba(0,0,0,0.20);

            border-left: 5px solid #087f5b;

            animation: toastIn 0.35s ease forwards;
        }

        .toast.error {
            border-left-color: #d64545;
        }

        .toast.warning {
            border-left-color: #f0a202;
        }

        .toast-icon {
            font-size: 22px;
        }

        .toast-content {
            flex: 1;
        }

        .toast-title {
            font-size: 14px;
            font-weight: 800;
            color: #102a43;
            margin-bottom: 4px;
        }

        .toast-message {
            font-size: 13px;
            color: #627d98;
            line-height: 1.5;
        }

        .toast-close {
            border: none;
            background: transparent;

            color: #829ab1;

            font-size: 18px;

            cursor: pointer;
        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 850px) {

            body {
                padding: 15px;
            }

            .navbar {
                padding: 14px 16px;
            }

            .container {
                grid-template-columns: 1fr;
            }

            .info-section {
                padding: 35px 28px;
            }

            .info-section h1 {
                font-size: 30px;
            }

            .form-section {
                padding: 35px 25px;
            }

            .nav-manage {
                display: none;
            }
        }

        @media (max-width: 500px) {

            .navbar {
                border-radius: 14px;
            }

            .brand {
                font-size: 18px;
            }

            .nav-login {
                padding: 9px 13px;
            }

            .info-section {
                display: none;
            }

            .form-section {
                padding: 30px 20px;
            }
        }


        /* =========================
           ANIMATIONS
        ========================= */

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes toastIn {
            from {
                opacity: 0;
                transform: translateX(30px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }

        @keyframes toastOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }

            to {
                opacity: 0;
                transform: translateX(30px);
            }
        }
    </style>
</head>

<body>

    <!-- =========================
         NAVBAR
    ========================= -->

    <nav class="navbar">

        <div class="brand">
            WAAPI
        </div>

        <div class="nav-links">

            <a
                href="login.php"
                class="nav-btn nav-login"
                onclick="showToast('Login', 'Membuka halaman login...', 'success')"
            >
                🔐 Login
            </a>

            <a
                href="manage.php"
                class="nav-btn nav-manage"
                onclick="showToast('Kelola User', 'Membuka halaman pengelolaan user...', 'success')"
            >
                👥 Kelola User
            </a>

        </div>

    </nav>


    <!-- =========================
         MAIN
    ========================= -->

    <main class="container">


        <!-- LEFT -->

        <section class="info-section">

            <div class="info-content">

                <div class="logo-icon">
                    📱
                </div>

                <h1>
                    Kelola User<br>
                    dengan Mudah.
                </h1>

                <p>
                    Platform sederhana untuk registrasi user
                    dan mengirimkan notifikasi WhatsApp
                    secara otomatis menggunakan Fonnte API.
                </p>

                <div class="features">

                    <div class="feature">
                        <div class="feature-icon">
                            ✓
                        </div>

                        <span>
                            Registrasi user dengan aman
                        </span>
                    </div>

                    <div class="feature">
                        <div class="feature-icon">
                            ✓
                        </div>

                        <span>
                            Password terenkripsi
                        </span>
                    </div>

                    <div class="feature">
                        <div class="feature-icon">
                            ✓
                        </div>

                        <span>
                            Notifikasi WhatsApp otomatis
                        </span>
                    </div>

                    <div class="feature">
                        <div class="feature-icon">
                            ✓
                        </div>

                        <span>
                            Manajemen user berbasis role
                        </span>
                    </div>

                </div>

            </div>

        </section>


        <!-- RIGHT -->

        <section class="form-section">

            <div class="form-header">

                <span class="badge">
                    ✨ ACCOUNT REGISTRATION
                </span>

                <h2>
                    Registrasi User
                </h2>

                <p>
                    Buat akun baru dan dapatkan notifikasi WhatsApp.
                </p>

            </div>


            <form id="registerForm">


                <!-- NAMA -->

                <div class="form-group">

                    <label for="nama">
                        Nama
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            👤
                        </span>

                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            placeholder="Masukkan nama lengkap"
                            autocomplete="name"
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
                            type="email"
                            id="email"
                            name="email"
                            placeholder="contoh@email.com"
                            autocomplete="email"
                            required
                        >

                    </div>

                </div>


                <!-- WHATSAPP -->

                <div class="form-group">

                    <label for="no_hp">
                        No. WhatsApp
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            📱
                        </span>

                        <input
                            type="text"
                            id="no_hp"
                            name="no_hp"
                            placeholder="08xxxxxxxxxx"
                            autocomplete="tel"
                            required
                        >

                    </div>

                </div>


                <!-- PASSWORD -->

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">
                            🔒
                        </span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 6 karakter"
                            autocomplete="new-password"
                            required
                        >

                    </div>

                </div>


                <!-- BUTTON -->

                <button
                    type="submit"
                    class="btn-register"
                    id="registerButton"
                >
                    🚀 Buat Akun
                </button>

            </form>


            <div class="footer-text">
                Sudah memiliki akun?
                <a
                    href="login.php"
                    onclick="showToast('Login', 'Membuka halaman login...', 'success')"
                >
                    Login di sini
                </a>
            </div>

        </section>

    </main>


    <!-- =========================
         TOAST CONTAINER
    ========================= -->

    <div
        class="toast-container"
        id="toastContainer"
    ></div>


    <script>

        /*
        ========================================
        POPUP / TOAST
        ========================================
        */

        function showToast(title, message, type = 'success') {

            const container =
                document.getElementById('toastContainer');

            const toast =
                document.createElement('div');

            toast.className =
                'toast ' + type;

            let icon = '✅';

            if (type === 'error') {
                icon = '❌';
            }

            if (type === 'warning') {
                icon = '⚠️';
            }

            toast.innerHTML = `

                <div class="toast-icon">
                    ${icon}
                </div>

                <div class="toast-content">

                    <div class="toast-title">
                        ${title}
                    </div>

                    <div class="toast-message">
                        ${message}
                    </div>

                </div>

                <button
                    class="toast-close"
                    onclick="closeToast(this)"
                >
                    ×
                </button>

            `;

            container.appendChild(toast);

            setTimeout(() => {

                closeToast(
                    toast.querySelector('.toast-close')
                );

            }, 4000);
        }


        function closeToast(button) {

            const toast =
                button.closest('.toast');

            if (!toast) {
                return;
            }

            toast.style.animation =
                'toastOut 0.3s ease forwards';

            setTimeout(() => {

                toast.remove();

            }, 300);
        }


        /*
        ========================================
        FORM REGISTRATION
        ========================================
        */

        document
            .getElementById('registerForm')
            .addEventListener('submit', async function(event) {

                event.preventDefault();

                const button =
                    document.getElementById('registerButton');

                const nama =
                    document.getElementById('nama').value.trim();

                const email =
                    document.getElementById('email').value.trim();

                const no_hp =
                    document.getElementById('no_hp').value.trim();

                const password =
                    document.getElementById('password').value;


                /*
                VALIDASI FRONTEND
                */

                if (
                    nama === '' ||
                    email === '' ||
                    no_hp === '' ||
                    password === ''
                ) {

                    showToast(
                        'Data belum lengkap',
                        'Semua field wajib diisi.',
                        'warning'
                    );

                    return;
                }


                if (password.length < 6) {

                    showToast(
                        'Password terlalu pendek',
                        'Password minimal 6 karakter.',
                        'warning'
                    );

                    return;
                }


                /*
                BUTTON LOADING
                */

                button.disabled = true;

                button.classList.add('loading');

                button.innerHTML =
                    '⏳ Memproses registrasi...';


                const formData =
                    new FormData(this);


                try {

                    const response =
                        await fetch('api/register.php', {

                            method: 'POST',

                            body: formData

                        });


                    const result =
                        await response.json();


                    if (result.success) {

                        showToast(
                            'Registrasi Berhasil 🎉',
                            result.whatsapp &&
                            result.whatsapp.success
                                ? 'Akun berhasil dibuat dan notifikasi WhatsApp telah dikirim.'
                                : 'Akun berhasil dibuat, tetapi notifikasi WhatsApp gagal dikirim.',
                            result.whatsapp &&
                            result.whatsapp.success
                                ? 'success'
                                : 'warning'
                        );


                        /*
                        RESET FORM
                        */

                        document
                            .getElementById('registerForm')
                            .reset();

                    } else {

                        showToast(
                            'Registrasi Gagal',
                            result.message ||
                            'Terjadi kesalahan.',
                            'error'
                        );

                    }

                } catch (error) {

                    showToast(
                        'Kesalahan Server',
                        'Tidak dapat terhubung ke server.',
                        'error'
                    );

                    console.error(error);

                } finally {

                    button.disabled = false;

                    button.classList.remove('loading');

                    button.innerHTML =
                        '🚀 Buat Akun';
                }

            });


        /*
        ========================================
        EFEK SAAT INPUT
        ========================================
        */

        document
            .querySelectorAll('input')
            .forEach(input => {

                input.addEventListener('focus', function() {

                    this.parentElement
                        .classList.add('focused');

                });

                input.addEventListener('blur', function() {

                    this.parentElement
                        .classList.remove('focused');

                });

            });

    </script>

</body>
</html>