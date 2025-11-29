<?php
header('Content-Type: application/json');

// Koneksi ke database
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

// Ambil data keranjang berdasarkan email
$q = $conn->prepare("SELECT 
                        u.id AS id_user, 
                        k.id AS id_keranjang, 
                        k.id_menu, 
                        m.nama, 
                        m.harga, 
                        m.gambar,
                        k.quantity 
                     FROM keranjang k 
                     JOIN users u ON k.id_user = u.id 
                     JOIN menu m ON k.id_menu = m.id 
                     WHERE u.email = ?");
$q->bind_param("s", $email);
$q->execute();
$res = $q->get_result();

$data = [];
while ($row = $res->fetch_assoc()) {
    $row['total'] = $row['harga'] * $row['quantity'];

    // Fallback gambar jika kosong
    $row['gambar'] = $row['gambar'] ?: 'img/default.jpg';

    $data[] = $row;
}

echo json_encode(["status" => "success", "data" => $data]);
$conn->close();
