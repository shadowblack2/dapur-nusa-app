<?php
// Panggil "satpam" untuk memastikan hanya admin yang bisa akses
require_once 'autentication.php';
// Panggil koneksi ke database
require_once '../config/connection.php';

$currentPage = basename($_SERVER['PHP_SELF']);

// --- 1. AMBIL DATA UNTUK KARTU STATISTIK ---

// DIGANTI: Query total pengguna tidak digunakan lagi di kartu, tapi bisa disimpan jika perlu di tempat lain
// $result_pengguna = $conn->query("SELECT COUNT(id) as total FROM users");
// $total_pengguna = $result_pengguna->fetch_assoc()['total'] ?? 0;

// BARU: Query untuk total pendapatan keseluruhan
$result_pendapatan_total = $conn->query("SELECT SUM(totalHarga) as total FROM pesanan WHERE status_pembayaran = 'Lunas'");
$pendapatan_keseluruhan = $result_pendapatan_total->fetch_assoc()['total'] ?? 0;

// DATA YANG TETAP DIGUNAKAN
$result_pesanan = $conn->query("SELECT COUNT(idPesanan) as total FROM pesanan WHERE DATE(waktuPesan) = CURDATE() AND status != 'draft'");
$total_pesanan_hari_ini = $result_pesanan->fetch_assoc()['total'] ?? 0;
$result_pendapatan = $conn->query("SELECT SUM(totalHarga) as total FROM pesanan WHERE DATE(waktuPesan) = CURDATE() AND status_pembayaran = 'Lunas'");
$pendapatan_hari_ini = $result_pendapatan->fetch_assoc()['total'] ?? 0;
$result_menu = $conn->query("SELECT COUNT(idMenu) as total FROM menu");
$jumlah_menu = $result_menu->fetch_assoc()['total'] ?? 0;

// --- 2. AMBIL DATA UNTUK GRAFIK PENJUALAN MINGGUAN ---
$chart_labels = [];
$chart_data = [];
$sales_data = [];
$query_chart = "
    SELECT DATE(waktuPesan) as tanggal, SUM(totalHarga) as total_harian 
    FROM pesanan 
    WHERE status_pembayaran = 'Lunas' AND waktuPesan >= CURDATE() - INTERVAL 6 DAY 
    GROUP BY DATE(waktuPesan) 
    ORDER BY tanggal ASC;
