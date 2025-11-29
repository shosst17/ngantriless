<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "ngantriless");
if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(["status" => "error", "message" => "Gagal koneksi ke database."]);
  exit();
}

$email = $_POST["email"] ?? '';
$id_menu = $_POST["id_menu"] ?? '';
$quantity = $_POST["quantity"] ?? 1;

if (!$email || !$id_menu) {
  http_response_code(400);
  echo json_encode(["status" => "error", "message" => "Email dan ID menu wajib diisi."]);
  exit();
}

// Cari id_user
$stmtUser = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmtUser->bind_param("s", $email);
$stmtUser->execute();
$resUser = $stmtUser->get_result();

if ($resUser->num_rows === 0) {
  echo json_encode(["status" => "error", "message" => "User tidak ditemukan."]);
  exit();
}

$user = $resUser->fetch_assoc();
$id_user = $user["id"];

// Cek jika menu sudah ada di keranjang user
$stmtCheck = $conn->prepare("SELECT id, quantity FROM keranjang WHERE id_user = ? AND id_menu = ?");
$stmtCheck->bind_param("ii", $id_user, $id_menu);
$stmtCheck->execute();
$resCheck = $stmtCheck->get_result();

if ($resCheck->num_rows > 0) {
  // Jika sudah ada, update jumlah
  $row = $resCheck->fetch_assoc();
  $newQty = $row['quantity'] + $quantity;

  $stmtUpdate = $conn->prepare("UPDATE keranjang SET quantity = ? WHERE id = ?");
  $stmtUpdate->bind_param("ii", $newQty, $row['id']);
  $stmtUpdate->execute();
} else {
  // Jika belum ada, insert baru
  $stmtInsert = $conn->prepare("INSERT INTO keranjang (id_user, id_menu, quantity) VALUES (?, ?, ?)");
  $stmtInsert->bind_param("iii", $id_user, $id_menu, $quantity);
  $stmtInsert->execute();
}

echo json_encode(["status" => "success", "message" => "Menu ditambahkan ke keranjang."]);
$conn->close();
?>
