<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Pendaftar</title>
</head>
<body>
    <h2>Dashboard Pendaftar</h2>
    <a href="form.php">Form Registrasi</a><br><br>
    <?php
    $sql = "SELECT * FROM pendaftar";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table border='1'>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Gender</th>
                    <th>Aksi</th>
                </tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nama']}</td>
                    <td>{$row['gender']}</td>
                    <td>
                        <a href='detail.php?id={$row['id']}'>Detail</a> |
                        <a href='update.php?id={$row['id']}'>Update</a> |
                        <a href='delete.php?id={$row['id']}'>Delete</a>
                    </td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "Tidak ada data.";
    }
    ?>
</body>
</html>
