<?php
$judul = 'Beranda';
$halaman = 'index';
require __DIR__ . '/includes/header.php';
?>
<section class="container py-5">
    <div class="row align-items-center g-5 py-lg-4">
        <div class="col-lg-6">
            <p class="fw-semibold text-secondary mb-3">Sewa lebih mudah. Hidup lebih leluasa.</p>
            <h1 class="hero-title fw-bold">Butuh barang? Sewa aja di SEWAJA.</h1>
            <p class="lead text-secondary my-4">Dari rencana kecil sampai momen besar. Temukan barang yang kamu butuhkan, tanpa harus memiliki semuanya.</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="login.php" class="btn btn-sewaja btn-lg">Jelajahi barang</a>
                <a href="#cara" class="btn btn-outline-dark btn-lg">Cara menyewa</a>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="hero-panel">
                <div class="hero-icons"><span>📷</span><span>⛺</span><span>🔊</span></div>
                <h2 class="h3 fw-bold mb-1">Pakai seperlunya.</h2>
                <p class="mb-0 opacity-75">Lebih hemat, lebih banyak cerita.</p>
            </div>
        </div>
    </div>
</section>

<section class="container py-5" id="tentang">
    <h2 class="section-title mb-4">Lebih banyak pengalaman. Lebih sedikit kepemilikan.</h2>
    <div class="row g-4">
        <?php foreach ($informasi as $idInfo => $info): ?>
            <div class="col-md-4">
                <a class="info-card" href="detail.php?id=<?= $idInfo ?>">
                    <h3 class="h5 fw-bold"><?= htmlspecialchars($info['judul']) ?></h3>
                    <p class="text-secondary mb-3"><?= htmlspecialchars($info['ringkas']) ?></p>
                    <span class="fw-semibold">Lihat detail</span>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="container py-5" id="cara">
    <h2 class="section-title mb-4">Sewa tanpa ribet dalam tiga langkah.</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="step-num">01</div>
            <h3 class="h5 fw-bold">Temukan barangmu</h3>
            <p class="text-secondary">Pilih barang dan cek detailnya.</p>
        </div>
        <div class="col-md-4">
            <div class="step-num">02</div>
            <h3 class="h5 fw-bold">Tentukan waktu</h3>
            <p class="text-secondary">Sesuaikan tanggal dan durasi sewa.</p>
        </div>
        <div class="col-md-4">
            <div class="step-num">03</div>
            <h3 class="h5 fw-bold">Siap dipakai</h3>
            <p class="text-secondary">Konfirmasi, terima, lalu nikmati.</p>
        </div>
    </div>
</section>

<section class="container pb-5">
    <div class="cta-band d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 p-4 p-md-5">
        <div>
            <h2 class="h2 fw-bold mb-1">Rencana apa yang ingin kamu wujudkan?</h2>
            <p class="mb-0">Barang yang tepat, tanpa harus beli. SEWAJA dulu.</p>
        </div>
        <a href="login.php" class="btn btn-sewaja btn-lg">Cari barang sekarang</a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
