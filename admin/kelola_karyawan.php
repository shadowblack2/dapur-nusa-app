<?php
require_once 'autentication.php';
authorize('admin');
require_once '../config/connection.php';

// --- LOGIKA UNTUK PROSES AKSI (EDIT PERAN & HAPUS) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $user_id = $_POST['user_id'];

    if ($action == 'edit_role') {
        $new_role = $_POST['new_role'];
        // PERBAIKAN 1: Mengizinkan nilai 'kitchen' sesuai dengan ENUM di database
        if (in_array($new_role, ['kasir', 'kitchen'])) {
            $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
            $stmt->bind_param("si", $new_role, $user_id);
            if ($stmt->execute()) {
                header("Location: kelola_karyawan.php?status=sukses_edit");
            } else {
                header("Location: kelola_karyawan.php?status=gagal");
            }
            $stmt->close();
        }
        exit();
    } elseif ($action == 'delete') {
        if ($user_id != $_SESSION['user_id']) {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            if ($stmt->execute()) {
                header("Location: kelola_karyawan.php?status=dihapus");
            } else {
                header("Location: kelola_karyawan.php?status=gagal");
            }
            $stmt->close();
        }
        exit();
    }
}

// --- LOGIKA UNTUK MENAMPILKAN DATA ---
$sql = "SELECT id, username, email, role FROM users WHERE role != 'admin' ORDER BY username ASC";
$result = $conn->query($sql);
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Karyawan - Dapur Nusa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <style>
        .modal {
            display: none;
        }

        .modal.show {
            display: flex;
        }

        #status-message {
            transition: opacity 0.5s ease-out;
        }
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
                        <li class="mb-4"><a href="kelola_pesanan.php" class="flex items-center p-2 hover:bg-gray-700 rounded <?php echo $currentPage == 'kelola_pesanan.php' ? 'bg-gray-700' : ''; ?>"><ion-icon name="cart-outline" class="mr-3"></ion-icon>Kelola Pesanan</a></li>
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
                <h2 class="text-2xl font-semibold text-gray-700">Kelola Karyawan</h2>
                <div class="flex items-center">
                    <span class="hidden sm:inline mr-4">Selamat Datang, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
                    <a href="../logout.php" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Logout</a>
                </div>
            </header>

            <div class="p-6">
                <div class="bg-white p-8 rounded-lg shadow-md">
                    <h3 class="text-xl font-semibold mb-6">Daftar Karyawan (Kasir & Staff Dapur)</h3>

                    <?php if (isset($_GET['status'])): ?>
                    <?php endif; ?>

                    <div class="overflow-x-auto">
                        <table class="w-full table-auto">
                            <thead>
                                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                                    <th class="py-3 px-6 text-left">Username</th>
                                    <th class="py-3 px-6 text-left">Email</th>
                                    <th class="py-3 px-6 text-center">Peran (Role)</th>
                                    <th class="py-3 px-6 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-600 text-sm font-light">
                                <?php if ($result && $result->num_rows > 0): ?>
                                    <?php while ($user = $result->fetch_assoc()): ?>
                                        <tr class="border-b border-gray-200 hover:bg-gray-100">
                                            <td class="py-3 px-6 text-left whitespace-nowrap">
                                                <span class="font-medium"><?php echo htmlspecialchars($user['username']); ?></span>
                                            </td>
                                            <td class="py-3 px-6 text-left">
                                                <span><?php echo htmlspecialchars($user['email']); ?></span>
                                            </td>
                                            <td class="py-3 px-6 text-center">
                                                <?php
                                                $role = $user['role'];
                                                $badge_class = '';
                                                if ($role == 'kasir') {
                                                    $badge_class = 'bg-purple-200 text-purple-800';
                                                } elseif ($role == 'kitchen') {
                                                    $badge_class = 'bg-orange-200 text-orange-800';
                                                }
                                                ?>
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full <?php echo $badge_class; ?>">
                                                    <?php echo $role == 'kitchen' ? 'Staff Dapur' : ucfirst($role); ?>
                                                </span>
                                            </td>
                                            <td class="py-3 px-6 text-center">
                                                <div class="flex item-center justify-center">
                                                    <button class="edit-role-btn w-8 h-8 mr-2 text-blue-500 hover:text-blue-800"
                                                        data-id="<?php echo $user['id']; ?>"
                                                        data-username="<?php echo htmlspecialchars($user['username']); ?>"
                                                        data-role="<?php echo $user['role']; ?>">
                                                        <ion-icon name="create-outline" class="text-2xl"></ion-icon>
                                                    </button>
                                                    <form action="kelola_karyawan.php" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus karyawan ini?');">
                                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                        <input type="hidden" name="action" value="delete">
                                                        <button type="submit" class="w-8 h-8 text-red-500 hover:text-red-800">
                                                            <ion-icon name="trash-outline" class="text-2xl"></ion-icon>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4">Tidak ada data karyawan untuk ditampilkan.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div id="editRoleModal" class="modal fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-md">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold">Ubah Peran Karyawan</h3>
                <button class="close-modal-button text-gray-600 hover:text-gray-900 text-3xl">&times;</button>
            </div>
            <form id="editRoleForm" action="kelola_karyawan.php" method="POST">
                <input type="hidden" name="action" value="edit_role">
                <input type="hidden" name="user_id" id="edit_user_id">

                <p class="mb-4">Mengubah peran untuk: <strong id="edit_username_display" class="text-lg"></strong></p>

                <div class="mb-4">
                    <label for="edit_role_select" class="block text-sm font-bold">Peran Baru</label>
                    <select id="edit_role_select" name="new_role" class="mt-1 p-2 border rounded w-full">
                        <option value="kasir">Kasir</option>
                        <option value="kitchen">Staff Dapur</option>
                    </select>
                </div>
                <div class="flex justify-end gap-4 mt-8">
                    <button type="button" class="close-modal-button bg-gray-500 text-white font-bold py-2 px-4 rounded">Batal</button>
                    <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editRoleModal = document.getElementById('editRoleModal');
            const editButtons = document.querySelectorAll('.edit-role-btn');
            const closeModalButtons = document.querySelectorAll('.close-modal-button');

            function closeModal() {
                editRoleModal.classList.remove('show');
            }

            // Buka modal edit dan isi datanya
            editButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const id = button.dataset.id;
                    const username = button.dataset.username;
                    const role = button.dataset.role;

                    document.getElementById('edit_user_id').value = id;
                    document.getElementById('edit_username_display').textContent = username;
                    document.getElementById('edit_role_select').value = role;

                    editRoleModal.classList.add('show');
                });
            });

            // Event listener untuk tombol tutup modal
            closeModalButtons.forEach(button => button.addEventListener('click', closeModal));

            // Tutup modal jika klik area luar
            window.addEventListener('click', (event) => {
                if (event.target == editRoleModal) {
                    closeModal();
                }
            });

            // Hilangkan pesan status setelah 3 detik
            const statusMessage = document.getElementById('status-message');
            if (statusMessage) {
                setTimeout(() => {
                    statusMessage.style.transition = 'opacity 0.5s';
                    statusMessage.style.opacity = '0';
                    setTimeout(() => statusMessage.style.display = 'none', 500);
                }, 3000);
            }
        });
    </script>
</body>

</html>