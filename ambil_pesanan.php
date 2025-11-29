<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("localhost", "root", "", "ngantriless");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Koneksi gagal: " . $conn->connect_error]);
    exit;
}

$email = $_GET['email'] ?? '';
if (!$email) {
    echo json_encode(["status" => "error", "message" => "Email tidak ditemukan"]);
    exit;
}

$stmtUser = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmtUser->bind_param("s", $email);
$stmtUser->execute();
$resUser = $stmtUser->get_result();

if ($resUser->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "User tidak ditemukan"]);
    exit;
}

$id_user = $resUser->fetch_assoc()['id'];

$stmtPesanan = $conn->prepare("SELECT id, waktu AS tanggal, status, total, metode_bayar AS metode FROM pesanan WHERE id_user = ? ORDER BY id DESC");
$stmtPesanan->bind_param("i", $id_user);
$stmtPesanan->execute();
$resPesanan = $stmtPesanan->get_result();

$data = [];

while ($row = $resPesanan->fetch_assoc()) {
    $id_pesanan = $row['id'];
    $row['items'] = [];

    // JOIN ke menu agar gambar tersedia
    $stmtDetail = $conn->prepare("
        SELECT d.nama_menu AS nama, d.quantity AS jumlah, d.harga AS harga_satuan, m.gambar 
        FROM pesanan_detail d 
        JOIN menu m ON d.id_menu = m.id 
        WHERE d.id_pesanan = ?
    ");
    $stmtDetail->bind_param("i", $id_pesanan);
    $stmtDetail->execute();
    $resDetail = $stmtDetail->get_result();

    while ($item = $resDetail->fetch_assoc()) {
        $item['gambar'] = $item['gambar'] ?: 'img/default.jpg';
        $row['items'][] = $item;
    }

    $data[] = $row;
}

echo json_encode(["status" => "success", "data" => $data]);
$conn->close();
