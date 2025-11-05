<?php 
include 'config.php'; 
$id = $_GET['id'];
$sql = "SELECT * FROM pendaftar WHERE id = $id";
$result = $conn->query($sql);
$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Data</title>
</head>
<body>
    <h2>Detail Pendaftar</h2>
    <p><b>Nama:</b> <?= $data['nama'] ?></p>
    <p><b>Jenis Kelamin:</b> <?= $data['jenis_kelamin'] ?></p>
    <a href="index.php">Kembali</a>
</body>
</html>
