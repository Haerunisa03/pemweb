<?php
include 'config.php';
$id = $_GET['id'];

$sql = "DELETE FROM pendaftar WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
}
?>
