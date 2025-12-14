<?php 
include '../koneksi.php'; 

$id = $_POST['user_id'];
$nama = $_POST['user_nama'];
$username = $_POST['username'];
$alamat = $_POST['user_alamat'];
$status = $_POST['user_status'];

mysqli_query($koneksi, "update user set user_nama='$nama', username='$username', user_alamat='$alamat', user_status='$status' where user_id='$id'");

echo "<script>alert('Data Telah Diubah!'); window.location.href='user.php'</script>"; 
?>