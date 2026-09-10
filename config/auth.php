<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn()
{
    return isset($_SESSION['user']);
}

function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function requireAdmin()
{
    requireLogin();

    if ($_SESSION['user']['role'] !== 'admin') {
        http_response_code(403);

        echo '403 Forbidden - Anda tidak memiliki akses.';
        exit;
    }
}

function currentUser()
{
    return $_SESSION['user'] ?? null;
}