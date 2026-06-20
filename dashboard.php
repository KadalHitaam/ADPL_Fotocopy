<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("location: index.php");
    exit;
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
    } else {
        $pesan = "Gagal menyimpan transaksi.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Monitoring Fotokopi</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="nav">
        <a href="dashboard.php" style="font-size: 16px; letter-spacing: 0.5px;">Panel Monitoring Fotokopi</a>
        <a href="index.php" style="color: #ffcccc;">Logout</a>
    </div>

    <div class="container">
        <h2>Dashboard & Rekapitulasi Transaksi</h2>
        
        <?php if($pesan != "") echo "<div class='alert'>$pesan</div>"; ?>

        <div class="dashboard-grid">
            
            <div class="grid-form">
                <div style="background: #fdfbf9; padding: 20px; border-radius: 6px; border: 1px solid #e6dfd5;">
                    <h3 style="margin-bottom: 15px; color: #5a4b41; font-size: 16px;">Input Transaksi Baru</h3>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Pilih Layanan</label>
                            <select name="layanan" required>
                                <option value="">-- Pilih Layanan --</option>
                                <?php
                                $layanan = mysqli_query($conn, "SELECT * FROM layanan");
                                while ($row = mysqli_fetch_assoc($layanan)) {
                                    echo "<option value='".$row['id']."'>".$row['nama_layanan']." (Rp ".number_format($row['harga'], 0, ',', '.').")</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Jumlah (Qty)</label>
                            <input type="number" name="jumlah" min="1" placeholder="Masukkan jumlah copy/barang" required>
                        </div>
                        <button type="submit" name="simpan">Simpan Transaksi</button>
                    </form>
                </div>
            </div>

            <div class="grid-table">
                <div style="margin-bottom: 15px; display: flex; justify-content: flex-end; gap: 10px;">
                    <a href="cetak_pdf.php" target="_blank" style="padding: 8px 15px; background-color: #e74c3c; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; font-weight: bold; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">📄 Ekspor PDF</a>
        
                    <a href="export_csv.php" style="padding: 8px 15px; background-color: #27ae60; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; font-weight: bold; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">📊 Ekspor CSV</a>
                </div>
            <table>

            </table>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Layanan</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th style="text-align: center; width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Mengambil id transaksi juga untuk keperluan edit dan hapus data
                        $query = mysqli_query($conn, "SELECT transaksi.id AS id_transaksi, transaksi.tanggal, layanan.nama_layanan, transaksi.jumlah, transaksi.total_harga 
                                                      FROM transaksi 
                                                      JOIN layanan ON transaksi.id_layanan = layanan.id 
                                                      ORDER BY transaksi.id DESC");
                        $no = 1;
                        $grand_total = 0;
                        
                        if (mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_assoc($query)) {
                                $grand_total += $row['total_harga'];
                                echo "<tr>
                                        <td>".$no++."</td>
                                        <td>".date('d/m/Y H:i', strtotime($row['tanggal']))."</td>
                                        <td>".$row['nama_layanan']."</td>
                                        <td>".$row['jumlah']."</td>
                                        <td>Rp ".number_format($row['total_harga'], 0, ',', '.')."</td>
                                        <td style='text-align: center;'>
                                            <a href='edit.php?id=".$row['id_transaksi']."' class='btn-edit'>Edit</a>
                                            <a href='hapus.php?id=".$row['id_transaksi']."' class='btn-hapus' onclick=\"return confirm('Apakah Anda yakin ingin menghapus data transaksi ini?');\">Hapus</a>
                                        </td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center; color:#999;'>Belum ada data transaksi hari ini.</td></tr>";
                        }
                        ?>
                        <tr style="font-weight: bold; background-color: #eddcd2;">
                            <td colspan="4" style="text-align: right; background-color: #eddcd2; color: #4a3b32;">Grand Total</td>
                            <td colspan="2" style="background-color: #eddcd2; color: #c05621;">Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</body>
</html>