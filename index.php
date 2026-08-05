<?php
include 'koneksi.php';

$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

$jumlahHari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

$firstDay = date('N', strtotime("$tahun-$bulan-01"));

$namaBulan = [
    1 => "Januari",
    2 => "Februari",
    3 => "Maret",
    4 => "April",
    5 => "Mei",
    6 => "Juni",
    7 => "Juli",
    8 => "Agustus",
    9 => "September",
    10 => "Oktober",
    11 => "November",
    12 => "Desember"
];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Kalender Dinamis</title>

    <link rel="stylesheet" href="style.css">

</head>
<body>

<h2>Kalender Dinamis</h2>

<form method="GET">

    <select name="bulan">

        <?php
        for($b = 1; $b <= 12; $b++){
        ?>

        <option value="<?= $b; ?>"
        <?= ($b == $bulan) ? 'selected' : ''; ?>>

            <?= $namaBulan[$b]; ?>

        </option>

        <?php
        }
        ?>

    </select>

    <select name="tahun">

        <?php
        for($t = 2020; $t <= 2030; $t++){
        ?>

        <option value="<?= $t; ?>"
        <?= ($t == $tahun) ? 'selected' : ''; ?>>

            <?= $t; ?>

        </option>

        <?php
        }
        ?>

    </select>

    <button type="submit">Tampilkan</button>

</form>

<br>

<a class="btn" href="tambah.php">+ Tambah Acara</a>

<table>

<tr>
    <th>Senin</th>
    <th>Selasa</th>
    <th>Rabu</th>
    <th>Kamis</th>
    <th>Jumat</th>
    <th>Sabtu</th>
    <th>Minggu</th>
</tr>

<tr>

<?php

for($i = 1; $i < $firstDay; $i++){
    echo "<td></td>";
}

$hari = 1;
$kolom = $firstDay;

while($hari <= $jumlahHari){

    $tanggalFull = "$tahun-$bulan-" . str_pad($hari,2,"0",STR_PAD_LEFT);

    // query dulu
    $query = mysqli_query($koneksi, "SELECT * FROM acara WHERE tanggal='$tanggalFull'");

    // baru hitung jumlah acara
    $cekAcara = mysqli_num_rows($query);

    echo "<td>";

    // kalau ada acara -> merah
    if($cekAcara > 0){

        echo "<div class='tanggal acara'>
        <a href='lihat.php?tanggal=$tanggalFull'>$hari</a>
        </div>";

    }else{

        echo "<div class='tanggal'>
        <a href='lihat.php?tanggal=$tanggalFull'>$hari</a>
        </div>";

    }

    // tampilkan acara
    while($data = mysqli_fetch_array($query)){
        echo "<div class='event'>";
        echo $data['judul'];
        echo "</div>";
    }

    echo "</td>";

    if($kolom % 7 == 0){
        echo "</tr><tr>";
    }

    $hari++;
    $kolom++;
}

?>

</tr>

</table>

</body>
</html>
