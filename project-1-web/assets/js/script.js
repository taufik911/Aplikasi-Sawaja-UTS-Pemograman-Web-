const AKUN_DEMO = { email: 'admin@sewaja.com', password: '12345678' };

function tampilkanPesan(elemen, teks) {
    elemen.textContent = teks;
    elemen.classList.remove('d-none');
}

function masukKeMenu(email) {
    // Sesi login disimpan di server (PHP session), lalu pindah ke menu
    fetch('login_proses.php', {
        method: 'POST',
        body: new URLSearchParams({ email: email })
    })
        .then(res => res.json())
        .then(data => {
            if (data.status) location.href = 'menu.php';
        });
}

// ===== Validasi Login (struktur percabangan if) =====
const formLogin = document.getElementById('formLogin');
if (formLogin) {
    formLogin.addEventListener('submit', function (e) {
        e.preventDefault();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const pesan = document.getElementById('pesanLogin');
        const akunTerdaftar = JSON.parse(localStorage.getItem('sewaja_users') || '[]')
            .find(u => u.email === email && u.password === password);

        if (email === '' || password === '') {
            tampilkanPesan(pesan, 'Email dan kata sandi wajib diisi.');
        } else if (email === AKUN_DEMO.email && password === AKUN_DEMO.password) {
            masukKeMenu(email);
        } else if (akunTerdaftar) {
            masukKeMenu(email);
        } else {
            tampilkanPesan(pesan, 'Email atau kata sandi salah.');
        }
    });
}

// ===== Validasi Registrasi =====
const formDaftar = document.getElementById('formDaftar');
if (formDaftar) {
    formDaftar.addEventListener('submit', function (e) {
        e.preventDefault();
        const nama = document.getElementById('namaLengkap').value.trim();
        const email = document.getElementById('emailDaftar').value.trim();
        const whatsapp = document.getElementById('whatsapp').value.trim();
        const password = document.getElementById('passwordDaftar').value;
        const konfirmasi = document.getElementById('konfirmasi').value;
        const setuju = document.getElementById('setuju').checked;
        const pesan = document.getElementById('pesanDaftar');
        const users = JSON.parse(localStorage.getItem('sewaja_users') || '[]');

        if (!nama || !email || !whatsapp || !password || !konfirmasi) {
            tampilkanPesan(pesan, 'Semua kolom wajib diisi.');
        } else if (password.length < 8) {
            tampilkanPesan(pesan, 'Kata sandi minimal 8 karakter.');
        } else if (password !== konfirmasi) {
            tampilkanPesan(pesan, 'Konfirmasi kata sandi tidak sama.');
        } else if (!setuju) {
            tampilkanPesan(pesan, 'Setujui syarat dan ketentuan untuk melanjutkan.');
        } else if (email === AKUN_DEMO.email || users.some(u => u.email === email)) {
            tampilkanPesan(pesan, 'Email sudah terdaftar. Silakan masuk.');
        } else {
            users.push({ nama, email, whatsapp, password });
            localStorage.setItem('sewaja_users', JSON.stringify(users));
            alert('Akun berhasil dibuat. Silakan masuk.');
            location.href = 'login.php';
        }
    });
}

// ===== Pencarian barang di Menu sewa =====
const cariBarang = document.getElementById('cariBarang');
if (cariBarang) {
    cariBarang.addEventListener('input', function () {
        const kata = this.value.trim().toLowerCase();
        let tampak = 0;
        document.querySelectorAll('.barang-item').forEach(function (item) {
            const cocok = item.dataset.nama.includes(kata);
            item.classList.toggle('d-none', !cocok);
            if (cocok) tampak++;
        });
        document.getElementById('kosong').classList.toggle('d-none', tampak > 0);
        document.getElementById('jumlahBarang').textContent = 'Menampilkan ' + tampak + ' barang';
    });
}


