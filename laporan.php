<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pendapatan</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="nav">
        <a href="dashboard.php">Input Transaksi</a>
        <a href="laporan.php">Laporan Penjualan</a>
        <a href="index.php" style="color: #ffcccc;">Logout</a>
    </div>

    <div class="container">
        <h2>Rekapitulasi Pendapatan</h2>
        <table>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Layanan</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
            </tr>
            <?php
            $query = mysqli_query($conn, "SELECT transaksi.tanggal, layanan.nama_layanan, transaksi.jumlah, transaksi.total_harga 
                                          FROM transaksi 
                                          JOIN layanan ON transaksi.id_layanan = layanan.id 
                                          ORDER BY transaksi.tanggal DESC");
            $no = 1;
            $grand_total = 0;
            while ($row = mysqli_fetch_assoc($query)) {
                $grand_total += $row['total_harga'];
                echo "<tr>
                        <td>".$no++."</td>
                        <td>".$row['tanggal']."</td>
                        <td>".$row['nama_layanan']."</td>
                        <td>".$row['jumlah']."</td>
                        <td>Rp ".number_format($row['total_harga'], 0, ',', '.')."</td>
                      </tr>";
            }
            ?>
            <tr>
                <th colspan="4" style="text-align: right;">Grand Total Pendapatan</th>
                <th>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></th>
            </tr>
        </table>
    </div>
</body>
</html>