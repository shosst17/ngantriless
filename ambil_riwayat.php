<?php
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "", "ngantriless");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Koneksi gagal"]);
    exit;
}

$email = $_GET['email'] ?? '';
if (!$email) {
    echo json_encode(["status" => "error", "message" => "Email tidak ditemukan"]);
    exit;
}

$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "User tidak ditemukan"]);
    exit;
}
$id_user = $result->fetch_assoc()['id'];

$query = $conn->prepare("SELECT id, waktu, total FROM pesanan WHERE id_user = ? AND status = 'selesai' ORDER BY waktu DESC");
$query->bind_param("i", $id_user);
$query->execute();
$result = $query->get_result();

$riwayat = [];

while ($row = $result->fetch_assoc()) {
    $id_pesanan = $row['id'];
    $row['items'] = [];

    $q = $conn->prepare("SELECT d.nama_menu AS nama, d.harga, d.quantity, m.gambar 
                         FROM pesanan_detail d
                         JOIN menu m ON d.id_menu = m.id
                         WHERE d.id_pesanan = ?");
    $q->bind_param("i", $id_pesanan);
    $q->execute();
    $r = $q->get_result();
    while ($item = $r->fetch_assoc()) {
        $item['gambar'] = $item['gambar'] ?: "img/default.jpg";
        $row['items'][] = $item;
    }

    $riwayat[] = $row;
}

echo json_encode(["status" => "success", "data" => $riwayat]);
$conn->close();
