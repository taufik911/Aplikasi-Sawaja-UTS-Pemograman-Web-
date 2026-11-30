# SEWAJA: Project 1 (Web) dan Project 2 (CRUD API)

**Nama:** TAUFIK HIDAYAT
**NPM:** 25552011096
**Kelas:** TIF RP 24B

Sewa barang untuk kebutuhan kerja, liburan, dan acara. Project ini dibuat dengan HTML, CSS, Bootstrap 5, JavaScript, dan PHP native.

## Struktur repository

```
sewaja/
├── project-1-web/          # Project 1: website SEWAJA
│   ├── includes/           # config (data dummy & footer), header, footer
│   ├── assets/css/         # style.css
│   ├── assets/js/          # script.js (validasi login & registrasi)
│   ├── index.php           # Halaman Utama
│   ├── detail.php          # Halaman Detail Informasi
│   ├── login.php           # Halaman Login
│   ├── register.php        # Halaman Registrasi
│   └── menu.php            # Halaman Menu Utama (setelah login)
├── project-2-api/          # Project 2: CRUD API
│   ├── api/barang.php      # Endpoint CRUD
│   └── data/barang.json    # Data dummy (sama dengan Project 1)
└── README.md
```

## Cara menjalankan

**Project 1 (web)**

```bash
cd project-1-web
php -S localhost:8000
```

Buka `http://localhost:8000`. Untuk masuk, gunakan akun demo `admin@sewaja.com` / `12345678`, atau daftar akun baru di halaman Registrasi.

**Project 2 (API)**

```bash
cd project-2-api
php -S localhost:8001
```

Endpoint: `http://localhost:8001/api/barang.php`

| Method | Endpoint | Fungsi |
|--------|----------|--------|
| GET | `/api/barang.php` | Ambil semua barang |
| GET | `/api/barang.php?id=1` | Ambil satu barang |
| POST | `/api/barang.php` | Tambah barang (body JSON) |
| PUT | `/api/barang.php?id=1` | Ubah barang (body JSON) |
| DELETE | `/api/barang.php?id=1` | Hapus barang |

Contoh body JSON untuk POST:

```json
{
    "nama": "Speaker Bluetooth",
    "kategori": "Perlengkapan acara",
    "harga_per_hari": 50000
}
```

## Screenshot Project 1

Halaman Utama
![Halaman Utama](screenshots/halaman-utama.png.png)

Halaman Detail Informasi
![Halaman Detail](screenshots/halaman-detail.png.png)

Halaman Login
![Halaman Login](screenshots/halaman-login.png)

Halaman Registrasi
![Halaman Registrasi](screenshots/halaman-registerasi.png)

Halaman Menu Utama
![Halaman Menu](screenshots/halaman-menu.png)

## Hasil uji Project 2 (Postman / Bruno)

GET semua barang
![GET semua](screenshots/ambil-semua-barang.png)

POST tambah barang
![POST](screenshots/tambah-barang.png)

PUT ubah barang
![PUT](screenshots/ubah-barang.png)

DELETE hapus barang
![DELETE](screenshots/hapus-barang.png)

---

@Copyright by 25552011096_TAUFIK-HIDAYAT_TIF-RP-24B
