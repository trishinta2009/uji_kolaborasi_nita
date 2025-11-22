<?php
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
}

$id = $_GET['id'];
$query = "SELECT * FROM pembayaran_lks WHERE id = $id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    header("Location: index.php");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_siswa = $_POST['nama_siswa'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];
    $nama_lks = $_POST['nama_lks'];
    $harga_lks = $_POST['harga_lks'];
    $tanggal_pembayaran = $_POST['tanggal_pembayaran'];
    $status = $_POST['status'];

    $sql = "UPDATE pembayaran_lks SET nama_siswa='$nama_siswa', kelas='$kelas', jurusan='$jurusan', nama_lks='$nama_lks', harga_lks='$harga_lks', tanggal_pembayaran='$tanggal_pembayaran', status='$status' WHERE id=$id";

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
    <title>Ubah Pembayaran LKS</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 20px; }
        h1 { color: #333; text-align: center; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .logout { text-align: right; margin-bottom: 20px; }
        form { display: flex; flex-direction: column; }
        label { margin-bottom: 5px; color: #555; }
        input { margin-bottom: 15px; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        .btn { background-color: #2196F3; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .btn:hover { background-color: #0b7dda; }
        .back-link { text-align: center; margin-top: 20px; }
        .error { color: red; text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logout">
            <a href="dashboard.php">Dashboard</a> | <a href="logout.php">Keluar</a> | Welcome, <?php echo $_SESSION['user']; ?>
        </div>
        <h1>Ubah Pembayaran LKS</h1>
        <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
        <form method="post" action="">
            <label for="nama_siswa">Nama Siswa:</label>
            <input type="text" id="nama_siswa" name="nama_siswa" value="<?php echo htmlspecialchars($row['nama_siswa']); ?>" required>

            <label for="kelas">Kelas:</label>
            <select id="kelas" name="kelas" required>
                <option value="">Pilih Kelas</option>
                <option value="10" <?php if ($row['kelas'] == '10') echo 'selected'; ?>>10</option>
                <option value="11" <?php if ($row['kelas'] == '11') echo 'selected'; ?>>11</option>
                <option value="12" <?php if ($row['kelas'] == '12') echo 'selected'; ?>>12</option>
            </select>

            <label for="jurusan">Jurusan:</label>
            <select id="jurusan" name="jurusan" required>
                <option value="">Pilih Jurusan</option>
                <option value="rpl" <?php if ($row['jurusan'] == 'rpl') echo 'selected'; ?>>RPL (Rekayasa Perangkat Lunak)</option>
                <option value="mp" <?php if ($row['jurusan'] == 'mp') echo 'selected'; ?>>MP (Multimedia)</option>
                <option value="kkbt" <?php if ($row['jurusan'] == 'kkbt') echo 'selected'; ?>>KKBT</option>
                <option value="ak" <?php if ($row['jurusan'] == 'ak') echo 'selected'; ?>>AK (Akuntansi)</option>
                <option value="bd" <?php if ($row['jurusan'] == 'bd') echo 'selected'; ?>>BD (Bisnis Daring)</option>
                <option value="dkv" <?php if ($row['jurusan'] == 'dkv') echo 'selected'; ?>>DKV (Desain Komunikasi Visual)</option>
            </select>

            <label for="nama_lks">Nama LKS:</label>
            <input type="text" id="nama_lks" name="nama_lks" value="<?php echo htmlspecialchars($row['nama_lks']); ?>" required>

            <label for="harga_lks">Harga LKS:</label>
            <input type="number" id="harga_lks" step="0.01" name="harga_lks" value="<?php echo htmlspecialchars($row['harga_lks']); ?>" required>

            <label for="tanggal_pembayaran">Tanggal Pembayaran:</label>
            <input type="date" id="tanggal_pembayaran" name="tanggal_pembayaran" value="<?php echo htmlspecialchars($row['tanggal_pembayaran']); ?>" required>

            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <option value="Belum Lunas" <?php if ($row['status'] == 'Belum Lunas') echo 'selected'; ?>>Belum Lunas</option>
                <option value="Lunas" <?php if ($row['status'] == 'Lunas') echo 'selected'; ?>>Lunas</option>
            </select>

            <button type="submit" class="btn">Ubah</button>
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
