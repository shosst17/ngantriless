<?php
header("Content-Type: application/json");

// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ngantriless";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal koneksi ke database."]);
    exit();
}

// Ambil data dari POST
$nama  = $_POST['nama'] ?? '';
$email = $_POST['email'] ?? '';
$foto  = $_FILES['foto'] ?? null;

// Validasi awal
if (empty($nama) || empty($email)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Nama dan email wajib diisi."]);
    exit();
}

// Cek apakah email sudah terdaftar
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "User tidak ditemukan."]);
    exit();
}

// Simpan foto jika ada
$fotoUrl = '';
if ($foto && $foto['tmp_name']) {
    $folder = "uploads/";
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }
    $ext = pathinfo($foto['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . "." . $ext;
    $path = $folder . $filename;

    if (move_uploaded_file($foto['tmp_name'], $path)) {
        $fotoUrl = $path;
    }
}

// Update data user
if ($fotoUrl) {
    $update = $conn->prepare("UPDATE users SET nama = ?, foto = ? WHERE email = ?");
    $update->bind_param("sss", $nama, $fotoUrl, $email);
} else {
    $update = $conn->prepare("UPDATE users SET nama = ? WHERE email = ?");
    $update->bind_param("ss", $nama, $email);
}

if ($update->execute()) {
    echo json_encode(["status" => "success", "message" => "Profil berhasil diperbarui."]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal menyimpan data."]);
}

$update->close();
$conn->close();
?>
