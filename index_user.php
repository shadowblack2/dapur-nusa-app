<?php
session_start();
require_once 'config/connection.php';
if (!$conn || $conn->connect_error) {
    die("Koneksi Gagal: " . ($conn->connect_error ?? 'Error tidak diketahui'));
}

$sql_menu = "SELECT idMenu, namaMenu, deskripsi, harga, foto, kategori, jumlah_stok FROM menu WHERE jumlah_stok > 0 ORDER BY kategori, namaMenu ASC";
$menuItems = $conn->query($sql_menu)->fetch_all(MYSQLI_ASSOC);

$sql_meja = "SELECT idMeja, nomorMeja FROM meja ORDER BY nomorMeja ASC";
$semua_meja = $conn->query($sql_meja)->fetch_all(MYSQLI_ASSOC);

$menuPerKategori = ['makanan' => [], 'minuman' => [], 'cemilan' => []];
foreach ($menuItems as $item) {
    $menuPerKategori[$item['kategori']][] = $item;
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dapur Nusa - Pemesanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <style>
        .loader {
            border-top-color: #3498db;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body class="bg-gray-100">

    <header class="bg-white shadow-sm sticky top-0 z-30">
        <nav class="container mx-auto px-4 sm:px-6 py-3 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800">Dapur Nusa</h1>
            <div class="relative">
                <button id="keranjang-button" class="text-gray-700 hover:text-green-600">
                    <ion-icon name="cart" class="text-3xl"></ion-icon>
                    <span id="keranjang-badge" class="absolute -top-1 -right-2 bg-red-600 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center hidden">0</span>
                </button>
            </div>
        </nav>
    </header>

    <main class="container mx-auto px-4 sm:px-6 py-8">
        <?php foreach ($menuPerKategori as $kategori => $items): if (!empty($items)): ?>
                <section id="<?php echo $kategori; ?>" class="mb-12">
                    <h2 class="text-2xl font-bold text-gray-700 mb-6 border-b-2 border-green-500 pb-2"><?php echo ucfirst($kategori); ?></h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        <?php foreach ($items as $item): ?>
                            <div id="menu-<?php echo $item['idMenu']; ?>" class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col">
                                <img class="h-48 w-full object-cover" src="uploads/menu/<?php echo htmlspecialchars($item['foto']); ?>" alt="<?php echo htmlspecialchars($item['namaMenu']); ?>">
                                <div class="p-4 flex flex-col flex-grow">
                                    <h3 class="font-semibold text-lg text-gray-800"><?php echo htmlspecialchars($item['namaMenu']); ?></h3>
                                    <p class="text-xs text-gray-500 mt-1">Stok Tersisa: <span class="font-bold"><?php echo $item['jumlah_stok']; ?></span></p>
                                    <p class="text-gray-500 text-sm mt-2 flex-grow"><?php echo htmlspecialchars($item['deskripsi']); ?></p>
                                    <div class="flex justify-between items-center mt-4">
                                        <span class="text-xl font-bold text-green-600">Rp<?php echo number_format($item['harga'], 0, ',', '.'); ?></span>
                                        <button class="pesan-button bg-green-500 text-white font-semibold py-2 px-4 rounded-lg hover:bg-green-600 transition-colors" data-id="<?php echo $item['idMenu']; ?>">Pesan</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
        <?php endif;
        endforeach; ?>
    </main>

    <div id="cart-modal" class="hidden fixed inset-0 bg-black bg-opacity-60 z-40 flex justify-end">
        <div class="bg-white w-full sm:w-96 h-full shadow-2xl flex flex-col">
            <div class="p-4 flex justify-between items-center border-b">
                <h3 class="text-xl font-bold">Keranjang Anda</h3>
                <button id="close-cart-button" class="text-gray-500 hover:text-gray-800"><ion-icon name="close-circle" class="text-2xl"></ion-icon></button>
            </div>
            <div id="keranjang-modal-items" class="p-4 flex-grow overflow-y-auto">
            </div>
            <div class="p-4 border-t bg-gray-50">
                <div class="flex justify-between font-bold text-lg mb-4">
                    <span>Total:</span>
                    <span id="keranjang-modal-total">Rp 0</span>
                </div>
                <button id="checkout-button" class="w-full bg-green-500 text-white py-3 rounded-lg font-bold hover:bg-green-600 disabled:bg-gray-400">Pilih Meja & Pesan</button>
            </div>
        </div>
    </div>

    <div id="meja-modal" class="hidden fixed inset-0 bg-black bg-opacity-60 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-sm">
            <h3 class="text-xl font-bold mb-4">Selesaikan Pesanan</h3>
            <label for="pilih_meja" class="block text-sm font-semibold mb-2">Pilih Meja:</label>
            <select id="pilih_meja" class="w-full p-2 border rounded-lg">
                <option value="">-- Pilih Nomor Meja --</option>
                <?php foreach ($semua_meja as $meja): ?>
                    <option value="<?php echo $meja['idMeja']; ?>">Meja <?php echo htmlspecialchars($meja['nomorMeja']); ?></option>
                <?php endforeach; ?>
            </select>
            <div class="mt-6 flex justify-end space-x-3">
                <button id="batal-meja-button" class="bg-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300">Batal</button>
                <button id="submit-order-button" class="bg-green-500 text-white font-bold px-4 py-2 rounded-lg hover:bg-green-600">Konfirmasi Pesanan</button>
            </div>
        </div>
    </div>

    <div id="order-tracker" class="hidden fixed bottom-4 right-4 bg-white p-4 rounded-lg shadow-2xl w-full max-w-xs border-l-4 border-blue-500">
        <div class="flex items-start">
            <div id="tracker-icon" class="text-blue-500 text-2xl mr-3 pt-1">
                <ion-icon name="information-circle-outline"></ion-icon>
            </div>
            <div class="flex-1">
                <h4 class="font-bold">Status Pesanan Anda</h4>
                <p id="tracker-status" class="text-gray-700">Mengecek status...</p>
                <p id="tracker-payment" class="text-xs font-semibold mt-1"></p>
            </div>
            <button id="close-tracker" class="text-gray-400 hover:text-gray-700">&times;</button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // --- ELEMEN-ELEMEN ---
            const keranjangButton = document.getElementById('keranjang-button');
            const cartModal = document.getElementById('cart-modal');
            const closeCartButton = document.getElementById('close-cart-button');
            const keranjangModalItems = document.getElementById('keranjang-modal-items');
            const keranjangBadge = document.getElementById('keranjang-badge');
            const keranjangModalTotal = document.getElementById('keranjang-modal-total');
            const checkoutButton = document.getElementById('checkout-button');
            const mejaModal = document.getElementById('meja-modal');
            const batalMejaButton = document.getElementById('batal-meja-button');
            const submitOrderButton = document.getElementById('submit-order-button');
            const pilihMejaSelect = document.getElementById('pilih_meja');
            const orderTracker = document.getElementById('order-tracker');
            const trackerIcon = document.getElementById('tracker-icon');
            const trackerStatus = document.getElementById('tracker-status');
            const trackerPayment = document.getElementById('tracker-payment');
            const closeTrackerButton = document.getElementById('close-tracker');
            let statusInterval;

            // --- FUNGSI TRACKER ---
            const updateTrackerUI = (status, paymentStatus) => {
                trackerStatus.textContent = status;
                trackerPayment.textContent = paymentStatus;

                let iconName = 'hourglass-outline';
                let borderColor = 'border-blue-500';
                let iconColor = 'text-blue-500';

                if (status === 'Dimasak') {
                    iconName = 'flame-outline';
                    borderColor = 'border-yellow-500';
                    iconColor = 'text-yellow-500';
                } else if (status === 'Siap') {
                    iconName = 'restaurant-outline';
                    borderColor = 'border-green-500';
                    iconColor = 'text-green-500';
                } else if (status === 'Diantar') {
                    iconName = 'walk-outline';
                    borderColor = 'border-purple-500';
                    iconColor = 'text-purple-500';
                }

                orderTracker.className = `fixed bottom-4 right-4 bg-white p-4 rounded-lg shadow-2xl w-full max-w-xs border-l-4 ${borderColor}`;
                trackerIcon.className = `${iconColor} text-2xl mr-3 pt-1`;
                trackerIcon.innerHTML = `<ion-icon name="${iconName}"></ion-icon>`;

                if (paymentStatus === 'Lunas') {
                    trackerPayment.className = 'text-xs font-semibold mt-1 text-green-700';
                } else {
                    trackerPayment.className = 'text-xs font-semibold mt-1 text-red-700';
                }
            };

            const pollStatus = async () => {
                try {
                    const response = await fetch('admin/api_get_status.php');
                    const result = await response.json();

                    if (result.status === 'sukses') {
                        orderTracker.classList.remove('hidden');
                        updateTrackerUI(result.data.status, result.data.status_pembayaran);

                        if (result.data.status_pembayaran === 'Lunas') {
                            clearInterval(statusInterval);
                            trackerStatus.textContent = "Pesanan selesai. Terima kasih!";
                        }
                    } else {
                        orderTracker.classList.add('hidden');
                        clearInterval(statusInterval);
                    }
                } catch (error) {
                    console.error("Gagal mengecek status:", error);
                    clearInterval(statusInterval);
                }
            };

            closeTrackerButton.addEventListener('click', () => {
                orderTracker.classList.add('hidden');
                clearInterval(statusInterval);
            });

            // --- FUNGSI-FUNGSI KERANJANG ---
            const updateCartDisplay = (cart) => {
                const items = cart.items || [];
                keranjangBadge.textContent = items.reduce((sum, item) => sum + item.qty, 0);
                keranjangBadge.classList.toggle('hidden', items.length === 0);

                if (items.length === 0) {
                    keranjangModalItems.innerHTML = '<p class="text-center text-gray-500">Keranjang Anda kosong.</p>';
                    checkoutButton.disabled = true;
                } else {
                    keranjangModalItems.innerHTML = '';
                    items.forEach(item => {
                        keranjangModalItems.innerHTML += `
                            <div class="flex items-center justify-between mb-3 pb-3 border-b border-gray-200">
                                <div class="flex-grow pr-3">
                                    <p class="font-semibold">${item.namaMenu}</p>
                                    <p class="text-sm text-gray-600">${item.qty} x Rp ${new Intl.NumberFormat('id-ID').format(item.harga)}</p>
                                </div>
                                <div class="flex items-center">
                                    <p class="font-bold mr-4 text-gray-800">Rp ${new Intl.NumberFormat('id-ID').format(item.subtotal)}</p>
                                    <button class="hapus-item-button text-red-500 hover:text-red-700 transition-colors" data-id="${item.idMenu}" title="Hapus Item">
                                        <ion-icon name="trash-outline" class="text-xl align-middle"></ion-icon>
                                    </button>
                                </div>
                            </div>
                        `;
                    });
                    checkoutButton.disabled = false;
                }
                keranjangModalTotal.textContent = `Rp ${new Intl.NumberFormat('id-ID').format(cart.total || 0)}`;
            };

            const fetchCart = async () => {
                try {
                    const response = await fetch('admin/cart_action.php?action=get');
                    const result = await response.json();
                    if (result.status === 'sukses' && result.data) {
                        updateCartDisplay(result.data);
                    }
                } catch (error) {
                    console.error("Gagal mengambil keranjang:", error);
                }
            };

            const addToCart = async (menuId) => {
                if (!menuId) return;

                try {
                    const response = await fetch('admin/cart_action.php?action=add', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            menu_id: menuId
                        })
                    });
                    const contentType = response.headers.get("content-type");
                    if (!contentType || !contentType.includes("application/json")) {
                        const textResponse = await response.text();
                        throw new Error("Respons dari server bukan format JSON: " + textResponse);
                    }

                    const result = await response.json();
                    if (result.status === 'sukses') {
                        updateCartDisplay(result.data);
                        const notif = document.createElement('div');
                        notif.className = 'fixed top-5 right-5 bg-green-500 text-white py-2 px-4 rounded-lg shadow-lg';
                        notif.textContent = result.message;
                        document.body.appendChild(notif);
                        setTimeout(() => notif.remove(), 2000);
                    } else {
                        alert(result.message || 'Gagal menambahkan item');
                    }
                } catch (error) {
                    console.error("Kesalahan pada fungsi addToCart:", error);
                    alert("Terjadi kesalahan. Cek console (F12) untuk detail teknis.");
                }
            };

            const removeFromCart = async (menuId) => {
                if (!menuId) return;
                try {
                    const response = await fetch('admin/cart_action.php?action=remove', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            menu_id: menuId
                        })
                    });
                    const result = await response.json();
                    if (result.status === 'sukses') {
                        updateCartDisplay(result.data);
                    } else {
                        alert(result.message || 'Gagal menghapus item dari keranjang.');
                    }
                } catch (error) {
                    console.error("Gagal menghapus item:", error);
                    alert("Terjadi kesalahan saat menghapus item.");
                }
            };

            const submitOrder = async () => {
                const mejaId = pilihMejaSelect.value;
                if (!mejaId) {
                    alert("Silakan pilih meja terlebih dahulu.");
                    return;
                }
                const formData = new FormData();
                formData.append('meja_id', mejaId);

                try {
                    const response = await fetch('admin/cart_action.php?action=submit_order', {
                        method: 'POST',
                        body: formData
                    });
                    const result = await response.json();
                    if (result.status === 'sukses') {
                        alert(result.message);
                        mejaModal.classList.add('hidden');
                        cartModal.classList.add('hidden');
                        fetchCart(); // Refresh keranjang (seharusnya jadi kosong)
                        pollStatus(); // Mulai cek status pesanan baru
                        statusInterval = setInterval(pollStatus, 10000);
                    } else {
                        alert("Gagal: " + result.message);
                    }
                } catch (error) {
                    alert("Terjadi kesalahan. Cek console untuk detail.");
                    console.error("Gagal menyelesaikan pesanan:", error);
                }
            };

            // --- EVENT LISTENERS ---
            document.querySelector('main').addEventListener('click', (e) => {
                if (e.target.classList.contains('pesan-button')) {
                    const menuId = e.target.dataset.id;
                    addToCart(menuId);
                }
            });

            keranjangModalItems.addEventListener('click', (e) => {
                const deleteButton = e.target.closest('.hapus-item-button');
                if (deleteButton) {
                    const menuId = deleteButton.dataset.id;
                    removeFromCart(menuId);
                }
            });

            keranjangButton.addEventListener('click', () => {
                cartModal.classList.remove('hidden');
                fetchCart();
            });

            closeCartButton.addEventListener('click', () => cartModal.classList.add('hidden'));

            checkoutButton.addEventListener('click', () => {
                mejaModal.classList.remove('hidden');
            });

            batalMejaButton.addEventListener('click', () => mejaModal.classList.add('hidden'));
            submitOrderButton.addEventListener('click', submitOrder);

            // --- INISIALISASI ---
            pollStatus();
            fetchCart();
        });
    </script>
</body>

</html>