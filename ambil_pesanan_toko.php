<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "ngantriless");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Koneksi ke database gagal: " . $conn->connect_error]);
    exit;
}

// Ambil email dari GET
$email = $_GET['email'] ?? '';
if (!$email) {
    echo json_encode(["status" => "error", "message" => "Email tidak ditemukan"]);
    exit;
}

// Cari id_toko berdasarkan email
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND role = 'toko'");
if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Prepare gagal: " . $conn->error]);
    exit;
}
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Toko dengan email $email tidak ditemukan"]);
    exit;
}
$id_toko = $result->fetch_assoc()['id'];

// Ambil pesanan berdasarkan id_toko
$q = $conn->prepare("
    SELECT p.id, 
           p.waktu AS tanggal, 
           p.status, 
           p.total, 
           p.metode_bayar, 
           u.nama AS nama_pembeli
    FROM pesanan p
    JOIN users u ON p.id_user = u.id
    WHERE p.id_toko = ?
    ORDER BY p.id DESC
");
if (!$q) {
    echo json_encode(["status" => "error", "message" => "Query pesanan gagal: " . $conn->error]);
    exit;
}

$q->bind_param("i", $id_toko);
$q->execute();
$res = $q->get_result();

$data = [];

while ($row = $res->fetch_assoc()) {
    $id_pesanan = $row['id'];
    $row['items'] = [];

    // Ambil detail menu + gambar dari tabel menu
    $qd = $conn->prepare("
        SELECT 
            d.nama_menu AS nama, 
            d.harga AS harga_satuan, 
            d.quantity AS jumlah,
            m.gambar
        FROM pesanan_detail d
        JOIN menu m ON d.id_menu = m.id
        WHERE d.id_pesanan = ?
    ");
    if (!$qd) {
        echo json_encode(["status" => "error", "message" => "Query detail gagal: " . $conn->error]);
        exit;
    }

    $qd->bind_param("i", $id_pesanan);
    $qd->execute();
    $rd = $qd->get_result();

    while ($item = $rd->fetch_assoc()) {
        // Tambahkan fallback jika gambar kosong
        if (!empty($item['gambar'])) {
            $item['gambar'] = $item['gambar']; // jika simpan path (contoh: 'img/nasgor.jpg')
            // atau jika disimpan sebagai blob dan ingin ubah ke base64:
            // $item['gambar'] = "data:image/jpeg;base64," . base64_encode($item['gambar']);
        } else {
            $item['gambar'] = "img/default.jpg";
        }

        $row['items'][] = $item;
    }

    // Format waktu secara default (pastikan dari DB pakai DATETIME)
    $row['tanggal'] = date("d/m/Y H:i", strtotime($row['tanggal']));

    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $data
]);

$conn->close();
