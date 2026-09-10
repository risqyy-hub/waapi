<?php

require_once __DIR__ . '/config/auth.php';

require_once __DIR__ . '/config/database.php';


/*
|--------------------------------------------------------------------------
| JIKA BELUM LOGIN
|--------------------------------------------------------------------------
| Tetap tampilkan halaman login di manage.php
*/

if (!isLoggedIn()) {

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login - WAAPI</title>


    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }


        body {

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 20px;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background:
                radial-gradient(
                    circle at top left,
                    rgba(255,255,255,0.15),
                    transparent 35%
                ),

                linear-gradient(
                    135deg,
                    #087f5b,
                    #0b8f68 45%,
                    #087ea4
                );

        }


        .login-wrapper {

            width: 100%;

            max-width: 950px;

            display: grid;

            grid-template-columns:
                0.9fr 1.1fr;

            background: white;

            border-radius: 26px;

            overflow: hidden;

            box-shadow:
                0 25px 60px
                rgba(0,0,0,0.20);

            animation:
                fadeUp 0.6s ease;

        }


        /* =========================
           LEFT
        ========================= */

        .login-info {

            padding: 55px 45px;

            color: white;

            background:
                linear-gradient(
                    145deg,
                    #086f50,
                    #07916a
                );

            position: relative;

            overflow: hidden;

        }


        .login-info::before {

            content: "";

            position: absolute;

            width: 260px;

            height: 260px;

            border-radius: 50%;

            background:
                rgba(255,255,255,0.08);

            top: -100px;

            right: -90px;

        }


        .login-info::after {

            content: "";

            position: absolute;

            width: 180px;

            height: 180px;

            border-radius: 50%;

            background:
                rgba(91,192,235,0.20);

            bottom: -80px;

            left: -60px;

        }


        .info-content {

            position: relative;

            z-index: 2;

        }


        .logo {

            width: 64px;

            height: 64px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 18px;

            background:
                rgba(255,255,255,0.15);

            font-size: 30px;

            margin-bottom: 25px;

        }


        .login-info h1 {

            font-size: 38px;

            line-height: 1.15;

            margin-bottom: 18px;

        }


        .login-info p {

            color:
                rgba(255,255,255,0.85);

            line-height: 1.7;

            font-size: 14px;

            margin-bottom: 30px;

        }


        .feature {

            display: flex;

            align-items: center;

            gap: 12px;

            margin-bottom: 15px;

            font-size: 14px;

        }


        .feature-icon {

            width: 34px;

            height: 34px;

            border-radius: 10px;

            display: flex;

            align-items: center;

            justify-content: center;

            background:
                rgba(255,255,255,0.13);

            color: #c9f3ff;

        }


        /* =========================
           RIGHT
        ========================= */

        .login-form-section {

            padding: 50px 55px;

            background: white;

        }


        .badge {

            display: inline-block;

            padding: 7px 12px;

            border-radius: 30px;

            background: #e5f5ff;

            color: #1769aa;

            font-size: 11px;

            font-weight: 800;

            margin-bottom: 15px;

        }


        .login-form-section h2 {

            font-size: 30px;

            color: #102a43;

            margin-bottom: 8px;

        }


        .subtitle {

            color: #627d98;

            font-size: 14px;

            margin-bottom: 30px;

        }


        .form-group {

            margin-bottom: 20px;

        }


        label {

            display: block;

            margin-bottom: 8px;

            font-size: 14px;

            font-weight: 700;

            color: #243b53;

        }


        .input-wrapper {

            position: relative;

        }


        .input-icon {

            position: absolute;

            left: 15px;

            top: 50%;

            transform:
                translateY(-50%);

            font-size: 16px;

            pointer-events: none;

        }


        input {

            width: 100%;

            padding:
                14px
                15px
                14px
                44px;

            border: 1px solid #c7dce8;

            border-radius: 12px;

            background: #f2f9fd;

            color: #102a43;

            font-size: 14px;

            outline: none;

            transition: all 0.25s ease;

        }


        input:focus {

            background: white;

            border-color: #2f9ed1;

            box-shadow:
                0 0 0 4px
                rgba(47,158,209,0.12);

            transform:
                translateY(-1px);

        }


        /* =========================
           LOGIN BUTTON
        ========================= */

        .btn-login {

            width: 100%;

            padding: 15px;

            border: none;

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
                0 8px 20px
                rgba(8,127,91,0.22);

            transition: all 0.25s ease;

            margin-top: 5px;

        }


        .btn-login:hover {

            transform:
                translateY(-2px);

            box-shadow:
                0 12px 25px
                rgba(8,127,91,0.30);

        }


        .btn-login:active {

            transform:
                scale(0.96);

        }


        .btn-login.loading {

            opacity: 0.7;

            cursor: wait;

        }


        .register-link {

            text-align: center;

            margin-top: 22px;

            font-size: 13px;

            color: #829ab1;

        }


        .register-link a {

            color: #1769aa;

            font-weight: 700;

            text-decoration: none;

        }


        .register-link a:hover {

            text-decoration: underline;

        }


        /* =========================
           TOAST
        ========================= */

        .toast-container {

            position: fixed;

            top: 20px;

            right: 20px;

            z-index: 9999;

            width:
                min(380px, calc(100% - 40px));

        }


        .toast {

            display: flex;

            align-items: flex-start;

            gap: 12px;

            background: white;

            padding: 16px 18px;

            border-radius: 16px;

            margin-bottom: 12px;

            border-left:
                5px solid #087f5b;

            box-shadow:
                0 15px 40px
                rgba(0,0,0,0.20);

            animation:
                toastIn 0.35s ease;

        }


        .toast.error {

            border-left-color: #d64545;

        }


        .toast.warning {

            border-left-color: #f0a202;

        }


        .toast-icon {

            font-size: 21px;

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

            background: none;

            cursor: pointer;

            color: #829ab1;

            font-size: 18px;

        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 800px) {

            .login-wrapper {

                grid-template-columns: 1fr;

            }


            .login-info {

                display: none;

            }


            .login-form-section {

                padding: 40px 25px;

            }

        }


        /* =========================
           ANIMATION
        ========================= */

        @keyframes fadeUp {

            from {

                opacity: 0;

                transform:
                    translateY(20px);

            }

            to {

                opacity: 1;

                transform:
                    translateY(0);

            }

        }


        @keyframes toastIn {

            from {

                opacity: 0;

                transform:
                    translateX(30px)
                    scale(0.95);

            }

            to {

                opacity: 1;

                transform:
                    translateX(0)
                    scale(1);

            }

        }


        @keyframes toastOut {

            from {

                opacity: 1;

                transform:
                    translateX(0);

            }

            to {

                opacity: 0;

                transform:
                    translateX(30px);

            }

        }

    </style>

