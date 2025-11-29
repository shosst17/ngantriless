<?php
header("Content-Type: application/json");

// Koneksi database
$conn = new mysqli("localhost", "root", "", "ngantriless");
if ($conn->connect_error) {
  echo json_encode(["status" => "error", "message" => "Koneksi ke database gagal"]);
  exit;
}

// Ambil hanya menu yang aktif (status = 1)
$query = "SELECT * FROM menu WHERE status = 1 ORDER BY created_at DESC";
$result = $conn->query($query);

$menu = [];
while ($row = $result->fetch_assoc()) {
  // Fallback gambar jika file tidak ditemukan
  $gambar = (isset($row["gambar"]) && file_exists($row["gambar"])) ? $row["gambar"] : "img/default.jpg";

  $menu[] = [
    "id" => $row["id"],
    "id_toko" => $row["id_toko"],
    "nama" => $row["nama"],
    "harga" => $row["harga"],
    "gambar" => $gambar,
    "status" => $row["status"],
    "created_at" => $row["created_at"]
  ];
}

// Kirim response JSON
echo json_encode([
  "status" => "success",
  "data" => $menu
]);

$conn->close();
