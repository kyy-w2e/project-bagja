<?php
include 'koneksi.php';

$tanggal = $_GET['tanggal'];

$query = mysqli_query($koneksi, "SELECT * FROM acara WHERE tanggal='$tanggal'");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Lihat Acara</title>

    <link rel="stylesheet" href="style.css">

</head>
<body>

<h2>Acara Tanggal <?= $tanggal; ?></h2>

<a class="btn" href="index.php">Kembali</a>

<?php

while($data = mysqli_fetch_array($query)){

?>

<div style="background:white; padding:20px; margin-top:10px; border-radius:5px;">

    <h3><?= $data['judul']; ?></h3>

    <p><?= $data['deskripsi']; ?></p>

</div>

<?php
}
?>

</body>
</html>