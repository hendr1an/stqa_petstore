<?php
session_start();
if(!isset($_SESSION['login'])) header("Location: index.php");
include 'koneksi.php';

if(isset($_POST['submit'])) {
    $nama = $_POST['nama_hewan'];
    $jenis = $_POST['jenis'];
    $harga = $_POST['harga'];
    $status = "Tersedia";
    
    // Proses Upload Gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $path = "uploads/".$gambar;
    
    // Pindahkan file gambar ke folder uploads
    if(move_uploaded_file($tmp, $path)) {
        $query = "INSERT INTO hewan (nama_hewan, jenis, harga, gambar, status) VALUES ('$nama', '$jenis', '$harga', '$gambar', '$status')";
        if(mysqli_query($conn, $query)) {
            header("Location: dashboard.php");
        }
    } else {
        echo "<script>alert('Gagal mengupload gambar!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Hewan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header bg-dark text-white text-center py-3">
                        <h4 class="mb-0">🐾 Tambah Hewan Jualan</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Hewan</label>
                                <input type="text" name="nama_hewan" class="form-control" placeholder="Contoh: Kucing Persia" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Jenis</label>
                                <select name="jenis" class="form-select" required>
                                    <option value="">Pilih Jenis...</option>
                                    <option value="Kucing">Kucing</option>
                                    <option value="Anjing">Anjing</option>
                                    <option value="Burung">Burung</option>
                                    <option value="Ikan">Ikan</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Upload Foto Hewan</label>
                                <input type="file" name="gambar" class="form-control" accept="image/*" required>
                            </div>
                            <button type="submit" name="submit" class="btn btn-primary w-100 mb-2">💾 Simpan Data</button>
                            <a href="dashboard.php" class="btn btn-outline-secondary w-100">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>