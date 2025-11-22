<?php
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}

$query = "SELECT * FROM pembayaran_lks";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pembayaran LKS</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 20px; }
        h1 { color: #333; text-align: center; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .logout { text-align: right; margin-bottom: 20px; }
        .add-btn { background-color: #4CAF50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin-bottom: 20px; }
        .add-btn:hover { background-color: #45a049; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #4CAF50; color: white; }
        tr:hover { background-color: #f5f5f5; }
        a { color: #2196F3; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .aksi { white-space: nowrap; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logout">
            <a href="logout.php">Keluar</a> | Welcome, <?php echo $_SESSION['user']; ?>
        </div>
        <h1>Status - Daftar Pembayaran LKS</h1>
        <a href="tambah.php" class="add-btn">Tambah Data Baru</a>
        <table>
            <tr>
                <th>ID</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Nama LKS</th>
                <th>Harga LKS</th>
                <th>Tanggal Pembayaran</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['nama_siswa']; ?></td>
                <td><?php echo $row['kelas']; ?></td>
                <td><?php echo $row['jurusan']; ?></td>
                <td><?php echo $row['nama_lks']; ?></td>
                <td>Rp <?php echo number_format($row['harga_lks'], 2, ',', '.'); ?></td>
                <td><?php echo date('d-m-Y', strtotime($row['tanggal_pembayaran'])); ?></td>
                <td><?php echo $row['status']; ?></td>
                <td class="aksi">
                    <a href="ubah.php?id=<?php echo $row['id']; ?>">Ubah</a> |
                    <a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <div class="back-link" style="text-align: center; margin-top: 20px;">
            <a href="dashboard.php" style="background-color: #2196F3; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">Kembali ke Dashboard</a>
        </div>
    </div>

    <footer style="background: #333; color: white; padding: 20px; text-align: left; margin-top: 50px;">
        <p>Dibuat oleh: Nama Pembuat</p>
        <p>Instagram: @nama_instagram | Nomor HP: +62 123 4567 8901</p>
        <p>&copy; 2025 Pembayaran LKS System</p>
    </footer>
</body>
</html>
