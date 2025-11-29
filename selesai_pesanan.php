<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "ngantriless");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Koneksi gagal"]);
    exit;
}

$id = $_POST['id'] ?? '';

if (!$id) {
    echo json_encode(["status" => "error", "message" => "ID pesanan tidak ditemukan"]);
    exit;
}

$stmt = $conn->prepare("UPDATE pesanan SET status = 'selesai' WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Pesanan diselesaikan"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal menyelesaikan pesanan"]);
}

$conn->close();
?>
