<?php
header("Content-Type: application/json; charset=UTF-8");
require 'Database.php';
require 'auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST')
    sendResponse(405, ['error' => 'Method tidak diizinkan']);

$b = json_decode(file_get_contents('php://input'), true);
if (!is_array($b) || !is_string($b['username'] ?? null) || !is_string($b['password'] ?? null))
    sendResponse(400, ['error' => 'username dan password wajib diisi']);

try {
    $pdo = (new Database)->connect();
    $st = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $st->execute([$b['username']]);
    $u = $st->fetch(PDO::FETCH_ASSOC);

    if (!$u || !password_verify($b['password'], $u['password']))
        sendResponse(401, ['error' => 'Login gagal']);

    $token = bin2hex(random_bytes(32));
    $pdo->prepare("INSERT INTO api_tokens(token, user_id, expired_at)
                   VALUES(?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))")
        ->execute([$token, $u['id']]);
    sendResponse(200, ['token' => $token]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    sendResponse(500, ['error' => 'Terjadi kesalahan pada server']);
}