";
$result_chart = $conn->query($query_chart);
while ($row = $result_chart->fetch_assoc()) {
    $sales_data[$row['tanggal']] = $row['total_harian'];
}
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chart_labels[] = date('d M', strtotime($date));
    $chart_data[] = $sales_data[$date] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - Dapur Nusa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-100 font-sans">

    <div id="sidebar-overlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-20"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 bg-gray-800 text-white w-64 p-4 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out z-30">
        <div class="flex justify-between items-center mb-10">
            <h1 class="text-2xl font-bold">Dapur Nusa</h1>
            <button id="close-sidebar-btn" class="lg:hidden text-2xl">
                <ion-icon name="close-outline"></ion-icon>
            </button>
        </div>
        <nav>
            <ul>
                <li class="mb-4">
                    <a href="index.php" class="flex items-center p-2 hover:bg-gray-700 rounded <?php echo $currentPage == 'index.php' ? 'bg-gray-700' : ''; ?>">
                        <ion-icon name="home-outline" class="mr-3"></ion-icon> Home
                    </a>
                </li>
                <?php if (in_array($_SESSION['role'], ['admin', 'kasir', 'staff'])): ?>
                    <li class="mb-4">
                        <a href="kelola_pesanan.php" class="flex items-center p-2 hover:bg-gray-700 rounded <?php echo $currentPage == 'kelola_pesanan.php' ? 'bg-gray-700' : ''; ?>">
                            <ion-icon name="cart-outline" class="mr-3"></ion-icon> Kelola Pesanan
                        </a>
                    </li>
                <?php endif; ?>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <li class="mb-4">
                        <a href="laporan_penjualan.php" class="flex items-center p-2 hover:bg-gray-700 rounded <?php echo $currentPage == 'laporan_penjualan.php' ? 'bg-gray-700' : ''; ?>">
                            <ion-icon name="stats-chart-outline" class="mr-3"></ion-icon> Laporan Penjualan
                        </a>
                    </li>
                    <li class="mb-4">
                        <a href="kelola_menu.php" class="flex items-center p-2 hover:bg-gray-700 rounded <?php echo in_array($currentPage, ['kelola_menu.php', 'kelola_kategori.php']) ? 'bg-gray-700' : ''; ?>">
                            <ion-icon name="fast-food-outline" class="mr-3"></ion-icon> Kelola Menu
                        </a>
                    </li>
                    <li class="mb-4">
                        <a href="kelola_karyawan.php" class="flex items-center p-2 hover:bg-gray-700 rounded <?php echo $currentPage == 'kelola_karyawan.php' ? 'bg-gray-700' : ''; ?>">
                            <ion-icon name="people-outline" class="mr-3"></ion-icon> Kelola Karyawan
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </aside>

    <div class="relative lg:ml-64 flex-1 flex flex-col">
        <header class="bg-white shadow p-4 lg:p-6 flex justify-between items-center sticky top-0 z-10">
            <button id="open-sidebar-btn" class="lg:hidden text-2xl mr-4">
                <ion-icon name="menu-outline"></ion-icon>
            </button>
            <h2 class="text-xl lg:text-2xl font-semibold text-gray-700">Laporan Penjualan</h2>
            <div class="flex items-center">
                <span class="hidden sm:inline mr-4">Selamat Datang, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
                <a href="../logout.php" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Logout</a>
            </div>
        </header>

        <main class="flex-1 p-4 lg:p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-base lg:text-lg font-semibold text-gray-600">Total Pendapatan</h3>
                    <p class="text-3xl font-bold mt-2">Rp <?php echo number_format($pendapatan_keseluruhan, 0, ',', '.'); ?></p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-base lg:text-lg font-semibold text-gray-600">Pendapatan Hari Ini</h3>
                    <p class="text-3xl font-bold mt-2">Rp <?php echo number_format($pendapatan_hari_ini, 0, ',', '.'); ?></p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-base lg:text-lg font-semibold text-gray-600">Pesanan Hari Ini</h3>
                    <p class="text-3xl font-bold mt-2"><?php echo $total_pesanan_hari_ini; ?></p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-base lg:text-lg font-semibold text-gray-600">Jumlah Menu</h3>
                    <p class="text-3xl font-bold mt-2"><?php echo $jumlah_menu; ?></p>
                </div>
            </div>

            <div class="mt-8 bg-white p-6 rounded-lg shadow">
                <h3 class="text-xl font-semibold mb-4">Grafik Pendapatan 7 Hari Terakhir</h3>
                <div class="relative h-64 md:h-80">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </main>
    </div>

    <script>
        // --- SCRIPT UNTUK MENU RESPONSIVE ---
        const sidebar = document.getElementById('sidebar');
        const openBtn = document.getElementById('open-sidebar-btn');
        const closeBtn = document.getElementById('close-sidebar-btn');
        const overlay = document.getElementById('sidebar-overlay');

        openBtn.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        });

        closeBtn.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });

        // --- SCRIPT UNTUK GRAFIK ---
        document.addEventListener('DOMContentLoaded', function() {
            const chartLabels = <?php echo json_encode($chart_labels); ?>;
            const chartData = <?php echo json_encode($chart_data); ?>;
            const ctx = document.getElementById('salesChart').getContext('2d');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: chartLabels,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: chartData,
                        backgroundColor: 'rgba(22, 163, 74, 0.6)', // Warna hijau
                        borderColor: 'rgba(22, 163, 74, 1)',
                        borderWidth: 1,
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: value => 'Rp ' + new Intl.NumberFormat('id-ID').format(value)
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: context => 'Pendapatan: Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y)
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>

</html>