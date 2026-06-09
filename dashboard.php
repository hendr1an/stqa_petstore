<?php
session_start();
if(!isset($_SESSION['login'])) header("Location: index.php");
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM hewan ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard - Pet Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-img-top { height: 250px; object-fit: cover; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">🐾 PetStore Admin</a>
            <div class="d-flex">
                <span class="navbar-text me-3 text-white">Halo, Admin!</span>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-dark">Katalog Hewan Peliharaan</h2>
            <a href="tambah.php" class="btn btn-success shadow">+ Tambah Hewan Baru</a>
        </div>

        <div class="row">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                    <img src="uploads/<?= $row['gambar'] ? $row['gambar'] : 'default.png' ?>" class="card-img-top" alt="Foto Hewan">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2"><?= $row['jenis'] ?></span>
                        <h4 class="card-title fw-bold text-dark"><?= $row['nama_hewan'] ?></h4>
                        <h5 class="text-success fw-bold mb-3">Rp <?= number_format($row['harga'], 0, ',', '.') ?></h5>
                        <p class="card-text">Status: <span class="badge bg-success"><?= $row['status'] ?></span></p>
                    </div>
                    <div class="card-footer bg-white border-top-0 d-flex justify-content-end pb-3">
                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-outline-danger btn-sm px-3" onclick="return confirm('Yakin ingin menghapus data hewan ini?')">🗑️ Hapus</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            
            <?php if(mysqli_num_rows($result) == 0): ?>
                <div class="col-12 text-center text-muted mt-5">
                    <h5>Belum ada data hewan. Silakan tambah hewan baru.</h5>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>