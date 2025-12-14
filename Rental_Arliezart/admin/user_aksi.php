<?php 
include '../koneksi.php'; 

$nama = $_POST['user_nama'];
$username = $_POST['username'];
$password = md5($_POST['password']);
$alamat = $_POST['user_alamat'];
$status = $_POST['user_status'];

mysqli_query($koneksi, "insert into user values('', '$username', '$password', '$nama', '$alamat', '$status')");

header("location:user.php"); 
?>