<?php
include 'koneksi.php'; 
$nis = $_POST['nis']; 
$nama = $_POST['nama']; 
$nilai = $_POST['nilai']; 
mysqli_query($koneksi, "INSERT INTO siswa VALUES('','$nis','$nama','$nilai')"); 
header("location: index.php");
?>