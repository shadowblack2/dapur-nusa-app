<?php

require_once 'autentication.php';
require_once '../config/connection.php';

authorize(['admin', 'kasir', 'staff']);

$sql = "SELECT p.*, m.nomorMeja, u.username as kasir 
        FROM pesanan p 
        JOIN meja m ON p.meja_id = m.idMeja 
        LEFT JOIN users u ON p.user_id = u.id 
        WHERE p.status != 'Habis'
        ORDER BY 
            CASE p.status
                WHEN 'Siap' THEN 1
                WHEN 'Dimasak' THEN 2
                WHEN 'Diterima' THEN 3
                ELSE 4
            END,
            p.waktuPesan ASC";

$result = $conn->query($sql);

$pesanan_list = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pesanan_list[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($pesanan_list);

$conn->close();
?>