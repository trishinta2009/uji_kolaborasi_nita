<?php
include 'koneksi.php';

// Membuat tabel pembayaran_lks jika belum ada
$sql_pembayaran = "CREATE TABLE IF NOT EXISTS pembayaran_lks (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_siswa VARCHAR(255) NOT NULL,
    kelas VARCHAR(50) NOT NULL,
    jurusan VARCHAR(100) NOT NULL,
    nama_lks VARCHAR(255) NOT NULL,
    harga_lks DECIMAL(10,2) NOT NULL
)";

if (mysqli_query($conn, $sql_pembayaran)) {
    echo "Tabel pembayaran_lks berhasil dibuat.<br>";
} else {
    echo "Error creating table pembayaran_lks: " . mysqli_error($conn) . "<br>";
}

// Membuat tabel users jika belum ada
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)";

if (mysqli_query($conn, $sql_users)) {
    echo "Tabel users berhasil dibuat.<br>";
    // Insert default user if not exists
    $check_user = "SELECT * FROM users WHERE username='admin'";
    $result = mysqli_query($conn, $check_user);
    if (mysqli_num_rows($result) == 0) {
        $insert_user = "INSERT INTO users (username, password) VALUES ('admin', MD5('admin123'))";
        if (mysqli_query($conn, $insert_user)) {
            echo "User default 'admin' dengan password 'admin123' berhasil dibuat.<br>";
        } else {
            echo "Error inserting default user: " . mysqli_error($conn) . "<br>";
        }
    } else {
        // Update password jika user sudah ada dengan password lama
        $update_password = "UPDATE users SET password = MD5('admin123') WHERE username = 'admin'";
        if (mysqli_query($conn, $update_password)) {
            echo "Password user admin telah diperbarui ke 'admin123'.<br>";
        } else {
            echo "Error updating password: " . mysqli_error($conn) . "<br>";
        }
    }
} else {
    echo "Error creating table users: " . mysqli_error($conn) . "<br>";
}

// Tambahkan kolom transaksi ke tabel pembayaran_lks jika belum ada
$alter_sql = "ALTER TABLE pembayaran_lks
    ADD COLUMN IF NOT EXISTS tanggal_pembayaran DATE NOT NULL DEFAULT CURRENT_DATE,
    ADD COLUMN IF NOT EXISTS status VARCHAR(20) NOT NULL DEFAULT 'Belum Lunas'";
if (mysqli_query($conn, $alter_sql)) {
    echo "Kolom tanggal_pembayaran dan status berhasil ditambahkan.<br>";
} else {
    echo "Error altering table: " . mysqli_error($conn) . "<br>";
}

mysqli_close($conn);
?>
