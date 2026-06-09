<?php
session_start();
if(!isset($_SESSION['login'])) header("Location: index.php");
include 'koneksi.php';

$id = $_GET['id'];

// Ambil nama file gambar untuk dihapus dari folder
$query_gambar = mysqli_query($conn, "SELECT gambar FROM hewan WHERE id='$id'");
$row = mysqli_fetch_assoc($query_gambar);
$file_gambar = "uploads/" . $row['gambar'];

// Hapus file gambar dari folder jika ada
if(file_exists($file_gambar)) {
    unlink($file_gambar);
}

// Hapus data dari database
mysqli_query($conn, "DELETE FROM hewan WHERE id='$id'");
header("Location: dashboard.php");
?>