<?php
require_once __DIR__ . '/includes/auth.php';
jikaSudahLoginPindahKeMenu();
$judul = 'Masuk';
$halaman = 'login';
require __DIR__ . '/includes/header.php';
?>
<div class="row g-0 auth-row">
    <aside class="col-lg-5 auth-side d-none d-lg-flex flex-column justify-content-between p-5">
        <div>
            <p class="tagline small fw-semibold mb-4">Sewa seperlunya. Nikmati sepenuhnya.</p>
            <h2 class="display-5 fw-bold">Senang kamu kembali.</h2>
            <p class="mt-3 opacity-75">Masuk dan lanjutkan rencanamu. Barang yang kamu butuhkan sudah menunggu.</p>
        </div>
        <p class="small mb-0">Terawat. Fleksibel. Siap untukmu.</p>
    </aside>

    <section class="col-lg-7 d-flex align-items-center justify-content-center p-4">
        <div class="auth-form">
            <h1 class="h2 fw-bold">Selamat datang kembali</h1>
            <p class="text-secondary mb-4">Masuk untuk mengelola kebutuhan sewamu.</p>

            <div id="pesanLogin" class="alert alert-danger d-none" role="alert"></div>

            <form id="formLogin" novalidate>
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Alamat email</label>
                    <input id="email" type="email" class="form-control form-control-lg" placeholder="nama@email.com">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Kata sandi</label>
                    <input id="password" type="password" class="form-control form-control-lg" placeholder="Masukkan kata sandi">
                </div>
                <button class="btn btn-sewaja btn-lg w-100" type="submit">Masuk</button>
            </form>

            <p class="text-center small mt-4">Belum punya akun? <a href="register.php" class="fw-semibold">Daftar sekarang</a></p>
            <p class="small text-secondary mt-4 mb-0">Akun demo: admin@sewaja.com / 12345678</p>
        </div>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