</head>


<body>


<div class="login-wrapper">


    <!-- LEFT -->

    <div class="login-info">

        <div class="info-content">

            <div class="logo">
                📱
            </div>

            <h1>
                Selamat Datang
                Kembali.
            </h1>

            <p>
                Masuk ke WAAPI untuk mengelola
                akun pengguna dan sistem
                notifikasi WhatsApp.
            </p>


            <div class="feature">

                <div class="feature-icon">
                    ✓
                </div>

                <span>
                    Sistem aman dan terstruktur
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


            <div class="feature">

                <div class="feature-icon">
                    ✓
                </div>

                <span>
                    Integrasi WhatsApp Fonnte
                </span>

            </div>

        </div>

    </div>


    <!-- RIGHT -->

    <div class="login-form-section">

        <span class="badge">
            🔐 SECURE LOGIN
        </span>


        <h2>
            Login
        </h2>


        <p class="subtitle">
            Masuk ke akun WAAPI Anda.
        </p>


        <form id="loginForm">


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
                        placeholder="admin@gmail.com"
                        autocomplete="email"
                        required
                    >

                </div>

            </div>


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
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                </div>

            </div>


            <button
                type="submit"
                class="btn-login"
                id="loginButton"
            >
                🔐 Login
            </button>

        </form>


        <div class="register-link">

            Belum punya akun?

            <a href="index.php">
                Registrasi
            </a>

        </div>

    </div>


</div>


<div
    class="toast-container"
    id="toastContainer"
></div>


