<?php
require_once "koneksi.php";

$email = $_GET['email'] ?? '';

if (!$email) {
  echo json_encode(["status" => "error", "message" => "Email tidak ditemukan"]);
  exit;
}

$query = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
  echo json_encode([
    "status" => "success",
    "data" => [
      "nama" => $user["nama"],
      "email" => $user["email"],
      "no_hp" => $user["no_hp"],
      "foto" => $user["foto"],
      "role" => $user["role"],
      "password" => $user["password"]
    ]
  ]);
} else {
  echo json_encode(["status" => "error", "message" => "Pengguna tidak ditemukan"]);
}
?>
