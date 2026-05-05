<?php
session_start();
include 'config.php';

// Proteksi: Hanya admin yang bisa masuk
if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_service'];
    $desc = $_POST['deskripsi'];
    $harga = $_POST['harga'];

    $sql = "INSERT INTO services (nama_service, deskripsi, harga) VALUES ('$nama', '$desc', '$harga')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Layanan berhasil ditambah!'); window.location='dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Tambah Service</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="col-md-6 mx-auto card p-4 shadow">
            <h4>Tambah Layanan Bengkel</h4>
            <form method="POST">
                <div class="mb-3">
                    <label>Nama Layanan</label>
                    <input type="text" name="nama_service" class="form-control" placeholder="Contoh: Ganti Ban" required>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>
                <button type="submit" name="tambah" class="btn btn-primary">Simpan Layanan</button>
                <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>