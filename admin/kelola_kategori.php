<?php
// File: admin/kelola_kategori.php

// 1. Memanggil "satpam" & koneksi
require_once 'autentication.php';
require_once '../config/connection.php';

// 2. Ambil dan validasi kategori dari URL
$kategori_valid = ['makanan', 'minuman', 'cemilan'];
if (!isset($_GET['kategori']) || !in_array($_GET['kategori'], $kategori_valid)) {
    // Jika kategori di URL tidak ada atau tidak valid, arahkan kembali ke halaman pilih kategori
    header("Location: kelola_menu.php");
    exit();
}
// Simpan kategori yang sedang aktif ke dalam variabel
$kategori_sekarang = $_GET['kategori'];

// 3. Logika untuk memproses semua form (Tambah, Edit, Hapus)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {

    $action = $_POST['action'];
    // URL redirect yang benar untuk semua aksi agar kembali ke halaman kategori yang sama
    $redirect_url = "kelola_kategori.php?kategori=$kategori_sekarang";

    // --- Logika untuk MENAMBAH menu ---
    if ($action == 'add') {
        $namaMenu = $_POST['namaMenu'];
        $deskripsi = $_POST['deskripsi'];
        $harga = $_POST['harga'];
        $jumlah_stok = $_POST['jumlah_stok'];
        $kategori = $_POST['kategori']; // Diambil dari hidden input di form tambah

        // Logika Upload Gambar dengan nama unik
        $foto = date('YmdHis') . '_' . basename($_FILES['foto']['name']);
        $target_file = "../uploads/menu/" . $foto;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
            $stmt = $conn->prepare("INSERT INTO menu (namaMenu, deskripsi, harga, jumlah_stok, kategori, foto) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdiss", $namaMenu, $deskripsi, $harga, $jumlah_stok, $kategori, $foto);

            if ($stmt->execute()) {
                header("Location: $redirect_url&status=sukses_tambah");
            } else {
                header("Location: $redirect_url&status=gagal");
            }
            $stmt->close();
        } else {
            header("Location: $redirect_url&status=gagal_upload");
        }
        exit();
    }

    // --- Logika untuk MENGUBAH menu ---
    elseif ($action == 'edit') {
        $idMenu = $_POST['idMenu'];
        $namaMenu = $_POST['namaMenu'];
        $deskripsi = $_POST['deskripsi'];
        $harga = $_POST['harga'];
        $jumlah_stok = $_POST['jumlah_stok'];
        $kategori = $_POST['kategori'];

        if (empty($idMenu)) {
            header("Location: $redirect_url&status=gagal");
            exit();
        }

        // Cek jika ada gambar baru yang di-upload
        if (!empty($_FILES['foto']['name'])) {
            $foto = date('YmdHis') . '_' . basename($_FILES['foto']['name']);
            $target_file = "../uploads/menu/" . $foto;

            if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                $stmt = $conn->prepare("UPDATE menu SET namaMenu=?, deskripsi=?, harga=?, jumlah_stok=?, kategori=?, foto=? WHERE idMenu=?");
                $stmt->bind_param("ssdissi", $namaMenu, $deskripsi, $harga, $jumlah_stok, $kategori, $foto, $idMenu);
            }
        } else {
            // Jika tidak ada gambar baru, jangan update kolom foto
            $stmt = $conn->prepare("UPDATE menu SET namaMenu=?, deskripsi=?, harga=?, jumlah_stok=?, kategori=? WHERE idMenu=?");
            $stmt->bind_param("ssdisi", $namaMenu, $deskripsi, $harga, $jumlah_stok, $kategori, $idMenu);
        }

        if (isset($stmt) && $stmt->execute()) {
            header("Location: $redirect_url&status=sukses_edit");
        } else {
            header("Location: $redirect_url&status=gagal" . (isset($stmt) ? "&error=" . urlencode($stmt->error) : ""));
        }
        if (isset($stmt)) $stmt->close();
        exit();
    }

    // --- Logika untuk MENGHAPUS menu ---
    elseif ($action == 'delete') {
        $idMenu = $_POST['idMenu'];

        $stmt_select = $conn->prepare("SELECT foto FROM menu WHERE idMenu=?");
        $stmt_select->bind_param("i", $idMenu);
        $stmt_select->execute();
        $result_foto = $stmt_select->get_result();
        if ($row_foto = $result_foto->fetch_assoc()) {
            $gambar_path = "../uploads/menu/" . $row_foto['foto'];
            if (file_exists($gambar_path) && !empty($row_foto['foto'])) {
                unlink($gambar_path);
            }
        }
        $stmt_select->close();

        $stmt_delete = $conn->prepare("DELETE FROM menu WHERE idMenu=?");
        $stmt_delete->bind_param("i", $idMenu);
        if ($stmt_delete->execute()) {
            header("Location: $redirect_url&status=dihapus");
        } else {
            header("Location: $redirect_url&status=gagal");
        }
        $stmt_delete->close();
        exit();
    }
}

