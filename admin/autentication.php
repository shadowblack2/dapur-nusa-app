<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit();
}

/**
 * Fungsi ini akan memeriksa apakah peran pengguna saat ini
 * ada di dalam daftar peran yang diizinkan untuk mengakses sebuah halaman.
 *
 * @param array|string $allowed_roles Daftar peran yang diizinkan.
 * @return void
 */
function authorize($allowed_roles)
{

    if (!is_array($allowed_roles)) {
        $allowed_roles = [$allowed_roles];
    }

    if (!in_array($_SESSION['role'], $allowed_roles)) {
        http_response_code(403); // Kode 'Forbidden'
        echo "<!DOCTYPE html><html><head><title>Akses Ditolak</title><script src='https://cdn.tailwindcss.com'></script></head><body class='bg-gray-100 flex items-center justify-center h-screen'><div class='text-center'><h1 class='text-4xl font-bold text-red-500'>Akses Ditolak</h1><p class='text-gray-600 mt-2'>Anda tidak memiliki izin untuk mengakses halaman ini.</p><a href='../login.php' class='mt-4 inline-block bg-blue-500 text-white py-2 px-4 rounded'>Kembali ke Login</a></div></body></html>";
        exit();
    }
}
