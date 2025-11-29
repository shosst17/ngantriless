<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "ngantriless");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Koneksi database gagal"]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$id_pesanan = $data['id_pesanan'] ?? '';
$pesan = $data['pesan'] ?? '';

if (empty($id_pesanan) {
    echo json_encode(["status" => "error", "message" => "ID Pesanan tidak valid"]);
    exit;
}

// 1. Dapatkan id_user dari pesanan
$stmt = $conn->prepare("SELECT id_user FROM pesanan WHERE id = ?");
$stmt->bind_param("i", $id_pesanan);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Pesanan tidak ditemukan"]);
    exit;
}

$row = $result->fetch_assoc();
$id_user = $row['id_user'];

// 2. Simpan notifikasi ke database
$stmt = $conn->prepare("INSERT INTO notifikasi (id_user, id_pesanan, pesan, status, waktu) VALUES (?, ?, ?, 'unread', NOW())");
$stmt->bind_param("iis", $id_user, $id_pesanan, $pesan);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Notifikasi terkirim"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal menyimpan notifikasi"]);
}

$conn->close();
?>