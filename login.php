<?php

require_once __DIR__ . '/config/auth.php';

if (isLoggedIn()) {
    if ($_SESSION['user']['role'] === 'admin') {
        header('Location: manage.php');
    } else {
        header('Location: account.php');
    }

    exit;
}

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
        }

        body {
            margin: 0;
            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 20px;

            background: linear-gradient(
                135deg,
                #eefcf7,
                #dcece6
            );

            font-family: Arial, sans-serif;
            color: #18342d;
        }

        .login-card {
            width: 100%;
            max-width: 430px;

            background: white;

            padding: 35px;

            border-radius: 18px;

            box-shadow:
                0 15px 40px rgba(0, 0, 0, 0.10);
        }

        h1 {
            margin: 0 0 8px;

            font-family: Georgia, serif;

            font-size: 32px;
        }

        .subtitle {
            color: #6b7e77;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;

            margin-bottom: 8px;

            font-weight: bold;
        }

        input {
            width: 100%;

            padding: 14px;

            border: 1px solid #d3e0db;

            border-radius: 9px;

            font-size: 15px;
        }

        input:focus {
            outline: none;

            border-color: #168a68;
        }

        button {
            width: 100%;

            padding: 14px;

            border: none;

            border-radius: 9px;

            background: #168a68;

            color: white;

            font-size: 15px;

            font-weight: bold;

            cursor: pointer;
        }

        button:hover {
            background: #117456;
        }

        .register-link {
            text-align: center;

            margin-top: 22px;
        }

        .register-link a {
            color: #168a68;

            font-weight: bold;

            text-decoration: none;
        }

        .notification {
            display: none;

            padding: 13px;

            margin-bottom: 20px;

            border-radius: 9px;
        }

        .error {
            display: block;

            background: #ffe4e4;

            color: #a52a2a;
        }

    </style>

</head>

<body>

<div class="login-card">

    <h1>Login</h1>

    <div class="subtitle">
        Masuk ke akun WAAPI Anda.
    </div>

    <div
        id="notification"
        class="notification"
    ></div>

    <form id="loginForm">

        <div class="form-group">

            <label for="email">
                Email
            </label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Masukkan email"
                required
            >

        </div>

        <div class="form-group">

            <label for="password">
                Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

        </div>

        <button type="submit">
            Login
        </button>

    </form>

    <div class="register-link">

        Belum punya akun?

        <a href="index.php">
            Registrasi
        </a>

    </div>

</div>

<script>

const loginForm =
    document.getElementById('loginForm');

const notification =
    document.getElementById('notification');

loginForm.addEventListener(
    'submit',
    async function(event) {

        event.preventDefault();

        notification.className =
            'notification';

        const formData =
            new FormData(loginForm);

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

                if (result.role === 'admin') {

                    window.location.href =
                        'manage.php';

                } else {

                    window.location.href =
                        'account.php';

                }

            } else {

                notification.className =
                    'notification error';

                notification.textContent =
                    result.message;

            }

        } catch (error) {

            notification.className =
                'notification error';

            notification.textContent =
                'Terjadi kesalahan pada server.';

        }

    }
);

</script>

</body>

</html>