<?php
require_once __DIR__ . '/includes/config.php';
$id = (int)($_GET['id'] ?? 0);
$info = $informasi[$id] ?? null;
$judul = $info['judul'] ?? 'Informasi tidak ditemukan';
$halaman = 'detail';
require __DIR__ . '/includes/header.php';
?>
<section class="container py-5" style="max-width: 760px;">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
            <li class="breadcrumb-item active">Detail informasi</li>
        </ol>
    </nav>

    <?php if ($info): ?>
        <h1 class="fw-bold mb-3"><?= htmlspecialchars($info['judul']) ?></h1>
        <p class="lead text-secondary"><?= htmlspecialchars($info['ringkas']) ?></p>
        <p><?= htmlspecialchars($info['isi']) ?></p>
    <?php else: ?>
        <div class="alert alert-warning">Informasi yang kamu cari tidak tersedia. Pilih informasi dari halaman utama.</div>
    <?php endif; ?>

    <a href="index.php#tentang" class="btn btn-outline-dark mt-3">Kembali ke beranda</a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
