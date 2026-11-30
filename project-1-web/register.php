<?php
require_once __DIR__ . '/includes/auth.php';
jikaSudahLoginPindahKeMenu();
$judul = 'Daftar';
$halaman = 'register';
require __DIR__ . '/includes/header.php';
?>
<div class="row g-0 auth-row">
    <aside class="col-lg-5 auth-side d-none d-lg-flex flex-column justify-content-between p-5">
        <div>
            <p class="tagline small fw-semibold mb-4">Sewa seperlunya. Nikmati sepenuhnya.</p>
            <h2 class="display-5 fw-bold">Rencana hebat dimulai di sini.</h2>
            <p class="mt-3 opacity-75">Satu akun untuk semua kebutuhan sewa. Lebih praktis, lebih hemat, lebih banyak cerita.</p>
        </div>
        <p class="small mb-0">Terawat. Fleksibel. Siap untukmu.</p>
    </aside>

    <section class="col-lg-7 d-flex align-items-center justify-content-center p-4">
        <div class="auth-form">
            <h1 class="h2 fw-bold">Buat akun SEWAJA</h1>
            <p class="text-secondary mb-4">Daftar sebentar, nikmati banyak kemudahan.</p>

            <div id="pesanDaftar" class="alert alert-danger d-none" role="alert"></div>

            <form id="formDaftar" novalidate>
                <div class="mb-3">
                    <label for="namaLengkap" class="form-label fw-semibold">Nama lengkap</label>
                    <input id="namaLengkap" type="text" class="form-control form-control-lg" placeholder="Masukkan nama lengkap">
                </div>
                <div class="mb-3">
                    <label for="emailDaftar" class="form-label fw-semibold">Alamat email</label>
                    <input id="emailDaftar" type="email" class="form-control form-control-lg" placeholder="nama@email.com">
                </div>
                <div class="mb-3">
                    <label for="whatsapp" class="form-label fw-semibold">Nomor WhatsApp</label>
                    <input id="whatsapp" type="tel" class="form-control form-control-lg" placeholder="08xxxxxxxxxx">
                </div>
                <div class="mb-3">
                    <label for="passwordDaftar" class="form-label fw-semibold">Kata sandi</label>
                    <input id="passwordDaftar" type="password" class="form-control form-control-lg" placeholder="Buat kata sandi">
                    <div class="form-text">Gunakan minimal 8 karakter.</div>
                </div>
                <div class="mb-3">
                    <label for="konfirmasi" class="form-label fw-semibold">Konfirmasi kata sandi</label>
                    <input id="konfirmasi" type="password" class="form-control form-control-lg" placeholder="Ulangi kata sandi">
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="setuju">
                    <label class="form-check-label small" for="setuju">Saya menyetujui Syarat &amp; Ketentuan serta Kebijakan Privasi SEWAJA.</label>
                </div>
                <button class="btn btn-sewaja btn-lg w-100" type="submit">Buat akun</button>
            </form>

            <p class="text-center small mt-4">Sudah punya akun? <a href="login.php" class="fw-semibold">Masuk</a></p>
        </div>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
