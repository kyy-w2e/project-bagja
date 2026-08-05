<?php 
$koneksi = mysqli_connect("localhost","root","","db_kalender");
 
if (mysqli_connect_errno()){
	echo "Koneksi database gagal : " . mysqli_connect_error();
}
 
?>