<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $tanggal = $_POST['tanggal'];
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];

    mysqli_query($koneksi, "INSERT INTO acara VALUES(
        '',
        '$tanggal',
        '$judul',
        '$deskripsi'
    )");

    header("location:index.php");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Acara</title>

    <link rel="stylesheet" href="style.css">

</head>
<body>

<h2>Tambah Acara</h2>

<form method="POST">

    <input type="date" name="tanggal" required>

    <input type="text" name="judul" placeholder="Judul acara" required>

    <textarea name="deskripsi" placeholder="Deskripsi"></textarea>

    <button type="submit" name="simpan">Simpan</button>

</form>

</body>
</html>