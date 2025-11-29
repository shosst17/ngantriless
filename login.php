<?php
header('Content-Type: application/json');
require 'koneksi.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';

if (!$email || !$password || !$role) {
    echo json_encode(['status' => 'error', 'message' => 'Data login tidak lengkap']);
    exit;
}

$query = "SELECT * FROM users WHERE email = ? AND role = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $email, $role);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        // Tentukan halaman redirect berdasarkan role
        $redirect = ($role == 'toko') ? 'toko.html' : 'dex.html';
        
        echo json_encode([
            'status' => 'success',
            'message' => 'Login berhasil',
            'redirect' => $redirect, // Field baru untuk redirect
            'data' => [
                'id' => $user['id'],
                'nama' => $user['nama'],
                'email' => $user['email'],
                'role' => $user['role'],
                'no_hp' => $user['no_hp'],
                'foto' => $user['foto']
            ]
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Password salah']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Akun tidak ditemukan']);
}

$conn->close();
?>