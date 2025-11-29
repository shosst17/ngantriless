<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "ngantriless");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Koneksi gagal"]);
    exit;
}

$email = $_POST['email'] ?? '';
$id_menu = $_POST['id_menu'] ?? '';
$aksi = $_POST['aksi'] ?? '';

if (!$email || !$id_menu || !$aksi) {
    echo json_encode(["status" => "error", "message" => "Parameter tidak lengkap"]);
    exit;
}

// Dapatkan id_user dari email
$qUser = $conn->prepare("SELECT id FROM users WHERE email = ?");
$qUser->bind_param("s", $email);
$qUser->execute();
$user = $qUser->get_result()->fetch_assoc();
$id_user = $user['id'] ?? 0;

if (!$id_user) {
    echo json_encode(["status" => "error", "message" => "User tidak ditemukan"]);
    exit;
}

// Dapatkan id_keranjang
$qKeranjang = $conn->prepare("SELECT id FROM keranjang WHERE id_user = ? AND id_menu = ?");
$qKeranjang->bind_param("ii", $id_user, $id_menu);
$qKeranjang->execute();
$keranjang = $qKeranjang->get_result()->fetch_assoc();
$id_keranjang = $keranjang['id'] ?? 0;

if (!$id_keranjang) {
    echo json_encode(["status" => "error", "message" => "Item keranjang tidak ditemukan"]);
    exit;
}

// Lakukan aksi
if ($aksi === 'hapus') {
    $q = $conn->prepare("DELETE FROM keranjang WHERE id = ?");
    $q->bind_param("i", $id_keranjang);
} elseif ($aksi === 'tambah') {
    $q = $conn->prepare("UPDATE keranjang SET quantity = quantity + 1 WHERE id = ?");
    $q->bind_param("i", $id_keranjang);
} elseif ($aksi === 'kurang') {
    $q = $conn->prepare("UPDATE keranjang SET quantity = quantity - 1 WHERE id = ? AND quantity > 1");
    $q->bind_param("i", $id_keranjang);
} else {
    echo json_encode(["status" => "error", "message" => "Aksi tidak valid"]);
    exit;
}

if ($q->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal update data"]);
}
$conn->close();
?>