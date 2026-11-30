<?php
// CRUD API Barang (PHP native). Data disimpan di data/barang.json
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

define('FILE_DATA', __DIR__ . '/../data/barang.json');
define('FIELD_BOLEH_DIUBAH', ['nama', 'kategori', 'harga_per_hari', 'status', 'ikon']);

function kirim(int $status, array $isi): void
{
    http_response_code($status);
    echo json_encode($isi, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function bacaData(): array
{
    return json_decode(file_get_contents(FILE_DATA), true) ?? [];
}

function simpanData(array $data): void
{
    file_put_contents(FILE_DATA, json_encode(array_values($data), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
}

function cariIndex(array $data, int $id): int
{
    foreach ($data as $i => $item) {
        if ((int)$item['id'] === $id) {
            return $i;
        }
    }
    return -1;
}

function validasi(array $input): ?string
{
    if (trim((string)($input['nama'] ?? '')) === '') return 'Nama barang wajib diisi.';
    if (trim((string)($input['kategori'] ?? '')) === '') return 'Kategori wajib diisi.';
    if (!isset($input['harga_per_hari']) || !is_numeric($input['harga_per_hari']) || $input['harga_per_hari'] <= 0) {
        return 'Harga per hari harus berupa angka lebih dari 0.';
    }
    return null;
}

$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$data = bacaData();
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$input = json_decode(file_get_contents('php://input'), true) ?? [];

switch ($method) {
    case 'GET':
        if ($id === null) {
            kirim(200, ['status' => true, 'total' => count($data), 'data' => array_values($data)]);
        }
        $i = cariIndex($data, $id);
        if ($i === -1) kirim(404, ['status' => false, 'pesan' => 'Barang tidak ditemukan.']);
        kirim(200, ['status' => true, 'data' => $data[$i]]);

    case 'POST':
        if ($err = validasi($input)) kirim(422, ['status' => false, 'pesan' => $err]);
        $idBaru = $data ? max(array_column($data, 'id')) + 1 : 1;
        $item = [
            'id'             => $idBaru,
            'nama'           => trim($input['nama']),
            'kategori'       => trim($input['kategori']),
            'harga_per_hari' => (int)$input['harga_per_hari'],
            'status'         => $input['status'] ?? 'Tersedia',
            'ikon'           => $input['ikon'] ?? '📦',
        ];
        $data[] = $item;
        simpanData($data);
        kirim(201, ['status' => true, 'pesan' => 'Barang berhasil ditambahkan.', 'data' => $item]);

    case 'PUT':
        if ($id === null) kirim(400, ['status' => false, 'pesan' => 'Parameter id wajib diisi.']);
        $i = cariIndex($data, $id);
        if ($i === -1) kirim(404, ['status' => false, 'pesan' => 'Barang tidak ditemukan.']);
        $perubahan = array_intersect_key($input, array_flip(FIELD_BOLEH_DIUBAH));
        $gabung = array_merge($data[$i], $perubahan);
        if ($err = validasi($gabung)) kirim(422, ['status' => false, 'pesan' => $err]);
        $gabung['harga_per_hari'] = (int)$gabung['harga_per_hari'];
        $data[$i] = $gabung;
        simpanData($data);
        kirim(200, ['status' => true, 'pesan' => 'Barang berhasil diperbarui.', 'data' => $gabung]);

    case 'DELETE':
        if ($id === null) kirim(400, ['status' => false, 'pesan' => 'Parameter id wajib diisi.']);
        $i = cariIndex($data, $id);
        if ($i === -1) kirim(404, ['status' => false, 'pesan' => 'Barang tidak ditemukan.']);
        $dihapus = $data[$i];
        unset($data[$i]);
        simpanData($data);
        kirim(200, ['status' => true, 'pesan' => 'Barang berhasil dihapus.', 'data' => $dihapus]);

    default:
        kirim(405, ['status' => false, 'pesan' => 'Metode tidak didukung.']);
}
