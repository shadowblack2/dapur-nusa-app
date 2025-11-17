<?php
// File: admin/kelola_pesanan.php

require_once 'autentication.php';
// Otorisasi: Hanya peran ini yang boleh mengakses halaman
authorize(['admin', 'kasir', 'staff']);
require_once '../config/connection.php';

// --- LOGIKA UNTUK MEMPROSES AKSI DARI MODAL ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $pesanan_id = $_POST['pesanan_id'];
    $success = false;

    // Update status pesanan (oleh Staff Dapur / Admin)
    if ($action == 'update_status_pesanan' && in_array($_SESSION['role'], ['admin', 'staff'])) {
        $status_baru = $_POST['status_pesanan'];
        $stmt = $conn->prepare("UPDATE pesanan SET status = ? WHERE idPesanan = ?");
        $stmt->bind_param("si", $status_baru, $pesanan_id);
        if($stmt->execute()) $success = true;
        $stmt->close();
    }
    // Update status pembayaran (oleh Kasir / Admin)
    elseif ($action == 'update_status_pembayaran' && in_array($_SESSION['role'], ['admin', 'kasir'])) {
        $status_baru = 'Lunas';
        // Pastikan Anda sudah menambahkan kolom status_pembayaran
        $stmt = $conn->prepare("UPDATE pesanan SET status_pembayaran = ? WHERE idPesanan = ?");
        $stmt->bind_param("si", $status_baru, $pesanan_id);
        if($stmt->execute()) $success = true;
        $stmt->close();
    }

    // Beri respon dalam format JSON
    header('Content-Type: application/json');
    if ($success) {
        echo json_encode(['status' => 'sukses']);
    } else {
        echo json_encode(['status' => 'gagal']);
    }
    exit();
}
// Variabel untuk logika 'active link' di sidebar
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan (Real-time) - Dapur Nusa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <style>
        .modal { display: none; }
        .modal.show { display: flex; }
        #status-message { transition: opacity 0.5s ease-out; }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex">
        <aside class="w-64 h-screen bg-gray-800 text-white p-4">
            <h1 class="text-2xl font-bold mb-10">Dapur Nusa</h1>
            <nav>
                <ul>
                    <li class="mb-4"><a href="index.php" class="flex items-center p-2 hover:bg-gray-700 rounded <?php echo $currentPage == 'index.php' ? 'bg-gray-700' : ''; ?>"><ion-icon name="home-outline" class="mr-3"></ion-icon>Home</a></li>
                    <?php if (in_array($_SESSION['role'], ['admin', 'kasir', 'staff'])): ?>
                    <li class="mb-4"><a href="kelola_pesanan.php" class="flex items-center p-2 bg-gray-700 rounded"><ion-icon name="cart-outline" class="mr-3"></ion-icon>Kelola Pesanan</a></li>
                    <?php endif; ?>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                    <li class="mb-4"><a href="laporan_penjualan.php" class="flex items-center p-2 hover:bg-gray-700 rounded <?php echo $currentPage == 'laporan_penjualan.php' ? 'bg-gray-700' : ''; ?>"><ion-icon name="stats-chart-outline" class="mr-3"></ion-icon>Laporan Penjualan</a></li>
                    <li class="mb-4"><a href="kelola_menu.php" class="flex items-center p-2 hover:bg-gray-700 rounded <?php echo in_array($currentPage, ['kelola_menu.php', 'kelola_kategori.php']) ? 'bg-gray-700' : ''; ?>"><ion-icon name="fast-food-outline" class="mr-3"></ion-icon>Kelola Menu</a></li>
                    <li class="mb-4"><a href="kelola_karyawan.php" class="flex items-center p-2 hover:bg-gray-700 rounded <?php echo $currentPage == 'kelola_karyawan.php' ? 'bg-gray-700' : ''; ?>"><ion-icon name="people-outline" class="mr-3"></ion-icon>Kelola Karyawan</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </aside>

        <main class="flex-1">
            <header class="bg-white shadow p-6 flex justify-between items-center">
                <h2 class="text-2xl font-semibold text-gray-700">Kelola Pesanan Aktif</h2>
                <div class="flex items-center">
                    <span class="mr-4">Halo, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
                    <a href="../logout.php" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Logout</a>
                </div>
            </header>

            <div class="p-6">
                <div id="status-message" class="hidden mb-4 p-4 rounded text-white"></div>
                 <?php if (in_array($_SESSION['role'], ['admin', 'kasir'])): ?>
                    <div class="mb-6"><a href="buat_pesanan.php" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg text-lg">+ Buat Pesanan Baru</a></div>
                <?php endif; ?>

                <div id="pesanan-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <p class="col-span-4 text-center text-gray-500">Memuat pesanan...</p>
                </div>
            </div>
        </main>
    </div>

    <div id="statusModal" class="modal fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-sm">
            <h3 class="text-2xl font-bold mb-6">Update Status Pesanan</h3>
            <form id="statusForm" method="POST">
                <input type="hidden" name="action" value="update_status_pesanan">
                <input type="hidden" name="pesanan_id" id="status_pesanan_id">
                <div class="mb-4">
                    <label for="status_pesanan" class="block text-sm font-bold">Status Baru</label>
                    <select id="status_pesanan" name="status_pesanan" class="mt-1 p-2 border rounded w-full">
                        <option value="Dimasak">Dimasak</option>
                        <option value="Siap">Siap</option>
                        <option value="Diantar">Diantar</option>
                    </select>
                </div>
                <div class="flex justify-end gap-4 mt-8">
                    <button type="button" class="close-modal-button bg-gray-500 text-white font-bold py-2 px-4 rounded">Batal</button>
                    <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded">Update</button>
                </div>
            </form>
        </div>
    </div>

    <div id="paymentModal" class="modal fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-sm text-center">
            <h3 class="text-2xl font-bold mb-4">Konfirmasi Pembayaran</h3>
            <p class="mb-6">Yakin ingin menandai pesanan ini sebagai 'Lunas'?</p>
            <form id="paymentForm" method="POST">
                <input type="hidden" name="action" value="update_status_pembayaran">
                <input type="hidden" name="pesanan_id" id="payment_pesanan_id">
                <div class="flex justify-center gap-4 mt-8">
                    <button type="button" class="close-modal-button bg-gray-500 text-white font-bold py-2 px-6 rounded">Batal</button>
                    <button type="submit" class="bg-green-500 text-white font-bold py-2 px-6 rounded">Ya, Lunas</button>
                </div>
            </form>
        </div>
    </div>
    
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const pesananGrid = document.getElementById('pesanan-grid');
        const userRole = '<?php echo $_SESSION['role']; ?>';

        function createPesananCard(pesanan) {
            let borderColor = 'border-gray-300';
            if (pesanan.status === 'Diterima') borderColor = 'border-blue-500';
            if (pesanan.status === 'Dimasak') borderColor = 'border-yellow-500';
            if (pesanan.status === 'Siap') borderColor = 'border-green-500';

            const waktu = new Date(pesanan.waktuPesan).toLocaleString('id-ID', { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' });
            const harga = new Intl.NumberFormat('id-ID').format(pesanan.totalHarga);
            const kasir = pesanan.kasir ? pesanan.kasir : 'N/A';
            const statusPembayaran = pesanan.status_pembayaran ? `<span class="px-2 py-1 text-xs font-semibold rounded-full ${pesanan.status_pembayaran === 'Lunas' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">${pesanan.status_pembayaran}</span>` : '';

            let actionButtons = '';
            if (['admin', 'staff'].includes(userRole)) {
                actionButtons += `<button class="update-status-btn bg-yellow-500 text-white w-full py-2 rounded hover:bg-yellow-600" data-id="${pesanan.idPesanan}" data-status="${pesanan.status}">Update Status Pesanan</button>`;
            }
            if (['admin', 'kasir'].includes(userRole) && pesanan.status_pembayaran !== 'Lunas') {
                actionButtons += `<button class="update-payment-btn bg-green-500 text-white w-full py-2 rounded hover:bg-green-600 mt-2" data-id="${pesanan.idPesanan}">Tandai Lunas</button>`;
            }
            // Tombol detail ini bisa Anda kembangkan di masa depan dengan modal lain
            // actionButtons += `<button class="view-details-btn bg-gray-500 text-white w-full py-2 rounded hover:bg-gray-600 mt-2" data-id="${pesanan.idPesanan}">Lihat Detail Pesanan</button>`;

            return `
                <div class="bg-white rounded-lg shadow-md overflow-hidden border-l-4 ${borderColor}">
                    <div class="p-5">
                        <div class="flex justify-between items-center mb-3"><h3 class="text-lg font-bold text-gray-800">ID: #${pesanan.idPesanan}</h3><span class="font-semibold bg-gray-200 text-gray-800 px-3 py-1 rounded-full">Meja ${pesanan.nomorMeja}</span></div>
                        <p class="text-sm text-gray-500 mb-4">Waktu: ${waktu}</p>
                        <div class="space-y-2 text-sm mb-4"><p><strong>Total Harga:</strong> Rp ${harga}</p>${(kasir !== 'N/A') ? `<p><strong>Kasir:</strong> ${kasir}</p>` : ''}</div>
                        <div class="flex flex-wrap gap-2 mb-5">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full ${pesanan.status === 'Siap' ? 'bg-green-100 text-green-800' : (pesanan.status === 'Dimasak' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800')}">${pesanan.status}</span>
                            ${statusPembayaran}
                        </div>
                        <div class="flex flex-col space-y-2">${actionButtons}</div>
                    </div>
                </div>`;
        }

        async function fetchAndRenderPesanan() {
            try {
                const response = await fetch('api_get_pesanan.php');
                const pesananList = await response.json();
                
                pesananGrid.innerHTML = ''; 

                if (pesananList.length > 0) {
                    pesananList.forEach(pesanan => {
                        pesananGrid.innerHTML += createPesananCard(pesanan);
                    });
                } else {
                    pesananGrid.innerHTML = '<p class="col-span-4 text-center text-gray-500">Tidak ada pesanan aktif saat ini.</p>';
                }
                attachEventListeners();
            } catch (error) {
                console.error('Gagal memuat pesanan:', error);
                pesananGrid.innerHTML = `<p class="col-span-4 text-center text-red-500">Gagal memuat data pesanan. Pastikan file api_get_pesanan.php tidak ada error.</p>`;
            }
        }
        
        function attachEventListeners() {
            document.querySelectorAll('.update-status-btn').forEach(button => {
                button.addEventListener('click', () => {
                    document.getElementById('status_pesanan_id').value = button.dataset.id;
                    const currentStatus = button.dataset.status;
                    const statusSelect = document.getElementById('status_pesanan');
                    if (currentStatus === 'Diterima') {
                        statusSelect.value = 'Dimasak';
                    } else if (currentStatus === 'Dimasak') {
                        statusSelect.value = 'Siap';
                    } else {
                        statusSelect.value = 'Diantar';
                    }
                    document.getElementById('statusModal').classList.add('show');
                });
            });

            document.querySelectorAll('.update-payment-btn').forEach(button => {
                button.addEventListener('click', () => {
                    document.getElementById('payment_pesanan_id').value = button.dataset.id;
                    document.getElementById('paymentModal').classList.add('show');
                });
            });

            document.querySelectorAll('.close-modal-button').forEach(button => button.addEventListener('click', closeAllModals));
        }

        async function handleFormSubmit(event) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);

            try {
                const response = await fetch('kelola_pesanan.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.status === 'sukses') {
                    closeAllModals();
                    showStatusMessage('Status berhasil diperbarui!', 'sukses');
                    fetchAndRenderPesanan(); 
                } else {
                    showStatusMessage('Operasi gagal, terjadi kesalahan.', 'gagal');
                }
            } catch (error) {
                console.error('Form submission error:', error);
                showStatusMessage('Operasi gagal, terjadi kesalahan.', 'gagal');
            }
        }
        
        function closeAllModals() {
            document.querySelectorAll('.modal').forEach(modal => modal.classList.remove('show'));
        }
        
        function showStatusMessage(message, type) {
            const statusMessage = document.getElementById('status-message');
            statusMessage.textContent = message;
            statusMessage.className = `mb-4 p-4 rounded text-white ${type === 'sukses' ? 'bg-green-500' : 'bg-red-500'}`;
            statusMessage.classList.remove('hidden');

            setTimeout(() => {
                statusMessage.style.opacity = '0';
                setTimeout(() => { 
                    statusMessage.classList.add('hidden');
                    statusMessage.style.opacity = '1'; 
                }, 500);
            }, 3000);
        }

        document.getElementById('statusForm').addEventListener('submit', handleFormSubmit);
        document.getElementById('paymentForm').addEventListener('submit', handleFormSubmit);
        window.addEventListener('click', (event) => {
            if (event.target.classList.contains('modal')) closeAllModals();
        });

        // INTI REAL-TIME
        fetchAndRenderPesanan(); 
        setInterval(fetchAndRenderPesanan, 10000); 
    });
</script>
</body>
</html>