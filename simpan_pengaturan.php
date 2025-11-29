<?php
header("Content-Type: application/json");

$host = "localhost";
$user = "root";
$pass = "";
$db   = "ngantriless";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(["status" => "error", "message" => "Koneksi database gagal"]);
  exit();
}

$email_asli = $_POST["email_asli"] ?? "";
$email      = $_POST["email"] ?? "";
$password   = $_POST["password"] ?? "";

if (empty($email_asli) || empty($email) || empty($password)) {
  echo json_encode(["status" => "error", "message" => "Semua field wajib diisi"]);
  exit();
}

$stmt = $conn->prepare("UPDATE users SET email = ?, password = ? WHERE email = ?");
$stmt->bind_param("sss", $email, $password, $email_asli);

if ($stmt->execute()) {
  echo json_encode(["status" => "success", "message" => "Pengaturan berhasil disimpan"]);
} else {
  echo json_encode(["status" => "error", "message" => "Gagal menyimpan pengaturan"]);
}

$stmt->close();
$conn->close();
?>
