<?php
session_start();
if(!isset($_SESSION['login']) || $_SESSION['role'] != 'user') header("Location: index.php");
include 'koneksi.php';

// Hanya tampilkan hewan yang statusnya 'Tersedia'
$result = mysqli_query($conn, "SELECT * FROM hewan WHERE status='Tersedia' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Toko - Pet Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>.card-img-top { height: 250px; object-fit: cover; }</style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">🐾 PetStore</a>
            <div class="d-flex">
                <span class="navbar-text me-3 text-white">Halo, Pembeli (<?= $_SESSION['username'] ?>)!</span>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="text-dark mb-4">Pilih Hewan Peliharaan Impianmu</h2>
        <div class="row">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                    <img src="uploads/<?= $row['gambar'] ? $row['gambar'] : 'default.png' ?>" class="card-img-top" alt="Foto Hewan">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2"><?= $row['jenis'] ?></span>
                        <h4 class="card-title fw-bold text-dark"><?= $row['nama_hewan'] ?></h4>
                        <h5 class="text-success fw-bold mb-3">Rp <?= number_format($row['harga'], 0, ',', '.') ?></h5>
                    </div>
                    <div class="card-footer bg-white border-top-0 pb-3">
                        <a href="beli.php?id=<?= $row['id'] ?>" class="btn btn-success w-100 fw-bold" onclick="return confirm('Yakin ingin membeli hewan ini?')">🛒 Beli Sekarang</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>