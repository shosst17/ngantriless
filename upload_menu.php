<?php
header("Content-Type: application/json");

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "ngantriless");
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal koneksi ke database."]);
    exit;
}

// Ambil data dari form
$nama = $_POST['nama'] ?? '';
$harga = $_POST['harga'] ?? '';
$email = $_POST['email'] ?? '';

// Validasi input
if (!$nama || !$harga || !$email || empty($_FILES['gambar']['name'])) {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap."]);
    exit;
}

// Cari ID toko berdasarkan email
$stmtUser = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmtUser->bind_param("s", $email);
$stmtUser->execute();
$resUser = $stmtUser->get_result();
if ($resUser->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Toko tidak ditemukan."]);
    exit;
}
$id_toko = $resUser->fetch_assoc()['id'];

// Validasi ekstensi gambar
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
if (!in_array($ext, $allowed_extensions)) {
    echo json_encode(["status" => "error", "message" => "Format gambar tidak didukung."]);
    exit;
}

// Simpan gambar ke folder img/
$nama_file = uniqid("menu_") . "." . $ext;
$target_file = "img/" . $nama_file;
if (!move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
    echo json_encode(["status" => "error", "message" => "Upload gambar gagal."]);
    exit;
}

// Simpan ke database (waktu otomatis pakai DEFAULT CURRENT_TIMESTAMP)
$stmt = $conn->prepare("INSERT INTO menu (id_toko, nama, harga, gambar, status) VALUES (?, ?, ?, ?, '1')");
$stmt->bind_param("isis", $id_toko, $nama, $harga, $target_file);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Menu berhasil ditambahkan."]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal simpan ke database."]);
}

$conn->close();
