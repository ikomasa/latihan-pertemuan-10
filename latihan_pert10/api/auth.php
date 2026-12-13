<?php
// Fungsi respons dan autentikasi, dipakai oleh buku.php dan login.php

function sendResponse(int $status, $data = null): void {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function authApiKey(): void {
    $key = $_SERVER['HTTP_X_API_KEY'] ?? '';
    if (!hash_equals(API_KEY, $key))
        sendResponse(401, ['error' => 'API key tidak valid']);
}

// Token harus valid; mengembalikan role pemilik token
function authToken(PDO $pdo): string {
    $h = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (!preg_match('/^Bearer\s+(\w+)$/', $h, $mt))
        sendResponse(401, ['error' => 'Token tidak ada']);

    $st = $pdo->prepare("SELECT u.role FROM api_tokens t JOIN users u ON u.id = t.user_id
                         WHERE t.token = ? AND t.expired_at > NOW()");
    $st->execute([$mt[1]]);
    $role = $st->fetchColumn();
    if ($role === false)
        sendResponse(401, ['error' => 'Token tidak valid atau kedaluwarsa']);
    return $role;
}

// Sama seperti web: hanya editor dan admin yang boleh mengubah buku
function authEditor(PDO $pdo): void {
    if (!in_array(authToken($pdo), ['editor', 'admin'], true))
        sendResponse(403, ['error' => 'Akses ditolak']);
}
