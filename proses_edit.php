<?php
include 'koneksi.php';
$id = $_POST['id'];
$nis = $_POST['nis'];
$nama = $_POST['nama'];
$nilai = $_POST['nilai'];
mysqli_query($koneksi, "UPDATE siswa SET nis='$nis', nama='$nama', nilai='$nilai' WHERE id='$id'");
header("location: index.php");
?>