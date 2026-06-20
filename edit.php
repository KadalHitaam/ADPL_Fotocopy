<?php
session_start();
include 'koneksi.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("location: index.php");
    exit;
}

// Cek apakah ada parameter ID dari URL
if (!isset($_GET['id'])) {
    header("location: dashboard.php");
    exit;
}

$id_transaksi = $_GET['id'];

// Proses pembaruan data ketika tombol Update ditekan
if (isset($_POST['update'])) {
    $id_layanan = $_POST['layanan'];
    $jumlah = $_POST['jumlah'];

    // Ambil harga layanan terbaru untuk menghitung ulang total harga
    $query_harga = mysqli_query($conn, "SELECT harga FROM layanan WHERE id='$id_layanan'");
    $data_harga = mysqli_fetch_assoc($query_harga);
    $total_harga = $data_harga['harga'] * $jumlah;

    // Eksekusi pembaruan ke basis data
    $update = mysqli_query($conn, "UPDATE transaksi SET id_layanan='$id_layanan', jumlah='$jumlah', total_harga='$total_harga' WHERE id='$id_transaksi'");

    if ($update) {
        // Notifikasi JavaScript jika sukses
        echo "<script>
                alert('Data transaksi berhasil diperbarui!');
                window.location.href = 'dashboard.php';
              </script>";
    } else {
        echo "<script>alert('Gagal memperbarui data.');</script>";
    }
}

// Ambil data transaksi saat ini untuk ditampilkan di dalam formulir
$query_data = mysqli_query($conn, "SELECT * FROM transaksi WHERE id='$id_transaksi'");
$data_saat_ini = mysqli_fetch_assoc($query_data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Transaksi Fotokopi</title>
    <link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="nav">
        <a href="dashboard.php" style="font-size: 16px; letter-spacing: 0.5px;">Panel Monitoring Fotokopi</a>
        <a href="index.php" style="color: #ffcccc;">Logout</a>
    </div>

    <div class="container" style="max-width: 500px;">
        <h2>Edit Data Transaksi</h2>
        <div style="background: #fdfbf9; padding: 20px; border-radius: 6px; border: 1px solid #e6dfd5;">
            <form method="POST" action="">
                <div class="form-group">
                    <label>Ubah Layanan</label>
                    <select name="layanan" required>
                        <?php
                        // Menampilkan opsi layanan dan memilih otomatis layanan yang sebelumnya digunakan
                        $layanan = mysqli_query($conn, "SELECT * FROM layanan");
                        while ($row = mysqli_fetch_assoc($layanan)) {
                            $selected = ($row['id'] == $data_saat_ini['id_layanan']) ? "selected" : "";
                            echo "<option value='".$row['id']."' $selected>".$row['nama_layanan']." (Rp ".number_format($row['harga'], 0, ',', '.').")</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Ubah Jumlah (Qty)</label>
                    <input type="number" name="jumlah" min="1" value="<?php echo $data_saat_ini['jumlah']; ?>" required>
                </div>
                
                <button type="submit" name="update" style="background-color: #f39c12; margin-bottom: 15px;" onclick="return confirm('Apakah Anda yakin ingin menyimpan perubahan data ini?');">Simpan Pembaruan</button>
                
                <a href="dashboard.php" style="display: block; text-align: center; color: #c05621; text-decoration: none; font-size: 14px; font-weight: 600;">Batal & Kembali ke Dashboard</a>
            </form>
        </div>
    </div>
</body>
</html>