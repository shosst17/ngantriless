<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "ngantriless");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Koneksi database gagal"]);
    exit;
}

$id = $_POST['id'] ?? '';
$status = $_POST['status'] ?? '';

if (empty($id) || empty($status)) {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
    exit;
}

// Update status pesanan
$stmt = $conn->prepare("UPDATE pesanan SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $id);

if ($stmt->execute()) {
    // Jika status diubah ke 'selesai', update waktu selesai
    if ($status === 'selesai') {
        $conn->query("UPDATE pesanan SET waktu_selesai = NOW() WHERE id = $id");
    }
    
    echo json_encode(["status" => "success", "message" => "Status berhasil diupdate"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal update status"]);
}

$conn->close();
?>