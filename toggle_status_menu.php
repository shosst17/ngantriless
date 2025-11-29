<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "ngantriless");
if ($conn->connect_error) {
  echo json_encode(["status" => "error", "message" => "Koneksi gagal"]);
  exit();
}

$id = isset($_POST["id"]) ? intval($_POST["id"]) : 0;
$status = isset($_POST["status"]) ? intval($_POST["status"]) : null;

if (!$id || !in_array($status, [0, 1], true)) {
  echo json_encode(["status" => "error", "message" => "Data tidak valid"]);
  exit();
}

$stmt = $conn->prepare("UPDATE menu SET status = ? WHERE id = ?");
$stmt->bind_param("ii", $status, $id);

if ($stmt->execute()) {
  echo json_encode(["status" => "success"]);
} else {
  echo json_encode(["status" => "error", "message" => "Gagal update status"]);
}

$stmt->close();
$conn->close();
