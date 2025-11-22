<?php
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}

// Get statistics
$query_total = "SELECT COUNT(*) as total FROM pembayaran_lks";
$result_total = mysqli_query($conn, $query_total);
$total_records = mysqli_fetch_assoc($result_total)['total'];

$query_lunas = "SELECT COUNT(*) as lunas FROM pembayaran_lks WHERE status = 'Lunas'";
$result_lunas = mysqli_query($conn, $query_lunas);
$total_lunas = mysqli_fetch_assoc($result_lunas)['lunas'];

$query_pendapatan = "SELECT SUM(harga_lks) as total_pendapatan FROM pembayaran_lks WHERE status = 'Lunas'";
$result_pendapatan = mysqli_query($conn, $query_pendapatan);
$total_pendapatan = (float) mysqli_fetch_assoc($result_pendapatan)['total_pendapatan'];

$query_belum_lunas = "SELECT COUNT(*) as belum_lunas FROM pembayaran_lks WHERE status = 'Belum Lunas'";
$result_belum_lunas = mysqli_query($conn, $query_belum_lunas);
$total_belum_lunas = mysqli_fetch_assoc($result_belum_lunas)['belum_lunas'];

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Pembayaran LKS</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .dashboard-container {
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            backdrop-filter: blur(10px);
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        h1 {
            color: #333;
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        .welcome {
            font-size: 1.2em;
            color: #666;
            margin-bottom: 20px;
        }
        .stats {
            display: flex;
            justify-content: space-around;
            margin-bottom: 50px;
            flex-wrap: wrap;
            gap: 20px;
        }
        .stat-card {
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            min-width: 200px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card.total { background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); }
        .stat-card.paid { background: linear-gradient(135deg, #ab93ca 0%, #c79cc8 100%); }
        .stat-card.revenue { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .stat-card.pending { background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); }
        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }
        .stat-label {
            font-size: 1.1em;
            opacity: 0.9;
        }
        .menu {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }
        .menu-item {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 25px;
            text-decoration: none;
            border-radius: 15px;
            text-align: center;
            min-width: 180px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.4);
        }
        .menu-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        .menu-item:hover::before {
            left: 100%;
        }
        .menu-item.add { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .menu-item.logout { background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); color: #333; }
        .menu-item strong {
            display: block;
            font-size: 20px;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }
        .menu-item p {
            margin: 0;
            font-size: 14px;
            position: relative;
            z-index: 1;
        }
        .menu-item .icon {
            font-size: 2.5em;
            margin-bottom: 10px;
            display: block;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <h1>🏫 Dashboard Pembayaran LKS</h1>
            <div class="welcome">
                Selamat datang, <strong><?php echo $_SESSION['user']; ?></strong>!
            </div>
        </div>

        <div class="stats">
            <div class="stat-card total">
                <span class="stat-number"><?php echo $total_records; ?></span>
                <span class="stat-label">Total Rekaman</span>
            </div>
            <div class="stat-card paid">
                <span class="stat-number"><?php echo $total_lunas; ?></span>
                <span class="stat-label">Sudah Lunas</span>
            </div>
            <div class="stat-card revenue">
                <span class="stat-number">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></span>
                <span class="stat-label">Total Pendapatan</span>
            </div>
            <div class="stat-card pending">
                <span class="stat-number"><?php echo $total_belum_lunas; ?></span>
                <span class="stat-label">Belum Lunas</span>
            </div>
        </div>

        <div class="menu">
            <a href="index.php" class="menu-item">
                <span class="icon">📊</span>
                <strong>Status</strong>
                <p>Lihat daftar pembayaran</p>
            </a>
            <a href="tambah.php" class="menu-item add">
                <span class="icon">➕</span>
                <strong>Tambah</strong>
                <p>Tambah data baru</p>
            </a>
            <a href="logout.php" class="menu-item logout">
                <span class="icon">🚪</span>
                <strong>Keluar</strong>
                <p>Keluar dari sistem</p>
            </a>
        </div>
    </div>

    <footer style="background: #333; color: white; padding: 15px; text-align: center; margin-top: 30px;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <p style="margin: 0; font-size: 14px;">Dibuat oleh: Nama Pembuat</p>
            <p style="margin: 5px 0; font-size: 14px;">Instagram: @nama_instagram | Nomor HP: +62 123 4567 8901</p>
            <p style="margin: 0; font-size: 14px;">&copy; 2025 Pembayaran LKS System</p>
        </div>
    </footer>
</body>
</html>
