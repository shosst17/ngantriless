<?php
// ambil_pengaturan.php

header("Content-Type: application/json");

$host = "localhost";
$user = "root";
$pass = "";
$db   = "ngantriless";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Gagal koneksi ke database."]);
    exit();
}

$email = $_GET['email'] ?? '';
if (empty($email)) {
    echo json_encode(["status" => "error", "message" => "Email tidak ditemukan."]);
    exit();
}

$stmt = $conn->prepare("SELECT nama, email, password, foto FROM users WHERE email = ? AND role = 'toko'");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode(["status" => "success", "data" => $row]);
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak ditemukan."]);
}

$stmt->close();
$conn->close();
?>
