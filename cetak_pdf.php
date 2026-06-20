<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pendapatan Fotokopi</title>
    <style>
        /* Mengatur font dan tampilan kertas secara umum */
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #333; line-height: 1.5; }
        .kertas-a4 { width: 100%; max-width: 800px; margin: 0 auto; padding: 20px; }
        
        /* Kop Laporan */
        .kop-surat { text-align: center; border-bottom: 3px solid #333; padding-bottom: 15px; margin-bottom: 25px; }
        .kop-surat h2 { margin: 0; color: #c05621; letter-spacing: 1px; }
        .kop-surat p { margin: 5px 0 0; font-size: 14px; color: #555; }
        
        /* Desain Tabel Laporan */
        table { width: 100%; border-collapse: collapse; font-size: 13px; margin-bottom: 30px; }
        table, th, td { border: 1px solid #333; }
        th { background-color: #f2f2f2; padding: 10px; text-align: center; }
        td { padding: 8px 10px; }
        
        /* Penataan teks */
        .tengah { text-align: center; }
        .kanan { text-align: right; }
        
        /* CSS Khusus Print (Menghilangkan tombol saat dicetak) */
        @media print {
            @page { margin: 1.5cm; }
            body { background: white; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="kertas-a4">
        
        <button class="no-print" onclick="window.print()" style="margin-bottom: 20px; padding: 10px 15px; background: #c05621; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">🖨️ Simpan ke PDF / Cetak Laporan</button>

        <div class="kop-surat">
            <h2>LAPORAN PENDAPATAN FOTOKOPI</h2>
            <p>Rekapitulasi Sistem Monitoring Transaksi</p>
            <p>Tanggal Cetak: <?php echo date('d/m/Y - H:i'); ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="20%">Tanggal</th>
                    <th width="35%">Nama Layanan</th>
                    <th width="15%">Qty</th>
                    <th width="25%">Total Harga</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($conn, "SELECT transaksi.tanggal, layanan.nama_layanan, transaksi.jumlah, transaksi.total_harga 
                                              FROM transaksi 
                                              JOIN layanan ON transaksi.id_layanan = layanan.id 
                                              ORDER BY transaksi.id ASC");
                $no = 1;
                $grand_total = 0;
                
                while ($row = mysqli_fetch_assoc($query)) {
                    $grand_total += $row['total_harga'];
                    echo "<tr>
                            <td class='tengah'>".$no++."</td>
                            <td class='tengah'>".date('d/m/Y H:i', strtotime($row['tanggal']))."</td>
                            <td>".$row['nama_layanan']."</td>
                            <td class='tengah'>".$row['jumlah']."</td>
                            <td class='kanan'>Rp ".number_format($row['total_harga'], 0, ',', '.')."</td>
                          </tr>";
                }
                ?>
                <tr>
                    <td colspan="4" class="kanan" style="font-weight: bold;">GRAND TOTAL PENDAPATAN</td>
                    <td class="kanan" style="font-weight: bold; color: #c05621;">Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></td>
                </tr>
            </tbody>
        </table>

        <div style="float: right; text-align: center; width: 250px;">
            <p style="margin-bottom: 70px;">Petugas / Kasir</p>
            <p style="text-decoration: underline; font-weight: bold; margin: 0;"><?php echo strtoupper($_SESSION['username']); ?></p>
        </div>

    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>