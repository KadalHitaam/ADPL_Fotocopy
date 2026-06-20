<?php
session_start();
include 'koneksi.php';

// Proteksi keamanan
if (!isset($_SESSION['username'])) {
    header("location: index.php");
    exit;
}

// Mengatur Header agar browser langsung mengunduh file
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Laporan_Pendapatan_Fotokopi_' . date('d-m-Y') . '.csv');

// Membuka jalur output file
$output = fopen('php://output', 'w');

// Menulis Baris Judul (Header Kolom) di Excel
fputcsv($output, array('No', 'Tanggal Transaksi', 'Nama Layanan', 'Jumlah (Qty)', 'Total Harga (Rp)'));

// Mengambil data dari database
$query = mysqli_query($conn, "SELECT transaksi.tanggal, layanan.nama_layanan, transaksi.jumlah, transaksi.total_harga 
                              FROM transaksi 
                              JOIN layanan ON transaksi.id_layanan = layanan.id 
                              ORDER BY transaksi.id ASC");
$no = 1;
$grand_total = 0;

// Looping untuk memasukkan data baris demi baris ke file CSV
while ($row = mysqli_fetch_assoc($query)) {
    $grand_total += $row['total_harga'];
    fputcsv($output, array(
        $no++, 
        date('d/m/Y H:i', strtotime($row['tanggal'])), 
        $row['nama_layanan'], 
        $row['jumlah'], 
        $row['total_harga']
    ));
}

// Menambahkan baris kosong sebagai jarak, lalu baris Grand Total
fputcsv($output, array('', '', '', '', ''));
fputcsv($output, array('', '', '', 'GRAND TOTAL PENDAPATAN', $grand_total));

// Menutup jalur output
fclose($output);
exit;
?>