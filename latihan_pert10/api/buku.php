<?php
header("Content-Type: application/json; charset=UTF-8");
require 'config.php';
require 'Database.php';
require 'BukuModel.php';
require 'auth.php';

// Validasi input untuk POST dan PUT
function validasi(array $b): void {
    foreach (['judul', 'penulis'] as $f)
        if (!isset($b[$f]) || !is_string($b[$f]) || trim($b[$f]) === '')
            sendResponse(400, ['error' => "$f wajib diisi"]);

    $tahun = $b['tahun'] ?? '';
    if (!(is_int($tahun) || is_string($tahun)) || !preg_match('/^\d{4}$/D', (string)$tahun))
        sendResponse(422, ['error' => 'tahun harus 4 digit angka']);
    if ($tahun < 1900 || $tahun > (int)date('Y'))      // aturan yang sama dengan web
        sendResponse(422, ['error' => 'tahun tidak valid']);

    $stok = $b['stok'] ?? 0;
    if (!(is_int($stok) || is_string($stok)) || !preg_match('/^\d{1,9}$/D', (string)$stok))
        sendResponse(422, ['error' => 'stok harus angka dan tidak boleh negatif']);
}

function handleGet(Buku $m, ?int $id): void {
    if ($id === null) sendResponse(200, $m->semua());
    $row = $m->cari($id);
    if ($row) sendResponse(200, $row);
    sendResponse(404, ['error' => 'Data tidak ditemukan']);
}

function handlePost(Buku $m, array $b): void {
    validasi($b);
    $b['stok'] = $b['stok'] ?? 0;
    $new = $m->tambah($b);
    sendResponse(201, ['id' => $new, 'pesan' => 'Data dibuat']);
}

function handlePut(Buku $m, ?int $id, array $b): void {
    $lama = $id ? $m->cari($id) : false;
    if (!$lama)
        sendResponse(404, ['error' => 'Data tidak ditemukan']);
    validasi($b);
    $b['stok'] = $b['stok'] ?? $lama['stok'];   // stok tidak dikirim = tetap
    $m->ubah($id, $b);
    sendResponse(200, ['pesan' => 'Data diubah']);
}

function handleDelete(Buku $m, ?int $id): void {
    if (!$id || !$m->cari($id))
        sendResponse(404, ['error' => 'Data tidak ditemukan']);
    $m->hapus($id);
    sendResponse(200, ['pesan' => 'Data dihapus']);
}

try {
    $pdo    = (new Database)->connect();
    $m      = new Buku($pdo);
    $id     = isset($_GET['id']) ? (int)$_GET['id'] : null;
    $body   = json_decode(file_get_contents('php://input'), true);
    if (!is_array($body)) $body = [];

    switch ($_SERVER['REQUEST_METHOD']) {
        case 'GET':    authApiKey();    handleGet($m, $id);          break;
        case 'POST':   authEditor($pdo); handlePost($m, $body);       break;
        case 'PUT':    authEditor($pdo); handlePut($m, $id, $body);   break;
        case 'DELETE': authEditor($pdo); handleDelete($m, $id);       break;
        default:       sendResponse(405, ['error' => 'Method tidak diizinkan']);
    }
} catch (PDOException $e) {
    error_log($e->getMessage());   // detail hanya dicatat di log server
    sendResponse(500, ['error' => 'Terjadi kesalahan pada server']);
}
