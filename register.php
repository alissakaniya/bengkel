<?php
include 'config.php';

if (isset($_POST['register'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = 'user'; // Secara default jadi user

    // Cek apakah email kosong atau tidak
    if (empty($email) || empty($password)) {
        echo "<script>alert('Data tidak boleh kosong!');</script>";
    } elseif ($password !== $confirm_password) {
        echo "<script>alert('Konfirmasi password tidak cocok!');</script>";
    } else {
        // Cek apakah email sudah ada
        $cek = mysqli_query($conn, "SELECT email FROM user WHERE email = '$email'");
        if (mysqli_num_rows($cek) > 0) {
            echo "<script>alert('Email ini sudah terdaftar!');</script>";
        } else {
            // HASHING PASSWORD (WAJIB)
            $password_hashed = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO user (email, password, role) VALUES ('$email', '$password_hashed', '$role')";
            
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Registrasi Berhasil! Silakan Login.'); window.location='login.php';</script>";
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!-- HTML tetap sama seperti kode kamu -->

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun Bengkel</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        .card h2 { text-align: center; color: #333; margin-bottom: 0.5rem; }
        .card p { text-align: center; color: #777; font-size: 0.9rem; margin-bottom: 1.5rem; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; font-size: 0.9rem; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; outline: none; }
        .form-group input:focus { border-color: #007bff; }
        .btn { width: 100%; padding: 12px; border: none; border-radius: 5px; background-color: #007bff; color: white; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn:hover { background-color: #0056b3; }
        .footer-link { text-align: center; margin-top: 1.5rem; font-size: 0.9rem; }
        .footer-link a { color: #007bff; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="card">
    <h2>Daftar Akun</h2>
    <p>Silakan buat akun pelanggan Anda</p>
    
    <form method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="contoh@mail.com" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Buat password" required>
        </div>
        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input type="password" name="confirm_password" placeholder="Ulangi password" required>
        </div>
        <button type="submit" name="register" class="btn">DAFTAR SEKARANG</button>
    </form>

    <div class="footer-link">
        Sudah punya akun? <a href="login.php">Login</a>
    </div>
</div>

</body>
</html>