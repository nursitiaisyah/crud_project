<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = $conn->prepare("SELECT * FROM siswa WHERE id = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();
$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Siswa</title>
</head>

<body>
    <h2>Edit Data Siswa</h2>

    <form action="proses.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
        <p>
            <label>Nama:</label><br>
            <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required>
        </p>
        <p>
            <label>Email:</label><br>
            <input type="email" name="email" value="<?php echo $data['email']; ?>" required>
        </p>
        <button type="submit" name="update">Update</button>
        <a href="index.php">Kembali</a>
    </form>
</body>

</html>