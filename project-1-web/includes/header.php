<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';
$judul   = $judul ?? 'SEWAJA';
$halaman = $halaman ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($judul) ?> | SEWAJA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg sewaja-nav sticky-top">
    <div class="container">
        <a class="navbar-brand brand" href="index.php">SEWAJA</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuNav">
            <ul class="navbar-nav mx-auto gap-lg-4">
                <li class="nav-item"><a class="nav-link <?= $halaman === 'index' ? 'active' : '' ?>" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link <?= $halaman === 'menu' ? 'active' : '' ?>" href="menu.php">Menu sewa</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#cara">Cara sewa</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#tentang">Tentang kami</a></li>
            </ul>
            <div class="d-flex gap-2">
                <?php if (sudahLogin()): ?>
                    <a class="btn btn-outline-dark" href="logout.php">Keluar</a>
                <?php else: ?>
                    <a class="btn btn-outline-dark" href="login.php">Masuk</a>
                    <a class="btn btn-sewaja" href="register.php">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<main>
