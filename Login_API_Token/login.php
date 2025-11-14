<?php
header("Content-Type: application/json");
require "config.php";
require "vendor/autoload.php";

use Firebase\JWT\JWT;

// Tangkap JSON dari request
$json = file_get_contents("php://input");
$data = json_decode($json, true);

// Validasi input
$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

if (!$username || !$password) {
    echo json_encode(["status" => false, "message" => "Username dan password wajib diisi"]);
    exit;
}

// Cek user di database
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => false, "message" => "Username tidak ditemukan"]);
    exit;
}

$user = $result->fetch_assoc();

// Verifikasi password
if (!password_verify($password, $user['password'])) {
    echo json_encode(["status" => false, "message" => "Password salah"]);
    exit;
}

$secret_key = "KEY_RAHASIA_KAMU"; // pastikan sama dengan config.php

$payload = [
    "iss" => "localhost",
    "aud" => "localhost",
    "iat" => time(),
    "exp" => time() + 3600,
    "user_id" => $user['id'],
];

// Generate token
$jwt = JWT::encode($payload, $secret_key, 'HS256');

// Kirim response
echo json_encode([
    "status" => true,
    "message" => "Login berhasil",
    "token" => $jwt
]);
