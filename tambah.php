<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$instansi = $_POST['instansi'];

mysqli_query($koneksi, "INSERT INTO pengunjung VALUES ('', '$nama', '$instansi')");

header("location:index.php");
?>
