<?php include 'koneksi.php';
$id = $_GET['id'];
$koneksi->query("DELETE FROM mahasiswa WHERE id_mahasiswa = $id");
header("Location: read.php");
exit;
?>