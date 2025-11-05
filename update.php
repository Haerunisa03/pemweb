<?php 
include 'config.php'; 
$id = $_GET['id'];

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $jk = $_POST['jenis_kelamin'];

    $sql = "UPDATE pendaftar SET nama='$nama', jenis_kelamin='$jk' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
    }
}

$sql = "SELECT * FROM pendaftar WHERE id = $id";
$result = $conn->query($sql);
$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Data</title>
</head>
<body>
    <h2>Update Data</h2>
    <form method="POST" action="">
        Nama: <input type="text" name="nama" value="<?= $data['nama']?>" required><br><br>
        Jenis Kelamin: 
        <select name="jenis_kelamin" required>
            <option value="Laki-laki" <?= $data['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
            <option value="Perempuan" <?= $data['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
        </select><br><br>
        <input type="submit" name="update" value="Update">
    </form>
</body>
</html>
