<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $nama       = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat     = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_telp    = mysqli_real_escape_string($conn, $_POST['no_telepon']);
    $id_service = $_POST['id_service'];

    // Simpan ke tabel pendaftaran
    $query = "INSERT INTO pendaftaran (nama, alamat, no_telepon, id_service) 
              VALUES ('$nama', '$alamat', '$no_telp', '$id_service')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Pendaftaran Berhasil!'); window.location='dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Service Bengkel</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; margin-top: 10px; }
        button:hover { background-color: #218838; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Service</h2>
    <form method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Masukkan nama Anda" required>
        </div>

        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="no_telepon" placeholder="Contoh: 0812..." required>
        </div>

        <div class="form-group">
            <label>Pilih Layanan</label>
            <select name="id_service" required>
                <option value="" disabled selected>-- Pilih Layanan --</option>
                <?php
                // Mengambil data dari tabel 'services' sesuai gambar Screenshot 2026-05-01 164506.png
                $res = mysqli_query($conn, "SELECT * FROM services");
                
                if (mysqli_num_rows($res) > 0) {
                    while($s = mysqli_fetch_assoc($res)) {
                        // value pakai 'id_service' dan teks pakai 'nama_service' + 'harga'
                        echo "<option value='".$s['id_service']."'>".$s['nama_service']." (Rp ".number_format($s['harga'],0,',','.').")</option>";
                    }
                } else {
                    echo "<option value='' disabled>Belum ada data layanan di database</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="3" placeholder="Alamat lengkap" required></textarea>
        </div>

        <button type="submit" name="submit">Daftar Sekarang</button>
        <a href="dashboard.php" class="btn-back">Kembali ke Dashboard</a>
    </form>
</div>

</body>
</html>