<?php
session_start();
if(!isset($_SESSION['login']) || $_SESSION['role'] != 'user') header("Location: index.php");
include 'koneksi.php';

$id_hewan = $_GET['id'];
$id_user = $_SESSION['id_user'];
$status_pesanan = "Berhasil";

// Catat transaksi ke tabel
$query_transaksi = "INSERT INTO transaksi (id_user, id_hewan, status_pesanan) VALUES ('$id_user', '$id_hewan', '$status_pesanan')";

if(mysqli_query($conn, $query_transaksi)) {
    // Ubah status hewan menjadi Terjual agar hilang dari etalase toko
    mysqli_query($conn, "UPDATE hewan SET status='Terjual' WHERE id='$id_hewan'");
    
    echo "<script>
            alert('Pembelian Berhasil! Terima kasih sudah berbelanja.');
            window.location.href = 'home.php';
          </script>";
} else {
    echo "<script>
            alert('Pembelian Gagal. Silakan coba lagi.');
            window.location.href = 'home.php';
          </script>";
}
?>