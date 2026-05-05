<?php
// PASTIKAN TIDAK ADA SPASI SEBELUM TAG PHP INI
session_start();
include 'config.php';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Ambil data user berdasarkan email
    $query = mysqli_query($conn, "SELECT * FROM user WHERE email = '$email'");
    
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);

        // VERIFIKASI PASSWORD HASH
        if (password_verify($password, $row['password'])) {
            // Set semua session yang dibutuhkan
            $_SESSION['login']   = true;
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['email']   = $row['email'];
            $_SESSION['role']    = $row['role'];

            echo "<script>alert('Login Berhasil sebagai " . $_SESSION['role'] . "!'); window.location='dashboard.php';</script>";
            exit;
        } else {
            // Jika password di DB teks biasa dan di sini verify, pasti gagal
            echo "<script>alert('Password salah! Pastikan akun didaftar lewat sistem, bukan ketik manual di DB.');</script>";
        }
    } else {
        echo "<script>alert('Email tidak ditemukan!');</script>";
    }
}
?>
<!-- HTML tetap sama seperti kode kamu -->

<!DOCTYPE html>
<html>
<head>
    <title>Login Bengkel</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2.5rem; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { text-align: center; color: #333; margin: 0 0 10px; }
        p { text-align: center; color: #777; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 8px; color: #555; font-weight: 600; }
        input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; outline: none; }
        input:focus { border-color: #28a745; box-shadow: 0 0 5px rgba(40,167,69,0.2); }
        .btn { width: 100%; padding: 12px; border: none; border-radius: 8px; background-color: #28a745; color: white; font-weight: bold; cursor: pointer; margin-top: 10px; font-size: 1rem; }
        .btn:hover { background-color: #218838; }
        .footer-link { text-align: center; margin-top: 20px; font-size: 0.9rem; }
        .footer-link a { color: #28a745; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Login</h2>
        <p>Gunakan akun Bengkel Anda</p>
        <form method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="email@anda.com" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" name="login" class="btn">MASUK SEKARANG</button>
        </form>
        <div class="footer-link">
            Belum punya akun? <a href="register.php">Daftar</a>
        </div>
    </div>
</body>
</html>