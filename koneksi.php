<?php
$koneksi = mysqli_connect("localhost", "root", "", "pengunjung_website");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
