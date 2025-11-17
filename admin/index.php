<?php
// Panggil "satpam" untuk memastikan hanya admin yang bisa akses
require_once 'autentication.php';
// Ambil nama file saat ini untuk logika 'active link' di sidebar
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Dapur Nusa</title>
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
                <h2 class="text-2xl font-semibold text-gray-700">Home</h2>
                <div class="flex items-center">
                    <span class="mr-4">Selamat Datang, <strong><?php echo htmlspecialchars($_SESSION['username']); ?>!</strong></span>
                    <a href="../logout.php" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                        Logout
                    </a>
                </div>
            </header>

            <div class="p-8">
                <div class="bg-white p-12 rounded-lg shadow-lg text-center">
                    <div class="flex justify-center mb-4">
                        <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center">
                            <ion-icon name="storefront-outline" class="text-5xl text-blue-500"></ion-icon>
                        </div>
                    </div>
                    <h1 class="text-4xl font-bold text-gray-800">
                        Selamat Datang di Halaman <?php echo ucfirst(htmlspecialchars($_SESSION['role'])); ?>
                    </h1>
                    <p class="text-gray-600 mt-4 text-lg">
                        Anda login sebagai <strong><?php echo ucfirst(htmlspecialchars($_SESSION['role'])); ?></strong>.
                    </p>
                    <p class="mt-2 text-gray-500">
                        Gunakan menu navigasi di sebelah kiri untuk mulai mengelola sistem.
                    </p>
                </div>
            </div>
        </main>
    </div>

</body>

</html>