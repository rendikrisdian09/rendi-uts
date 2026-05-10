<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['pass'];

// Mengambil data user berdasarkan username
$query = "SELECT * FROM user WHERE username = '$username'";
$hasil = mysqli_query($koneksi, $query);
$data = mysqli_fetch_array($hasil);

// Cek apakah user ada dan password cocok
if ($data && $password == $data['password']) {
    $_SESSION['hakakses'] = $data['hakakses'];
    $_SESSION['username'] = $data['username'];
    header("location: index.php");
    exit();
} else { 
    // Jika gagal, arahkan kembali ke login.php dengan parameter status=error
    header("location: login.php?status=error");
    exit();
}
?>