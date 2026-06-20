<?php
session_start();
include 'koneksi.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("location: index.php");
    exit;
}

// Ambil ID dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Jalankan kueri hapus
    $hapus = mysqli_query($conn, "DELETE FROM transaksi WHERE id='$id'");

    if ($hapus) {
        // Jika berhasil, kembalikan ke dashboard dengan pesan sukses
        echo "<script>
                alert('Data transaksi berhasil dihapus!');
                window.location.href = 'dashboard.php';
              </script>";
    } else {
        // Jika gagal, tampilkan pesan gagal
        echo "<script>
                alert('Gagal menghapus data.');
                window.location.href = 'dashboard.php';
              </script>";
    }
} else {
    header("location: dashboard.php");
}
?>