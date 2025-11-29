<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "ngantriless");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Koneksi gagal"]);
    exit;
}

// ✅ Atur zona waktu ke WIB
$conn->query("SET time_zone = '+07:00'");

$email = $_POST['email'] ?? '';
if (!$email) {
    echo json_encode(["status" => "error", "message" => "Email tidak ditemukan"]);
    exit;
}

// Cek user
$getUser = $conn->prepare("SELECT id FROM users WHERE email = ?");
$getUser->bind_param("s", $email);
$getUser->execute();
$userResult = $getUser->get_result();
if ($userResult->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "User tidak ditemukan"]);
    exit;
}
$id_user = $userResult->fetch_assoc()['id'];

// Ambil isi keranjang
$getCart = $conn->prepare("SELECT k.id_menu, m.nama AS nama_menu, m.harga, k.quantity, m.id_toko 
                           FROM keranjang k 
                           JOIN menu m ON k.id_menu = m.id 
                           WHERE k.id_user = ?");
$getCart->bind_param("i", $id_user);
$getCart->execute();
$cartResult = $getCart->get_result();

if ($cartResult->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Keranjang kosong"]);
    exit;
}

$items = [];
$total = 0;
$id_toko = 0;

while ($row = $cartResult->fetch_assoc()) {
    $row['subtotal'] = $row['harga'] * $row['quantity'];
    $total += $row['subtotal'];
    $id_toko = $row['id_toko'];
    $items[] = $row;
}

// Simpan ke pesanan (waktu diisi otomatis oleh kolom default CURRENT_TIMESTAMP)
$status = "diproses";
$metode = "Bayar di Tempat";

$insertPesanan = $conn->prepare("INSERT INTO pesanan (id_user, id_toko, total, status, metode_bayar) 
                                 VALUES (?, ?, ?, ?, ?)");
$insertPesanan->bind_param("iiiss", $id_user, $id_toko, $total, $status, $metode);
$insertPesanan->execute();
$id_pesanan = $insertPesanan->insert_id;

// Simpan detail
$insertDetail = $conn->prepare("INSERT INTO pesanan_detail (id_pesanan, id_menu, nama_menu, harga, quantity) 
                                VALUES (?, ?, ?, ?, ?)");
foreach ($items as $item) {
    $insertDetail->bind_param("iisii", $id_pesanan, $item['id_menu'], $item['nama_menu'], $item['harga'], $item['quantity']);
    $insertDetail->execute();
}

// Hapus isi keranjang
$del = $conn->prepare("DELETE FROM keranjang WHERE id_user = ?");
$del->bind_param("i", $id_user);
$del->execute();

// Sukses
echo json_encode(["status" => "success", "message" => "Pesanan berhasil disimpan"]);
$conn->close();
