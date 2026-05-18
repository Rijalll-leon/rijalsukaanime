<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$instansi = $_POST['instansi'];

mysqli_query($koneksi, "UPDATE pengunjung SET nama='$nama', pengunjung='$pengunjung' WHERE id='$id'");

header("location:index.php");
?>
