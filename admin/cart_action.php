<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

require_once '../config/connection.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

function sendCartResponse()
{
    $total = 0;
    // Pastikan session cart tidak kosong sebelum di-loop
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['subtotal'];
        }
    }
    // Menggunakan array_values agar menjadi array biasa di JSON, bukan objek
    echo json_encode([
        'status' => 'sukses',
        'data' => [
            'items' => array_values($_SESSION['cart'] ?? []), // Beri nilai default array kosong
            'total' => $total
        ]
    ]);
}

// Tentukan aksi berdasarkan parameter 'action'
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'add':
        // ... (kode 'add' Anda tidak perlu diubah)
        header('Content-Type: application/json');

        $data = json_decode(file_get_contents("php://input"), true);
        $menu_id = (int)($data['menu_id'] ?? 0);

        if ($menu_id > 0) {
            $message = "Item sudah ada di keranjang";

            // Cek stok sebelum menambahkan ke keranjang
            $stmt_check = $conn->prepare("SELECT namaMenu, harga, jumlah_stok FROM menu WHERE idMenu = ?");
            $stmt_check->bind_param("i", $menu_id);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();
            $menu_db = $result_check->fetch_assoc();
            $stmt_check->close();

            if (!$menu_db) {
                echo json_encode(['status' => 'gagal', 'message' => 'Menu tidak ditemukan.']);
                exit();
            }

            $stok_tersisa = $menu_db['jumlah_stok'];
            $qty_di_keranjang = $_SESSION['cart'][$menu_id]['qty'] ?? 0;

            if ($stok_tersisa <= $qty_di_keranjang) {
                echo json_encode(['status' => 'gagal', 'message' => "Maaf, stok untuk '{$menu_db['namaMenu']}' sudah habis atau tidak mencukupi."]);
                exit();
            }


            if (isset($_SESSION['cart'][$menu_id])) {
                $_SESSION['cart'][$menu_id]['qty']++;
                $_SESSION['cart'][$menu_id]['subtotal'] = $_SESSION['cart'][$menu_id]['qty'] * $_SESSION['cart'][$menu_id]['harga'];
                $message = "Jumlah item diperbarui";
            } else {
                $_SESSION['cart'][$menu_id] = [
                    'idMenu' => $menu_id,
                    'namaMenu' => $menu_db['namaMenu'],
                    'harga' => (float)$menu_db['harga'],
                    'qty' => 1,
                    'subtotal' => (float)$menu_db['harga']
                ];
                $message = $menu_db['namaMenu'] . " ditambahkan";
            }

            $total = 0;
            foreach ($_SESSION['cart'] as $item) {
                $total += $item['subtotal'];
            }

            $response_data = [
                'items' => array_values($_SESSION['cart']),
                'total' => $total
            ];

            echo json_encode(['status' => 'sukses', 'message' => $message, 'data' => $response_data]);
        } else {
            echo json_encode(['status' => 'gagal', 'message' => 'ID Menu tidak valid']);
        }
        break;

    // ===================================================================
    // TAMBAHKAN CASE BARU DI SINI
    // ===================================================================
    case 'remove':
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents("php://input"), true);
        $menu_id = (int)($data['menu_id'] ?? 0);

        if ($menu_id > 0 && isset($_SESSION['cart'][$menu_id])) {
            // Hapus item dari session cart
            unset($_SESSION['cart'][$menu_id]);
            // Kirim kembali data keranjang yang sudah diperbarui
            sendCartResponse();
        } else {
            http_response_code(404); // Not Found
            echo json_encode(['status' => 'gagal', 'message' => 'Item tidak ditemukan di keranjang.']);
        }
        break;
    // ===================================================================
    // AKHIR DARI BLOK BARU
    // ===================================================================

    case 'get':
        header('Content-Type: application/json');
        sendCartResponse();
        break;

    case 'submit_order':
        // ... (kode 'submit_order' Anda tidak perlu diubah)
        header('Content-Type: application/json');
        $meja_id = (int)($_POST['meja_id'] ?? 0);

        if ($meja_id === 0) {
            echo json_encode(['status' => 'gagal', 'message' => 'Meja belum dipilih.']);
            exit();
        }
        if (empty($_SESSION['cart'])) {
            echo json_encode(['status' => 'gagal', 'message' => 'Keranjang kosong.']);
            exit();
        }

        $conn->begin_transaction();
        try {
            $stmt_check_stok = $conn->prepare("SELECT namaMenu, jumlah_stok FROM menu WHERE idMenu = ?");
            foreach ($_SESSION['cart'] as $item) {
                $idMenu = $item['idMenu'];
                $qty_pesan = $item['qty'];

                $stmt_check_stok->bind_param("i", $idMenu);
                $stmt_check_stok->execute();
                $result = $stmt_check_stok->get_result();
                $menu_db = $result->fetch_assoc();

                if (!$menu_db) {
                    throw new Exception("Item '{$item['namaMenu']}' tidak ditemukan di database.");
                }

                if ($menu_db['jumlah_stok'] < $qty_pesan) {
                    throw new Exception("Stok untuk '{$menu_db['namaMenu']}' tidak mencukupi. Sisa stok: {$menu_db['jumlah_stok']}, Anda memesan: $qty_pesan.");
                }
            }
            $stmt_check_stok->close();

            $totalHarga = 0;
            foreach ($_SESSION['cart'] as $item) {
                $totalHarga += $item['subtotal'];
            }

            $user_id = $_SESSION['user_id'] ?? null;
            $stmt = $conn->prepare("INSERT INTO pesanan (waktuPesan, totalHarga, meja_id, user_id) VALUES (NOW(), ?, ?, ?)");
            $stmt->bind_param("dii", $totalHarga, $meja_id, $user_id);
            $stmt->execute();
            $pesanan_id = $conn->insert_id;
            if ($pesanan_id == 0) throw new Exception("Gagal menyimpan data pesanan utama.");
            $stmt->close();

            $stmt_detail = $conn->prepare("INSERT INTO detail_pesanan (pesanan_id, menu_id, qty, subtotal) VALUES (?, ?, ?, ?)");
            $stmt_stok = $conn->prepare("UPDATE menu SET jumlah_stok = jumlah_stok - ? WHERE idMenu = ?");

            foreach ($_SESSION['cart'] as $item) {
                $stmt_detail->bind_param("iiid", $pesanan_id, $item['idMenu'], $item['qty'], $item['subtotal']);
                $stmt_detail->execute();

                $stmt_stok->bind_param("ii", $item['qty'], $item['idMenu']);
                $stmt_stok->execute();
            }
            $stmt_detail->close();
            $stmt_stok->close();

            $conn->commit();
            unset($_SESSION['cart']);

            $_SESSION['last_order_id'] = $pesanan_id;

            echo json_encode(['status' => 'sukses', 'message' => "Pesanan untuk Meja #$meja_id berhasil dibuat!", 'pesanan_id' => $pesanan_id]);
        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(['status' => 'gagal', 'message' => $e->getMessage()]);
        }
        break;

    default:
        header('Content-Type: application/json');
        http_response_code(400);
        echo json_encode(['status' => 'gagal', 'message' => 'Aksi tidak diketahui.']);
        break;
}

$conn->close();
