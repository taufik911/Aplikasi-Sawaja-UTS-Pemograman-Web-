<?php
require_once __DIR__ . '/includes/auth.php';
wajibLogin();
$judul = 'Menu sewa';
$halaman = 'menu';
require __DIR__ . '/includes/header.php';
?>

<section class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
            <p class="text-secondary mb-1">Menu sewa</p>
            <h1 class="section-title mb-0">Barang yang kamu butuhkan, ada di sini.</h1>
        </div>
        <input id="cariBarang" type="search" class="form-control form-control-lg search" placeholder="Cari kamera, tenda, proyektor, dan lainnya...">
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-secondary small mb-0" id="jumlahBarang">Menampilkan <?= count($barang) ?> barang</p>
        <a href="kelola-barang.php" class="btn btn-sm btn-outline-dark">Kelola barang</a>

    </div>

    <div class="row g-4" id="daftarBarang">
        <?php foreach ($barang as $b): ?>
            <div class="col-sm-6 col-lg-4 barang-item" data-nama="<?= htmlspecialchars(strtolower($b['nama'])) ?>">
                <div class="product-card">
                    <div class="product-img">
                        <span><?= $b['ikon'] ?></span>
                        <span class="badge-tersedia"><?= htmlspecialchars($b['status']) ?></span>
                    </div>
                    <div class="p-3">
                        <small class="text-secondary"><?= htmlspecialchars($b['kategori']) ?></small>
                        <h2 class="h5 fw-bold mt-1"><?= htmlspecialchars($b['nama']) ?></h2>
                        <p class="price mb-0">Rp<?= number_format($b['harga_per_hari'], 0, ',', '.') ?> <small class="fw-normal text-secondary">/ hari</small></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <p id="kosong" class="text-secondary mt-4 d-none">Barang yang kamu cari belum tersedia. Coba kata kunci lain.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
