<?php

session_start();
require_once '../config/connection.php';
header('Content-Type: application/json');

if (!isset($_SESSION['last_order_id'])) {
    echo json_encode(['status' => 'gagal', 'message' => 'Tidak ada pesanan aktif di sesi ini.']);
    exit();
}

$pesanan_id = (int)$_SESSION['last_order_id'];

$stmt = $conn->prepare("SELECT status, status_pembayaran FROM pesanan WHERE idPesanan = ?");
$stmt->bind_param("i", $pesanan_id);
$stmt->execute();
$result = $stmt->get_result();

if ($pesanan = $result->fetch_assoc()) {
    if ($pesanan['status_pembayaran'] === 'Lunas') {
        unset($_SESSION['last_order_id']);
    }
    echo json_encode(['status' => 'sukses', 'data' => $pesanan]);
} else {
    unset($_SESSION['last_order_id']);
    echo json_encode(['status' => 'gagal', 'message' => 'Pesanan tidak ditemukan.']);
}

$stmt->close();
$conn->close();
?>