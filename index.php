<?php include 'koneksi.php'; ?>

<h2>Tambah Data</h2>
<form method="POST" action="tambah.php">
    Nama: <input type="text" name="nama"><br>
    Instansi: <input type="text" name="instansi"><br>
    <button type="submit">Simpan</button>
</form>

<h2>Data Pengunjung</h2>
<table border="1">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Pengunjung</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
$data = mysqli_query($koneksi, "SELECT * FROM pengunjung");
while ($d = mysqli_fetch_array($data)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['instansi'] ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id'] ?>">Edit</a> |
        <a href="hapus.php?id=<?= $d['id'] ?>">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>
