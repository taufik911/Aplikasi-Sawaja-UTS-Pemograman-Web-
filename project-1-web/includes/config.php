<?php
// Identitas footer: ganti dengan data kamu
$npm   = '25552011096';
$nama  = 'TAUFIK HIDAYAT';
$kelas = 'TIF RP 24B';

// Data barang: sumber yang sama dengan CRUD (project-2-api/data/barang.json)
$barang = json_decode(file_get_contents(__DIR__ . '/../../project-2-api/data/barang.json'), true) ?? [];

// Informasi di Halaman Utama, ditampilkan lengkap di Halaman Detail
$informasi = [
    1 => [
        'judul'   => 'Barang terawat & siap pakai',
        'ringkas' => 'Setiap barang dicek dan dibersihkan sebelum diserahkan.',
        'isi'     => 'Tim SEWAJA memeriksa kelengkapan dan kondisi barang sebelum dikirim. Kamu tinggal memakainya.',
    ],
    2 => [
        'judul'   => 'Harga transparan, tanpa kejutan',
        'ringkas' => 'Harga per hari sudah jelas sejak awal.',
        'isi'     => 'Estimasi biaya dihitung dari harga per hari dan durasi sewa. Ketentuan jaminan dan biaya pengiriman dikonfirmasi sebelum pesanan dibuat.',
    ],
    3 => [
        'judul'   => 'Durasi fleksibel sesuai kebutuhan',
        'ringkas' => 'Sewa sesuai durasi yang kamu butuhkan.',
        'isi'     => 'Mau sewa sehari untuk acara atau seminggu untuk proyek? Atur sendiri tanggal dan durasinya, lalu tim kami konfirmasi ketersediaan.',
    ],
];
