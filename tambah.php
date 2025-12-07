<?php include 'koneksi.php'; ?>




<?php
if (isset($_GET['pesan']) && $_GET['pesan'] == 'email_sudah_ada') {
    echo '<p style="color: red;">Error: Email yang Anda masukkan sudah terdaftar. Mohon gunakan email lain.</p>';
}

// Tambahkan juga untuk menampilkan error database jika ada
if (isset($_GET['error_msg'])) {
    echo '<p style="color: red;">Kesalahan Database: ' . htmlspecialchars($_GET['error_msg']) . '</p>';
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Tambah Siswa</title>
</head>

<body>
    <h2>Tambah Siswa Baru</h2>

    <form action="proses.php" method="POST">
        <p>
            <label>Nama:</label><br>
            <input type="text" name="nama" required>
        </p>
        <p>
            <label>Email:</label><br>
            <input type="email" name="email" required>
        </p>
        <button type="submit" name="tambah">Simpan</button>
        <a href="index.php">Kembali</a>
    </form>
</body>

</html>