<script>


/*
|--------------------------------------------------------------------------
| TOAST
|--------------------------------------------------------------------------
*/

function showToast(
    title,
    message,
    type = 'success'
) {

    const container =
        document.getElementById(
            'toastContainer'
        );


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


    setTimeout(function() {

        closeToast(
            toast.querySelector(
                '.toast-close'
            )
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


    setTimeout(function() {

        toast.remove();

    }, 300);

}


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

document
    .getElementById('loginForm')
    .addEventListener(
        'submit',
        async function(event) {

            event.preventDefault();


            const form =
                document.getElementById(
                    'loginForm'
                );


            const button =
                document.getElementById(
                    'loginButton'
                );


            const formData =
                new FormData(form);


            button.disabled = true;

            button.classList.add(
                'loading'
            );

            button.innerHTML =
                '⏳ Memeriksa akun...';


            try {

                const response =
                    await fetch(
                        'api/login.php',
                        {
                            method: 'POST',
                            body: formData
                        }
                    );


                const result =
                    await response.json();


                if (result.success) {


                    showToast(
                        'Login Berhasil 🎉',
                        'Selamat datang kembali. Mengarahkan ke halaman utama...',
                        'success'
                    );


                    setTimeout(function() {

                        if (
                            result.role ===
                            'admin'
                        ) {

                            window.location.href =
                                'manage.php';

                        } else {

                            window.location.href =
                                'account.php';

                        }

                    }, 900);


                } else {

                    showToast(
                        'Login Gagal',
                        result.message ||
                        'Email atau password salah.',
                        'error'
                    );


                    button.disabled =
                        false;

                    button.classList.remove(
                        'loading'
                    );

                    button.innerHTML =
                        '🔐 Login';

                }

            } catch (error) {

                console.error(error);


                showToast(
                    'Kesalahan Server',
                    'Tidak dapat terhubung ke server.',
                    'error'
                );


                button.disabled =
                    false;

                button.classList.remove(
                    'loading'
                );

                button.innerHTML =
                    '🔐 Login';

            }

        }
    );


</script>


</body>

</html>

<?php

    exit;
}


/*
|--------------------------------------------------------------------------
| SUDAH LOGIN
|--------------------------------------------------------------------------
| Cek apakah user adalah admin.
*/

if ($_SESSION['user']['role'] !== 'admin') {

    header('Location: account.php');

    exit;
}


/*
|--------------------------------------------------------------------------
| AMBIL DATA USER
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query(

    "SELECT
        id,
        nama,
        email,
        no_hp,
        created_at
     FROM users
     ORDER BY id DESC"

);

$users =
    $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Kelola User - WAAPI</title>


    <style>

        * {

            box-sizing: border-box;

            margin: 0;

            padding: 0;

        }


        body {

            min-height: 100vh;

            padding: 25px 20px;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            color: #102a43;

            background:
                radial-gradient(
                    circle at top left,
                    rgba(255,255,255,0.15),
                    transparent 35%
                ),

                linear-gradient(
                    135deg,
                    #087f5b,
                    #0b8f68 45%,
                    #087ea4
                );

        }


        .container {

            width: 100%;

            max-width: 1200px;

            margin: auto;

        }


        /* =========================
           TOPBAR
        ========================= */

        .topbar {

            display: flex;

            justify-content:
                space-between;

            align-items: center;

            gap: 20px;

            margin-bottom: 20px;

            padding: 18px 22px;

            background:
                rgba(255,255,255,0.97);

            border-radius: 18px;

            box-shadow:
                0 12px 35px
                rgba(0,0,0,0.12);

        }


        .brand {

            display: flex;

            align-items: center;

            gap: 12px;

        }


        .brand-icon {

            width: 45px;

            height: 45px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 13px;

            background: #e5f5ff;

            font-size: 21px;

        }


        .brand h1 {

            font-size: 23px;

            color: #102a43;

        }


        .subtitle {

            margin-top: 4px;

            font-size: 13px;

            color: #627d98;

        }


        .top-actions {

            display: flex;

            gap: 9px;

        }


        .top-btn {

            border: none;

            text-decoration: none;

            padding: 11px 16px;

            border-radius: 10px;

            font-size: 13px;

            font-weight: 800;

            cursor: pointer;

            transition: all 0.25s ease;

        }


        .btn-register {

            background: #e7f8f2;

            color: #087f5b;

        }


        .btn-register:hover {

            background: #c9f0e3;

            transform:
                translateY(-2px);

        }


        .btn-logout {

            background: #1769aa;

            color: white;

        }


        .btn-logout:hover {

            background: #0f5791;

            transform:
                translateY(-2px);

        }


        .top-btn:active {

            transform:
                scale(0.94);

        }


        /* =========================
           STAT
        ========================= */

        .stats {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 15px;

            margin-bottom: 20px;

        }


        .stat-card {

            background:
                rgba(255,255,255,0.97);

            border-radius: 16px;

            padding: 20px;

            box-shadow:
                0 10px 30px
                rgba(0,0,0,0.10);

        }


        .stat-label {

            font-size: 12px;

            color: #627d98;

            margin-bottom: 7px;

        }


        .stat-value {

            font-size: 26px;

            font-weight: 800;

            color: #087f5b;

        }


        /* =========================
           TABLE CARD
        ========================= */

        .card {

            background: white;

            border-radius: 20px;

            padding: 22px;

            box-shadow:
                0 15px 40px
                rgba(0,0,0,0.13);

        }


        .card-header {

            display: flex;

            justify-content:
                space-between;

            align-items: center;

            margin-bottom: 18px;

        }


        .card-header h2 {

            font-size: 19px;

            color: #102a43;

        }


        .card-header span {

            font-size: 12px;

            color: #627d98;

        }


        .table-wrapper {

            overflow-x: auto;

        }


        table {

            width: 100%;

            border-collapse: collapse;

            min-width: 800px;

        }


        th {

            padding: 14px;

            text-align: left;

            background: #eff8fc;

            color: #1769aa;

            font-size: 12px;

            text-transform: uppercase;

            letter-spacing: 0.3px;

        }


        td {

            padding: 14px;

            border-bottom:
                1px solid #e7eef2;

            font-size: 13px;

            color: #486581;

        }


        tr {

            transition:
                background 0.2s ease;

        }


        tr:hover td {

            background: #f8fcfe;

        }


        .id-badge {

            display: inline-block;

            padding: 5px 9px;

            border-radius: 8px;

            background: #e7f8f2;

            color: #087f5b;

            font-weight: 800;

            font-size: 11px;

        }


        .role-badge {

            display: inline-block;

            padding: 5px 10px;

            border-radius: 20px;

            background: #e5f5ff;

            color: #1769aa;

            font-size: 11px;

            font-weight: 800;

        }


        .actions {

            display: flex;

            gap: 7px;

        }


        .action-btn {

            border: none;

            padding: 8px 12px;

            border-radius: 9px;

            font-size: 12px;

            font-weight: 800;

            cursor: pointer;

            transition: all 0.2s ease;

        }


        .action-btn:active {

            transform:
                scale(0.90);

        }


        .btn-edit {

            background: #e5f5ff;

            color: #1769aa;

        }


        .btn-edit:hover {

            background: #ccecff;

            transform:
                translateY(-2px);

        }


        .btn-delete {

            background: #ffe8e8;

            color: #c43d3d;

        }


        .btn-delete:hover {

            background: #ffd4d4;

            transform:
                translateY(-2px);

        }


        .empty {

            text-align: center;

            padding: 35px;

            color: #829ab1;

        }


        /* =========================
           TOAST
        ========================= */

        .toast-container {

            position: fixed;

            top: 20px;

            right: 20px;

            z-index: 9999;

            width:
                min(400px, calc(100% - 40px));

        }


        .toast {

            display: flex;

            align-items: flex-start;

            gap: 12px;

            padding: 16px 18px;

            background: white;

            border-radius: 16px;

            margin-bottom: 12px;

            border-left:
                5px solid #087f5b;

            box-shadow:
                0 15px 40px
                rgba(0,0,0,0.20);

            animation:
                toastIn 0.35s ease;

        }


        .toast.error {

            border-left-color: #d64545;

        }


        .toast.warning {

            border-left-color: #f0a202;

        }


        .toast-icon {

            font-size: 21px;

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

            background: none;

            color: #829ab1;

            font-size: 18px;

            cursor: pointer;

        }


        /* =========================
           MODAL
        ========================= */

        .modal {

            display: none;

            position: fixed;

            inset: 0;

            z-index: 5000;

            align-items: center;

            justify-content: center;

            padding: 20px;

            background:
                rgba(7,40,55,0.60);

            backdrop-filter:
                blur(5px);

        }


        .modal-content {

            width: 100%;

            max-width: 500px;

            background: white;

            border-radius: 22px;

            padding: 27px;

            box-shadow:
                0 25px 70px
                rgba(0,0,0,0.25);

            animation:
                modalIn 0.25s ease;

        }


        .modal-header {

            display: flex;

            justify-content:
                space-between;

            align-items: center;

            margin-bottom: 22px;

        }


        .modal-header h2 {

            font-size: 21px;

            color: #102a43;

        }


        .close {

            width: 35px;

            height: 35px;

            border: none;

            border-radius: 10px;

            background: #f1f5f8;

            color: #627d98;

            font-size: 22px;

            cursor: pointer;

            transition: all 0.2s ease;

        }


        .close:hover {

            background: #ffe7e7;

            color: #c43d3d;

        }


        .form-group {

            margin-bottom: 17px;

        }


        .form-group label {

            display: block;

            margin-bottom: 7px;

            font-size: 13px;

            font-weight: 800;

            color: #243b53;

        }


        .form-group input {

            width: 100%;

            padding: 13px;

            border: 1px solid #c7dce8;

            border-radius: 11px;

            background: #f7fbfd;

            font-size: 14px;

            outline: none;

            transition: all 0.2s ease;

        }


        .form-group input:focus {

            background: white;

            border-color: #2f9ed1;

            box-shadow:
                0 0 0 4px
                rgba(47,158,209,0.10);

        }


        .modal-actions {

            display: flex;

            justify-content: flex-end;

            gap: 9px;

            margin-top: 22px;

        }


        .modal-btn {

            border: none;

            padding: 11px 16px;

            border-radius: 10px;

            font-weight: 800;

            cursor: pointer;

            transition: all 0.2s ease;

        }


        .modal-btn:active {

            transform:
                scale(0.94);

        }


        .btn-cancel {

            background: #edf1f4;

            color: #486581;

        }


        .btn-cancel:hover {

            background: #dfe6eb;

        }


        .btn-save {

            background: #087f5b;

            color: white;

        }


        .btn-save:hover {

            background: #066d4d;

            transform:
                translateY(-2px);

        }


        @keyframes toastIn {

            from {

                opacity: 0;

                transform:
                    translateX(30px)
                    scale(0.95);

            }

            to {

                opacity: 1;

                transform:
                    translateX(0)
                    scale(1);

            }

        }


        @keyframes toastOut {

            from {

                opacity: 1;

                transform:
                    translateX(0);

            }

            to {

                opacity: 0;

                transform:
                    translateX(30px);

            }

        }


        @keyframes modalIn {

            from {

                opacity: 0;

                transform:
                    translateY(15px)
                    scale(0.96);

            }

            to {

                opacity: 1;

                transform:
                    translateY(0)
                    scale(1);

            }

        }


        @media (max-width: 800px) {

            .stats {

                grid-template-columns: 1fr;

            }


            .topbar {

                flex-direction: column;

                align-items: flex-start;

            }


            .top-actions {

                width: 100%;

            }


            .top-btn {

                flex: 1;

                text-align: center;

            }

        }


        @media (max-width: 500px) {

            body {

                padding: 12px;

            }


            .card {

                padding: 15px;

            }


            .topbar {

                padding: 16px;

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
                📱
            </div>

            <div>

                <h1>
                    WAAPI
                </h1>

                <div class="subtitle">
                    Panel Administrator
                </div>

            </div>

        </div>


        <div class="top-actions">

            <a
                href="index.php"
                class="top-btn btn-register"
            >
                + Registrasi User
            </a>


            <button
                class="top-btn btn-logout"
                onclick="logout()"
            >
                Keluar
            </button>

        </div>

    </div>


    <!-- STAT -->

    <div class="stats">


        <div class="stat-card">

            <div class="stat-label">
                TOTAL USER
            </div>

            <div class="stat-value">
                <?= count($users) ?>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-label">
                STATUS SISTEM
            </div>

            <div class="stat-value">
                Aktif
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-label">
                ROLE ANDA
            </div>

            <div class="stat-value">
                Admin
            </div>

        </div>


    </div>


    <!-- TABLE -->

    <div class="card">


        <div class="card-header">

            <h2>
                Daftar Pengguna
            </h2>

            <span>
                Kelola akun pengguna WAAPI
            </span>

        </div>


        <div class="table-wrapper">


            <table>

                <thead>

                    <tr>

                        <th>
                            ID
                        </th>

                        <th>
                            Nama
                        </th>

                        <th>
                            Email
                        </th>

                        <th>
                            WhatsApp
                        </th>

                        <th>
                            Dibuat
                        </th>

                        <th>
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>


                <?php if (count($users) > 0): ?>


                    <?php foreach ($users as $user): ?>


                        <tr
                            id="row-<?= $user['id'] ?>"
                        >


                            <td>

                                <span class="id-badge">

                                    #<?= htmlspecialchars(
                                        $user['id']
                                    ) ?>

                                </span>

                            </td>


                            <td>

                                <strong>

                                    <?= htmlspecialchars(
                                        $user['nama']
                                    ) ?>

                                </strong>

                            </td>


                            <td>

                                <?= htmlspecialchars(
                                    $user['email']
                                ) ?>

                            </td>


                            <td>

                                <?= htmlspecialchars(
                                    $user['no_hp']
                                ) ?>

                            </td>


                            <td>

                                <?= htmlspecialchars(
                                    $user['created_at']
                                ) ?>

                            </td>


                            <td>

                                <div class="actions">


                                    <button
                                        class="action-btn btn-edit"
                                        onclick='openEditModal(
                                            <?= json_encode(
                                                $user
                                            ) ?>
                                        )'
                                    >
                                        ✏️ Edit
                                    </button>


                                    <button
                                        class="action-btn btn-delete"
                                        onclick="deleteUser(
                                            <?= $user['id'] ?>
                                        )"
                                    >
                                        🗑 Delete
                                    </button>


                                </div>

                            </td>


                        </tr>


                    <?php endforeach; ?>


                <?php else: ?>


                    <tr>

                        <td
                            colspan="6"
                            class="empty"
                        >
                            Belum ada user.
                        </td>

                    </tr>


                <?php endif; ?>


                </tbody>

            </table>


        </div>


    </div>


</div>


<!-- TOAST -->

<div
    class="toast-container"
    id="toastContainer"
></div>


<!-- MODAL EDIT -->

<div
    id="editModal"
    class="modal"
>


    <div class="modal-content">


        <div class="modal-header">

            <h2>
                ✏️ Edit User
            </h2>


            <button
                class="close"
                onclick="closeEditModal()"
            >
                ×
            </button>

        </div>


        <form id="editForm">


            <input
                type="hidden"
                id="edit_id"
                name="id"
            >


            <div class="form-group">

                <label>
                    Nama
                </label>

                <input
                    type="text"
                    id="edit_nama"
                    name="nama"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Email
                </label>

                <input
                    type="email"
                    id="edit_email"
                    name="email"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    No. WhatsApp
                </label>

                <input
                    type="text"
                    id="edit_no_hp"
                    name="no_hp"
                    required
                >

            </div>


            <div class="modal-actions">


                <button
                    type="button"
                    class="modal-btn btn-cancel"
                    onclick="closeEditModal()"
                >
                    Batal
                </button>


                <button
                    type="submit"
                    class="modal-btn btn-save"
                >
                    💾 Simpan
                </button>


            </div>


        </form>


    </div>

</div>


<script>


/*
|--------------------------------------------------------------------------
| TOAST
|--------------------------------------------------------------------------
*/

function showToast(
    title,
    message,
    type = 'success'
) {

    const container =
        document.getElementById(
            'toastContainer'
        );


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


    setTimeout(function() {

        closeToast(
            toast.querySelector(
                '.toast-close'
            )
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


    setTimeout(function() {

        toast.remove();

    }, 300);

}


/*
|--------------------------------------------------------------------------
| EDIT MODAL
|--------------------------------------------------------------------------
*/

const editModal =
    document.getElementById(
        'editModal'
    );


const editForm =
    document.getElementById(
        'editForm'
    );


function openEditModal(user) {

    document.getElementById(
        'edit_id'
    ).value = user.id;


    document.getElementById(
        'edit_nama'
    ).value = user.nama;


    document.getElementById(
        'edit_email'
    ).value = user.email;


    document.getElementById(
        'edit_no_hp'
    ).value = user.no_hp;


    editModal.style.display =
        'flex';

}


function closeEditModal() {

    editModal.style.display =
        'none';

}


/*
|--------------------------------------------------------------------------
| EDIT USER
|--------------------------------------------------------------------------
*/

editForm.addEventListener(
    'submit',
    async function(event) {

        event.preventDefault();


        const formData =
            new FormData(editForm);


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
                    'Data user berhasil diperbarui.';


                if (
                    result.whatsapp &&
                    result.whatsapp.success
                ) {

                    message +=
                        ' WhatsApp berhasil dikirim.';

                } else {

                    message +=
                        ' Tetapi WhatsApp gagal dikirim.';

                }


                closeEditModal();


                showToast(
                    'Berhasil',
                    message,
                    result.whatsapp &&
                    result.whatsapp.success
                        ? 'success'
                        : 'warning'
                );


                setTimeout(function() {

                    location.reload();

                }, 1300);


            } else {

                showToast(
                    'Gagal',
                    result.message ||
                    'Data gagal diperbarui.',
                    'error'
                );

            }


        } catch (error) {

            showToast(
                'Kesalahan',
                'Tidak dapat menghubungi server.',
                'error'
            );

        }

    }
);


/*
|--------------------------------------------------------------------------
| DELETE USER
|--------------------------------------------------------------------------
*/

async function deleteUser(id) {


    showToast(
        'Konfirmasi',
        'Memproses penghapusan user...',
        'warning'
    );


    const yakin =
        confirm(
            'Apakah Anda yakin ingin menghapus user ini?'
        );


    if (!yakin) {

        showToast(
            'Dibatalkan',
            'Penghapusan user dibatalkan.',
            'warning'
        );

        return;

    }


    const formData =
        new FormData();


    formData.append(
        'id',
        id
    );


    try {


        const response =
            await fetch(
                'api/delete.php',
                {
                    method: 'POST',
                    body: formData
                }
            );


        const result =
            await response.json();


        if (result.success) {


            const row =
                document.getElementById(
                    'row-' + id
                );


            if (row) {

                row.style.opacity =
                    '0';

                row.style.transform =
                    'translateX(20px)';

                setTimeout(function() {

                    row.remove();

                }, 300);

            }


            let message =
                'User berhasil dihapus.';


            if (
                result.whatsapp &&
                result.whatsapp.success
            ) {

                message +=
                    ' WhatsApp berhasil dikirim.';

            } else {

                message +=
                    ' Tetapi WhatsApp gagal dikirim.';

            }


            showToast(
                'Berhasil',
                message,
                result.whatsapp &&
                result.whatsapp.success
                    ? 'success'
                    : 'warning'
            );


        } else {


            showToast(
                'Gagal',
                result.message ||
                'User gagal dihapus.',
                'error'
            );

        }


    } catch (error) {


        showToast(
            'Kesalahan',
            'Tidak dapat menghubungi server.',
            'error'
        );

    }

}


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

function logout() {

    const yakin =
        confirm(
            'Apakah Anda yakin ingin keluar?'
        );


    if (!yakin) {

        return;

    }


    window.location.href =
        'logout.php';

}


/*
|--------------------------------------------------------------------------
| CLOSE MODAL WHEN CLICK OUTSIDE
|--------------------------------------------------------------------------
*/

window.addEventListener(
    'click',
    function(event) {

        if (
            event.target ===
            editModal
        ) {

            closeEditModal();

        }

    }
);


</script>


</body>

</html>