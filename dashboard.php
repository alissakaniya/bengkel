<?php
session_start();

// 1. PROTEKSI HALAMAN (HANYA UNTUK ADMIN)
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    // Jika bukan admin, tendang ke login dengan pesan peringatan
    echo "<script>
            alert('Akses Ditolak! Halaman ini hanya untuk Administrator.');
            window.location='login.php';
          </script>";
    exit;
}

// Data simulasi (nanti bisa kamu ganti dengan query database)
$admin_email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Bengkel Pro</title>
    
    <!-- CSS INTERNAL -->
    <style>
        :root {
            --primary-dark: #1c2833;
            --secondary-dark: #17202a;
            --accent-blue: #3498db;
            --bg-light: #f4f7f6;
            --text-gray: #7f8c8d;
        }

        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        
        body { 
            margin: 0; 
            display: flex; 
            height: 100vh; 
            background-color: var(--bg-light); 
        }

        /* SIDEBAR ADMIN */
        .sidebar { 
            width: 260px; 
            background-color: var(--primary-dark); 
            color: white; 
            display: flex; 
            flex-direction: column; 
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        .sidebar-brand { 
            padding: 30px 20px; 
            text-align: center; 
            background-color: var(--secondary-dark); 
            font-size: 1.4rem; 
            font-weight: bold; 
            border-bottom: 1px solid #2c3e50; 
        }

        .sidebar-brand span { color: var(--accent-blue); }

        .sidebar-menu { flex: 1; padding: 20px 0; }
        
        .sidebar-menu a { 
            display: block; 
            padding: 15px 25px; 
            color: #bdc3c7; 
            text-decoration: none; 
            transition: 0.3s;
            font-size: 0.95rem;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active { 
            background-color: #2c3e50; 
            color: white; 
            border-left: 5px solid var(--accent-blue);
        }

        /* MAIN CONTENT */
        .main { flex: 1; display: flex; flex-direction: column; overflow-y: auto; }
        
        header { 
            background: white; 
            padding: 15px 40px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 1px solid #e1e4e8; 
        }

        .content { padding: 35px; }

        .welcome-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        /* STATS GRID */
        .grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
            gap: 25px; 
        }

        .card-stat { 
            background: white; 
            padding: 25px; 
            border-radius: 12px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); 
            border-top: 4px solid var(--accent-blue);
        }

        .card-stat h3 { margin: 0; color: var(--text-gray); font-size: 0.8rem; text-transform: uppercase; }
        .card-stat p { margin: 10px 0 0; font-size: 2rem; font-weight: bold; color: #2c3e50; }

        .btn-logout {
            background-color: #e74c3c;
            color: white;
            padding: 8px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .status-badge {
            background: #e8f4fd;
            color: #3498db;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-brand">BENGKEL<span>PRO</span></div>
        <div class="sidebar-menu">
            <a href="dashboard.php" class="active">🏠 Dashboard Admin</a>
            <a href="#">👥 Data Pelanggan</a>
            <a href="#">🚗 Antrean Servis</a>
            <a href="#">👨‍🔧 Kelola Mekanik</a>
            <a href="#">📦 Stok Sparepart</a>
            <a href="#">📊 Laporan Bulanan</a>
        </div>
    </div>

    <!-- MAIN AREA -->
    <div class="main">
        <header>
            <div>
                <span class="status-badge">ADMINISTRATOR</span>
            </div>
            <div style="display: flex; align-items: center; gap: 20px;">
                <span style="font-size: 0.9rem; color: #555;"><?php echo $admin_email; ?></span>
                <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin ingin keluar?')">Keluar</a>
            </div>
        </header>

        <div class="content">
            <div class="welcome-card">
                <h2 style="margin:0 0 10px 0;">Halo, Administrator! 👋</h2>
                <p style="color:#666; margin:0;">Ini adalah panel khusus manajemen bengkel. Anda dapat mengelola seluruh operasional dari sini.</p>
            </div>

            <div class="grid">
                <div class="card-stat">
                    <h3>Total Pelanggan</h3>
                    <p>42</p>
                </div>
                <div class="card-stat" style="border-color: #2ecc71;">
                    <h3>Servis Selesai</h3>
                    <p>15</p>
                </div>
                <div class="card-stat" style="border-color: #f39c12;">
                    <h3>Menunggu Konfirmasi</h3>
                    <p>8</p>
                </div>
                <div class="card-stat" style="border-color: #e74c3c;">
                    <h3>Stok Menipis</h3>
                    <p>3</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>