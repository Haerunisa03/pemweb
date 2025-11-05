<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Registrasi</title>
</head>
<body>
    <h2>Form Tambah Data</h2>
    <form method="POST" action="">
        Nama: <input type="text" name="nama" required><br><br>
        Jenis Kelamin: 
        <select name="jenis_kelamin" required>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select><br><br>
        <input type="submit" name="submit" value="Simpan">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $nama = $_POST['nama'];
        $jk = $_POST['jenis_kelamin'];

        $sql = "INSERT INTO pendaftar (nama, jenis_kelamin) VALUES ('$nama', '$jk')";

        if ($conn->query($sql) === TRUE) {
            header("Location: index.php");
        } else {
            echo "Error: " . $conn->error;
        }
    }
    ?>
</body>
</html>
