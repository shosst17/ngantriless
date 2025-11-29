<?php
header("Content-Type: application/json");

// Koneksi ke DB
$conn = new mysqli("localhost", "root", "", "ngantriless");
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal koneksi ke database."]);
    exit();
}

// Ambil data POST
$nama = $_POST["nama"] ?? '';
$harga = $_POST["harga"] ?? '';
$email = $_POST["email"] ?? '';
$gambar = $_POST["gambar"] ?? '';

// Validasi
if (empty($nama) || empty($harga) || empty($email) || empty($gambar)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Semua field wajib diisi."]);
    exit();
}

// Ambil id_toko dari email (harus role 'toko')
$stmtToko = $conn->prepare("SELECT id FROM users WHERE email = ? AND role = 'toko'");
$stmtToko->bind_param("s", $email);
$stmtToko->execute();
$result = $stmtToko->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Akun toko tidak ditemukan."]);
    exit();
}

$toko = $result->fetch_assoc();
$id_toko = $toko["id"];

// Simpan menu
$stmt = $conn->prepare("INSERT INTO menu (id_toko, nama, harga, gambar, status) VALUES (?, ?, ?, ?, 'aktif')");
$stmt->bind_param("isis", $id_toko, $nama, $harga, $gambar);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Menu berhasil ditambahkan."]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal menyimpan menu.", "error" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
