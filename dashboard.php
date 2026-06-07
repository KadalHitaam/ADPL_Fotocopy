<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("location: index.php");
}

$pesan = "";
if (isset($_POST['simpan'])) {
    $id_layanan = $_POST['layanan'];
    $jumlah = $_POST['jumlah'];

    // Ambil harga dari tabel layanan
    $query_harga = mysqli_query($conn, "SELECT harga FROM layanan WHERE id='$id_layanan'");
    $data_harga = mysqli_fetch_assoc($query_harga);
    
    $total_harga = $data_harga['harga'] * $jumlah;

    // Simpan ke tabel transaksi
    $insert = mysqli_query($conn, "INSERT INTO transaksi (id_layanan, jumlah, total_harga) VALUES ('$id_layanan', '$jumlah', '$total_harga')");
    
    if ($insert) {
        $pesan = "Transaksi berhasil! Total: Rp " . number_format($total_harga, 0, ',', '.');
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Input Transaksi</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="nav">
        <a href="dashboard.php">Input Transaksi</a>
        <a href="laporan.php">Laporan Penjualan</a>
        <a href="index.php" style="color: #ffcccc;">Logout</a>
    </div>

    <div class="container">
        <h2>Input Transaksi Baru</h2>
        <?php if($pesan != "") echo "<div class='alert'>$pesan</div>"; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Pilih Layanan</label>
                <select name="layanan" required>
                    <option value="">-- Pilih --</option>
                    <?php
                    $layanan = mysqli_query($conn, "SELECT * FROM layanan");
                    while ($row = mysqli_fetch_assoc($layanan)) {
                        echo "<option value='".$row['id']."'>".$row['nama_layanan']." (Rp ".$row['harga'].")</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label>Jumlah (Qty)</label>
                <input type="number" name="jumlah" min="1" required>
            </div>
            <button type="submit" name="simpan">Simpan Transaksi</button>
        </form>
    </div>
</body>
</html>