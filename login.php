<?php
session_start();

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    require_once 'config/connection.php';

    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($username) || empty($password)) {
        $error_message = "Username dan Password wajib diisi.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                // === BLOK PERUBAHAN ADA DI SINI ===
                if ($user['role'] == 'admin') {
                    header("Location: admin/index.php");
                    exit();
                } elseif (in_array($user['role'], ['kasir', 'staff'])) {
                    header("Location: admin/index.php");
                    exit();
                } else {
                    header("Location: index_user.php");
                    exit();
                }
                // === BATAS BLOK PERUBAHAN ===

            } else {
                $error_message = "Username atau password yang Anda masukkan salah.";
            }
        } else {
            $error_message = "Username atau password yang Anda masukkan salah.";
        }
        $stmt->close();
    }
    $conn->close();
}
?>



<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Akun Anda</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Masuk ke Akun Anda</h2>

            <?php if (!empty($error_message)): ?>
                <div id="error-message-box" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 transition-opacity duration-500 ease-out" role="alert">
                    <span class="block sm:inline"><?php echo htmlspecialchars($error_message); ?></span>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="mb-4">
                    <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan Username Anda"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" id="password" name="password" placeholder="••••••••"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex items-center justify-between">
                    <button type="submit"
                        class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Masuk
                    </button>
                </div>
            </form>

            <p class="text-center text-gray-600 text-sm mt-6">
                Belum punya akun?
                <a href="daftar.php" class="text-blue-500 hover:text-blue-700 font-bold">Daftar di sini</a>
            </p>
        </div>
    </div>

    <script>
        const errorBox = document.getElementById('error-message-box');
        if (errorBox) {
            setTimeout(() => {
                errorBox.classList.add('opacity-0');
                setTimeout(() => {
                    errorBox.style.display = 'none';
                }, 500);
            }, 5000);
        }
    </script>

</body>

</html>