// 4. Query untuk menampilkan data SESUAI KATEGORI
$stmt_data = $conn->prepare("SELECT * FROM menu WHERE kategori = ? ORDER BY idMenu DESC");
$stmt_data->bind_param("s", $kategori_sekarang);
$stmt_data->execute();
$result = $stmt_data->get_result();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola <?php echo ucfirst($kategori_sekarang); ?> - Dapur Nusa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <style>
        .modal {
            display: none;
        }

        .modal.show {
            display: flex;
        }
    </style>
</head>

<body class="bg-gray-100 font-sans">
    <div class="flex">
        <aside class="w-64 h-screen bg-gray-800 text-white p-4">
            <h1 class="text-2xl font-bold mb-10">Dapur Nusa</h1>
            <nav>
                <ul>
                    <li class="mb-4"><a href="index.php" class="flex items-center p-2 hover:bg-gray-700 rounded"><ion-icon name="grid-outline" class="mr-3"></ion-icon>Dashboard</a></li>
                    <li class="mb-4"><a href="kelola_menu.php" class="flex items-center p-2 bg-gray-700 rounded"><ion-icon name="fast-food-outline" class="mr-3"></ion-icon>Kelola Menu</a></li>
                    <li class="mb-4">
                        <a href="kelola_pesanan.php" class="flex items-center p-2 hover:bg-gray-700 rounded">
                            <ion-icon name="cart-outline" class="mr-3"></ion-icon>
                            Kelola Pesanan
                        </a>
                    </li>
                    <li class="mb-4">
                        <a href="kelola_karyawan.php" class="flex items-center p-2 hover:bg-gray-700 rounded">
                            <ion-icon name="people-outline" class="mr-3"></ion-icon>
                            Kelola Karyawan
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <main class="flex-1">
            <header class="bg-white shadow p-6 flex justify-between items-center">
                <h2 class="text-2xl font-semibold text-gray-700">Kelola Menu <?php echo ucfirst($kategori_sekarang); ?></h2>
                <a href="../logout.php" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Logout</a>
            </header>

            <div class="p-6">
                <div class="bg-white p-8 rounded-lg shadow-md">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-semibold">Daftar <?php echo ucfirst($kategori_sekarang); ?></h3>
                        <div>
                            <a href="kelola_menu.php" class="text-blue-500 hover:underline text-sm mr-4">&larr; Kembali ke Kategori</a>
                            <button id="addMenuButton" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">+ Tambah <?php echo ucfirst($kategori_sekarang); ?></button>
                        </div>
                    </div>

                    <?php if (isset($_GET['status'])): ?>
                        <div id="status-message" class="mb-4 p-4 rounded text-white <?php echo strpos($_GET['status'], 'sukses') !== false || $_GET['status'] == 'dihapus' ? 'bg-green-500' : 'bg-red-500'; ?>">
                            <?php
                            if ($_GET['status'] == 'sukses_tambah') echo "Menu baru berhasil ditambahkan!";
                            if ($_GET['status'] == 'sukses_edit') echo "Menu berhasil diperbarui!";
                            if ($_GET['status'] == 'dihapus') echo "Menu berhasil dihapus.";
                            if ($_GET['status'] == 'gagal' || $_GET['status'] == 'gagal_upload') echo "gagal dilakukan. Silakan coba lagi.";
                            ?>
                        </div>
                    <?php endif; ?>

                    <div class="overflow-x-auto">
                        <table class="w-full table-auto">
                            <thead>
                                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                                    <th class="py-3 px-6 text-left">Foto</th>
                                    <th class="py-3 px-6 text-left">Nama Menu</th>
                                    <th class="py-3 px-6 text-center">Harga</th>
                                    <th class="py-3 px-6 text-center">Stok</th>
                                    <th class="py-3 px-6 text-center">Tanggal Masuk</th>
                                    <th class="py-3 px-6 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-600 text-sm font-light">
                                <?php if ($result->num_rows > 0): ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr class="border-b border-gray-200 hover:bg-gray-100">
                                            <td class="py-3 px-6 text-left"><img src="../uploads/menu/<?php echo !empty($row['foto']) ? htmlspecialchars($row['foto']) : 'placeholder.png'; ?>" alt="Foto Menu" class="w-12 h-12 object-cover rounded"></td>
                                            <td class="py-3 px-6 text-left font-semibold"><?php echo htmlspecialchars($row['namaMenu']); ?></td>
                                            <td class="py-3 px-6 text-center">Rp <?php echo number_format($row['harga']); ?></td>
                                            <td class="py-3 px-6 text-center"><?php echo $row['jumlah_stok']; ?></td>
                                            <td class="py-3 px-6 text-center"><?php echo $row['tanggal']; ?></td>
                                            <td class="py-3 px-6 text-center">
                                                <div class="flex item-center justify-center">
                                                    <button class="edit-button w-8 h-8 mr-2 text-blue-500 hover:text-blue-800"
                                                        data-id="<?php echo $row['idMenu']; ?>"
                                                        data-nama="<?php echo htmlspecialchars($row['namaMenu']); ?>"
                                                        data-deskripsi="<?php echo htmlspecialchars($row['deskripsi']); ?>"
                                                        data-harga="<?php echo $row['harga']; ?>"
                                                        data-stok="<?php echo $row['jumlah_stok']; ?>"
                                                        data-kategori="<?php echo $row['kategori']; ?>">
                                                        <ion-icon name="create-outline" class="text-2xl"></ion-icon>
                                                    </button>
                                                    <form action="kelola_kategori.php?kategori=<?php echo $kategori_sekarang; ?>" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus menu ini?');">
                                                        <input type="hidden" name="idMenu" value="<?php echo $row['idMenu']; ?>">
                                                        <input type="hidden" name="action" value="delete">
                                                        <button type="submit" class="w-8 h-8 text-red-500 hover:text-red-800"><ion-icon name="trash-outline" class="text-2xl"></ion-icon></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4">Belum ada menu untuk kategori <?php echo $kategori_sekarang; ?>.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div id="addModal" class="modal fixed inset-0 bg-black bg-opacity-50 items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-2xl">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold">Tambah <?php echo ucfirst($kategori_sekarang); ?> Baru</h3>
                <button class="close-modal-button text-gray-600 hover:text-gray-900 text-3xl">&times;</button>
            </div>
            <form action="kelola_kategori.php?kategori=<?php echo $kategori_sekarang; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="kategori" value="<?php echo $kategori_sekarang; ?>">
                <div class="mb-4"><label for="add_namaMenu" class="block text-sm font-bold">Nama Menu</label><input type="text" name="namaMenu" class="mt-1 p-2 border rounded w-full" required></div>
                <div class="mb-4"><label for="add_deskripsi" class="block text-sm font-bold">Deskripsi</label><textarea name="deskripsi" rows="3" class="mt-1 p-2 border rounded w-full"></textarea></div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div><label for="add_harga" class="block text-sm font-bold">Harga</label><input type="number" name="harga" class="mt-1 p-2 border rounded w-full" required></div>
                    <div><label for="add_stok" class="block text-sm font-bold">Stok</label><input type="number" name="jumlah_stok" value="0" class="mt-1 p-2 border rounded w-full" required></div>
                </div>
                <div class="mb-4"><label for="add_foto" class="block text-sm font-bold">Foto</label><input type="file" name="foto" class="mt-1 p-2 border rounded w-full" accept="image/*" required></div>
                <div class="flex justify-end gap-4 mt-8">
                    <button type="button" class="close-modal-button bg-gray-500 text-white font-bold py-2 px-4 rounded">Batal</button>
                    <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editModal" class="modal fixed inset-0 bg-black bg-opacity-50 items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-2xl">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold">Edit Menu</h3>
                <button class="close-modal-button text-gray-600 hover:text-gray-900 text-3xl">&times;</button>
            </div>
            <form action="kelola_kategori.php?kategori=<?php echo $kategori_sekarang; ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="idMenu" id="edit_idMenu">
                <div class="mb-4"><label for="edit_namaMenu" class="block text-sm font-bold">Nama Menu</label><input type="text" id="edit_namaMenu" name="namaMenu" class="mt-1 p-2 border rounded w-full" required></div>
                <div class="mb-4"><label for="edit_deskripsi" class="block text-sm font-bold">Deskripsi</label><textarea id="edit_deskripsi" name="deskripsi" rows="3" class="mt-1 p-2 border rounded w-full"></textarea></div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div><label for="edit_harga" class="block text-sm font-bold">Harga</label><input type="number" id="edit_harga" name="harga" class="mt-1 p-2 border rounded w-full" required></div>
                    <div><label for="edit_stok" class="block text-sm font-bold">Stok</label><input type="number" id="edit_stok" name="jumlah_stok" class="mt-1 p-2 border rounded w-full" required></div>
                </div>
                <div class="mb-4"><label for="edit_kategori" class="block text-sm font-bold">Kategori</label><select id="edit_kategori" name="kategori" class="mt-1 p-2 border rounded w-full" required>
                        <option value="makanan">Makanan</option>
                        <option value="minuman">Minuman</option>
                        <option value="cemilan">Cemilan</option>
                    </select></div>
                <div class="mb-4"><label for="edit_foto" class="block text-sm font-bold">Ganti Foto (Opsional)</label><input type="file" name="foto" class="mt-1 p-2 border rounded w-full" accept="image/*"></div>
                <div class="flex justify-end gap-4 mt-8">
                    <button type="button" class="close-modal-button bg-gray-500 text-white font-bold py-2 px-4 rounded">Batal</button>
                    <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // --- JAVASCRIPT UNTUK FUNGSI MODAL ---
        const addModal = document.getElementById('addModal');
        const editModal = document.getElementById('editModal');
        const addMenuButton = document.getElementById('addMenuButton');
        const editButtons = document.querySelectorAll('.edit-button');
        const closeModalButtons = document.querySelectorAll('.close-modal-button');

        function closeModal() {
            addModal.classList.remove('show');
            editModal.classList.remove('show');
        }

        addMenuButton.addEventListener('click', () => addModal.classList.add('show'));

        editButtons.forEach(button => {
            button.addEventListener('click', () => {
                const data = button.dataset;
                document.getElementById('edit_idMenu').value = data.id;
                document.getElementById('edit_namaMenu').value = data.nama;
                document.getElementById('edit_deskripsi').value = data.deskripsi;
                document.getElementById('edit_harga').value = data.harga;
                document.getElementById('edit_stok').value = data.stok;
                document.getElementById('edit_kategori').value = data.kategori;
                editModal.classList.add('show');
            });
        });

        closeModalButtons.forEach(button => button.addEventListener('click', closeModal));

        window.addEventListener('click', (event) => {
            if (event.target == addModal || event.target == editModal) {
                closeModal();
            }
        });

        const statusMessage = document.getElementById('status-message');
        if (statusMessage) {
            setTimeout(() => {
                statusMessage.style.transition = 'opacity 1s';
                statusMessage.style.opacity = '0';
                setTimeout(() => statusMessage.style.display = 'none', 1000);
            }, 3000);
        }
    </script>

</body>

</html>