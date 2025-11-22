<?php
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_siswa = $_POST['nama_siswa'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];
    $nama_lks = $_POST['nama_lks'];
    $harga_lks = $_POST['harga_lks'];
    $tanggal_pembayaran = $_POST['tanggal_pembayaran'];
    $status = $_POST['status'];

    $sql = "INSERT INTO pembayaran_lks (nama_siswa, kelas, jurusan, nama_lks, harga_lks, tanggal_pembayaran, status) VALUES ('$nama_siswa', '$kelas', '$jurusan', '$nama_lks', '$harga_lks', '$tanggal_pembayaran', '$status')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
    } else {
        $error = "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pembayaran LKS</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 20px; }
        h1 { color: #333; text-align: center; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .logout { text-align: right; margin-bottom: 20px; }
        form { display: flex; flex-direction: column; }
        label { margin-bottom: 5px; color: #555; }
        input { margin-bottom: 15px; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        .btn { background-color: #4CAF50; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .btn:hover { background-color: #45a049; }
        .back-link { text-align: center; margin-top: 20px; }
        .error { color: red; text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logout">
            <a href="dashboard.php">Dashboard</a> | <a href="logout.php">Keluar</a> | Welcome, <?php echo $_SESSION['user']; ?>
        </div>
        <h1>Tambah Pembayaran LKS</h1>
        <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
        <form method="post" action="">
            <label for="nama_siswa">Nama Siswa:</label>
            <input type="text" id="nama_siswa" name="nama_siswa" required>

            <label for="kelas">Kelas:</label>
            <select id="kelas" name="kelas" required>
                <option value="">Pilih Kelas</option>
                <option value="10">10</option>
                <option value="11">11</option>
                <option value="12">12</option>
            </select>

            <label for="jurusan">Jurusan:</label>
            <select id="jurusan" name="jurusan" required>
                <option value="">Pilih Jurusan</option>
                <option value="rpl">RPL (Rekayasa Perangkat Lunak)</option>
                <option value="mp">MP (Multimedia)</option>
                <option value="kkbt">KKBT</option>
                <option value="ak">AK (Akuntansi)</option>
                <option value="bd">BD (Bisnis Daring)</option>
                <option value="dkv">DKV (Desain Komunikasi Visual)</option>
            </select>

            <label for="nama_lks">Nama LKS:</label>
            <input type="text" id="nama_lks" name="nama_lks" required>

            <label for="harga_lks">Harga LKS:</label>
            <input type="number" id="harga_lks" step="0.01" name="harga_lks" required>

            <label for="tanggal_pembayaran">Tanggal Pembayaran:</label>
            <input type="date" id="tanggal_pembayaran" name="tanggal_pembayaran" value="<?php echo date('Y-m-d'); ?>" required>

            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <option value="Belum Lunas">Belum Lunas</option>
                <option value="Lunas">Lunas</option>
            </select>

            <button type="submit" class="btn">Tambah</button>
        </form>
        <div class="back-link">
            <a href="index.php">Kembali ke Daftar</a>
        </div>
    </div>

    <footer style="background: #333; color: white; padding: 20px; text-align: left; margin-top: 50px;">
        <p>Dibuat oleh: Nama Pembuat</p>
        <p>Instagram: @nama_instagram | Nomor HP: +62 123 4567 8901</p>
        <p>&copy; 2025 Pembayaran LKS System</p>
    </footer>
</body>
</html>
