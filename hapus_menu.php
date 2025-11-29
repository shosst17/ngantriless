<?php
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "", "ngantriless");
if ($conn->connect_error) {
  echo json_encode(["status" => "error", "message" => "Koneksi gagal"]);
  exit();
}

$id = $_POST['id'] ?? '';
if (!$id || !is_numeric($id)) {
  echo json_encode(["status" => "error", "message" => "ID menu tidak valid"]);
  exit();
}

$stmt = $conn->prepare("DELETE FROM menu WHERE id = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
  // Hapus pesanan yang tidak memiliki detail lagi
  $conn->query("
    DELETE FROM pesanan
    WHERE id NOT IN (
      SELECT DISTINCT id_pesanan FROM pesanan_detail
    )
  ");

  echo json_encode(["status" => "success", "message" => "✅ Menu & data terkait berhasil dihapus."]);
} else {
  echo json_encode(["status" => "error", "message" => "❌ Gagal menghapus menu."]);
}
$stmt->close();
$conn->close();
