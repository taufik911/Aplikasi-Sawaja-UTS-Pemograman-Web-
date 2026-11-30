<?php
// Pengelolaan sesi login di sisi server (PHP session)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function sudahLogin(): bool
{
    return isset($_SESSION['login']) && $_SESSION['login'] === true;
}

// Dipanggil di halaman yang hanya boleh dibuka setelah login
function wajibLogin(): void
{
    if (!sudahLogin()) {
        header('Location: login.php');
        exit;
    }
}

// Dipanggil di halaman login dan registrasi
function jikaSudahLoginPindahKeMenu(): void
{
    if (sudahLogin()) {
        header('Location: menu.php');
        exit;
    }
}
