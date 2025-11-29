<?php
header('Content-Type: application/json');
require 'koneksi.php';

$role = $_POST['role'] ?? '';
$nama = $_POST['nama'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$konfirmasi = $_POST['konfirmasi'] ?? '';

if (!$role || !$nama || !$email || !$password || !$konfirmasi) {
    echo json_encode(['status' => 'error', 'message' => 'Semua field wajib diisi!']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Format email tidak valid!']);
    exit;
}

if ($password !== $konfirmasi) {
    echo json_encode(['status' => 'error', 'message' => 'Konfirmasi password tidak cocok!']);
    exit;
}

$cek = $conn->prepare("SELECT id FROM users WHERE email = ?");
$cek->bind_param("s", $email);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Email sudah terdaftar!']);
    exit;
}

$hashPassword = password_hash($password, PASSWORD_DEFAULT);
$insert = $conn->prepare("INSERT INTO users (role, nama, email, password) VALUES (?, ?, ?, ?)");
$insert->bind_param("ssss", $role, $nama, $email, $hashPassword);

if ($insert->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Registrasi berhasil!']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data!']);
}

$conn->close();
?>
