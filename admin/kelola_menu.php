<?php

require_once 'autentication.php';
require_once '../config/connection.php';

// Query untuk menghitung jumlah item di setiap kategori
$sql_counts = "SELECT kategori, COUNT(*) as jumlah FROM menu GROUP BY kategori";
$result_counts = $conn->query($sql_counts);
$counts = [];
while ($row = $result_counts->fetch_assoc()) {
    $counts[$row['kategori']] = $row['jumlah'];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kategori Menu - Dapur Nusa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</head>

<body class="bg-gray-100 font-sans">
    <div class="flex">
        <aside class="w-64 h-screen bg-gray-800 text-white p-4">
            <h1 class="text-2xl font-bold mb-10">Dapur Nusa</h1>
            <nav>
                <ul>
                    <li class="mb-4">
                        <a href="index.php" class="flex items-center p-2 rounded 
                            <?php echo $currentPage == 'index.php' ? 'bg-gray-700' : ''; ?>">
                            <ion-icon name="home-outline" class="mr-3"></ion-icon>
                            Home
                        </a>
                    </li>
                    <?php
                    $allowed_roles_pesanan = ['admin', 'kasir', 'staff'];
                    if (in_array($_SESSION['role'], $allowed_roles_pesanan)):
                    ?>
                        <li class="mb-4">
                            <a href="kelola_pesanan.php" class="flex items-center p-2 hover:bg-gray-700 rounded 
                                <?php echo $currentPage == 'kelola_pesanan.php' ? 'bg-gray-700' : ''; ?>">
                                <ion-icon name="cart-outline" class="mr-3"></ion-icon>
                                Kelola Pesanan
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <li class="mb-4">
                            <a href="laporan_penjualan.php" class="flex items-center p-2 hover:bg-gray-700 rounded 
                                <?php echo $currentPage == 'laporan_penjualan.php' ? 'bg-gray-700' : ''; ?>">
                                <ion-icon name="stats-chart-outline" class="mr-3"></ion-icon> Laporan Penjualan
                            </a>
                        </li>
                        <li class="mb-4">
                            <a href="kelola_menu.php" class="flex items-center p-2 hover:bg-gray-700 rounded 
                                <?php echo in_array($currentPage, ['kelola_menu.php', 'kelola_kategori.php']) ? 'bg-gray-700' : ''; ?>">
                                <ion-icon name="fast-food-outline" class="mr-3"></ion-icon>
                                Kelola Menu
                            </a>
                        </li>
                        <li class="mb-4">
                            <a href="kelola_karyawan.php" class="flex items-center p-2 hover:bg-gray-700 rounded 
                                <?php echo $currentPage == 'kelola_karyawan.php' ? 'bg-gray-700' : ''; ?>">
                                <ion-icon name="people-outline" class="mr-3"></ion-icon>
                                Kelola Karyawan
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </aside>

        <main class="flex-1">
            <header class="bg-white shadow p-6 flex justify-between items-center">
                <h2 class="text-2xl font-semibold text-gray-700">Pilih Kategori Menu</h2>
                <a href="../logout.php" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Logout</a>
            </header>

            <div class="p-8">
                <p class="text-gray-600 mb-6">Silakan pilih kategori menu yang ingin Anda kelola.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                    <a href="kelola_kategori.php?kategori=makanan" class="block bg-white p-8 rounded-xl shadow-md hover:shadow-2xl hover:scale-105 transition-all duration-300 text-center">
                        <div class="flex justify-center mb-4">
                            <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center">
                                <ion-icon name="fast-food-outline" class="text-4xl text-blue-500"></ion-icon>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">Makanan</h3>
                        <p class="text-gray-500 mt-2"><?php echo isset($counts['makanan']) ? $counts['makanan'] : 0; ?> item</p>
                    </a>

                    <a href="kelola_kategori.php?kategori=minuman" class="block bg-white p-8 rounded-xl shadow-md hover:shadow-2xl hover:scale-105 transition-all duration-300 text-center">
                        <div class="flex justify-center mb-4">
                            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center">
                                <ion-icon name="beer-outline" class="text-4xl text-green-500"></ion-icon>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">Minuman</h3>
                        <p class="text-gray-500 mt-2"><?php echo isset($counts['minuman']) ? $counts['minuman'] : 0; ?> item</p>
                    </a>

                    <a href="kelola_kategori.php?kategori=cemilan" class="block bg-white p-8 rounded-xl shadow-md hover:shadow-2xl hover:scale-105 transition-all duration-300 text-center">
                        <div class="flex justify-center mb-4">
                            <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center">
                                <ion-icon name="ice-cream-outline" class="text-4xl text-yellow-500"></ion-icon>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">Cemilan</h3>
                        <p class="text-gray-500 mt-2"><?php echo isset($counts['cemilan']) ? $counts['cemilan'] : 0; ?> item</p>
                    </a>

                </div>
            </div>
        </main>
    </div>
</body>

</html>