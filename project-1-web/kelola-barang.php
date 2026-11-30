<?php
require_once __DIR__ . '/includes/auth.php';
wajibLogin();
$judul = 'Kelola barang';
$halaman = 'kelola';
require __DIR__ . '/includes/header.php';
?>
<section class="container py-5">
    <h1 class="section-title mb-1">Kelola barang</h1>
    <p class="text-secondary mb-4">Tambah, ubah, atau hapus barang. Perubahan langsung tampil di Menu sewa.</p>

    <div id="pesanKelola" class="alert d-none" role="alert"></div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="product-card p-4">
                <h2 class="h5 fw-bold mb-3" id="judulForm">Tambah barang</h2>
                <form id="formBarang" novalidate>
                    <input type="hidden" id="idBarang">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="namaBarang">Nama barang</label>
                        <input class="form-control" id="namaBarang" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="kategoriBarang">Kategori</label>
                        <input class="form-control" id="kategoriBarang" list="daftarKategori" required>
                        <datalist id="daftarKategori">
                            <option>Kamera &amp; gadget</option>
                            <option>Outdoor &amp; camping</option>
                            <option>Perlengkapan acara</option>
                            <option>Alat rumah &amp; kerja</option>
                        </datalist>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="hargaBarang">Harga per hari (Rp)</label>
                        <input class="form-control" id="hargaBarang" type="number" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="ikonBarang">Ikon</label>
                        <input class="form-control" id="ikonBarang" placeholder="Contoh: 📷">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="statusBarang">Status</label>
                        <select class="form-select" id="statusBarang">
                            <option>Tersedia</option>
                            <option>Tidak tersedia</option>
                        </select>
                    </div>
                    <button class="btn btn-sewaja w-100" type="submit" id="tombolSimpan">Simpan barang</button>
                    <button class="btn btn-outline-dark w-100 mt-2 d-none" type="button" id="tombolBatal">Batal ubah</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="table-responsive">
                <table class="table align-middle bg-white">
                    <thead>
                        <tr>
                            <th>Ikon</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga/hari</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="tabelBarang"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<script>
    const API_BARANG = 'api/barang.php';
    let daftarBarang = [];
    const formBarang = document.getElementById('formBarang');
    const tabelBarang = document.getElementById('tabelBarang');
    const pesanKelola = document.getElementById('pesanKelola');

    function tampilPesanKelola(teks, jenis) {
        pesanKelola.className = 'alert alert-' + jenis;
        pesanKelola.textContent = teks;
    }

    function escapeHtml(teks) {
        return String(teks).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    async function muatBarang() {
        const res = await fetch(API_BARANG);
        const json = await res.json();
        daftarBarang = json.data;
        tabelBarang.innerHTML = daftarBarang.map(function (b) {
            return `
                <tr>
                    <td class="fs-4">${escapeHtml(b.ikon)}</td>
                    <td class="fw-semibold">${escapeHtml(b.nama)}</td>
                    <td>${escapeHtml(b.kategori)}</td>
                    <td>Rp${Number(b.harga_per_hari).toLocaleString('id-ID')}</td>
                    <td>${escapeHtml(b.status)}</td>
                    <td class="text-nowrap text-end">
                        <button class="btn btn-sm btn-outline-dark" onclick="isiForm(${b.id})">Ubah</button>
                        <button class="btn btn-sm btn-outline-danger" onclick="hapusBarang(${b.id})">Hapus</button>
                    </td>
                </tr>`;
        }).join('');
    }

    function resetForm() {
        formBarang.reset();
        document.getElementById('idBarang').value = '';
        document.getElementById('judulForm').textContent = 'Tambah barang';
        document.getElementById('tombolSimpan').textContent = 'Simpan barang';
        document.getElementById('tombolBatal').classList.add('d-none');
    }

    function isiForm(id) {
        const b = daftarBarang.find(function (item) { return item.id === id; });
        if (!b) return;
        document.getElementById('idBarang').value = b.id;
        document.getElementById('namaBarang').value = b.nama;
        document.getElementById('kategoriBarang').value = b.kategori;
        document.getElementById('hargaBarang').value = b.harga_per_hari;
        document.getElementById('ikonBarang').value = b.ikon;
        document.getElementById('statusBarang').value = b.status;
        document.getElementById('judulForm').textContent = 'Ubah barang';
        document.getElementById('tombolSimpan').textContent = 'Simpan perubahan';
        document.getElementById('tombolBatal').classList.remove('d-none');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    async function hapusBarang(id) {
        if (!confirm('Hapus barang ini?')) return;
        const res = await fetch(API_BARANG + '?id=' + id, { method: 'DELETE' });
        const json = await res.json();
        if (String(document.getElementById('idBarang').value) === String(id)) resetForm();
        tampilPesanKelola(json.pesan, json.status ? 'success' : 'danger');
        muatBarang();
    }

    formBarang.addEventListener('submit', async function (e) {
        e.preventDefault();
        const id = document.getElementById('idBarang').value;
        const data = {
            nama: document.getElementById('namaBarang').value.trim(),
            kategori: document.getElementById('kategoriBarang').value.trim(),
            harga_per_hari: Number(document.getElementById('hargaBarang').value),
            ikon: document.getElementById('ikonBarang').value.trim() || '📦',
            status: document.getElementById('statusBarang').value
        };
        const res = await fetch(id ? API_BARANG + '?id=' + id : API_BARANG, {
            method: id ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        const json = await res.json();
        if (json.status) {
            tampilPesanKelola(json.pesan, 'success');
            resetForm();
            muatBarang();
        } else {
            tampilPesanKelola(json.pesan, 'danger');
        }
    });

    document.getElementById('tombolBatal').addEventListener('click', resetForm);

    muatBarang();
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
