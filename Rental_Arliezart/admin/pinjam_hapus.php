<?php 
include '../koneksi.php'; 

$id = $_GET['id'];

$pinjam_hapus = mysqli_query($koneksi, "delete from pinjam where pinjam_id='$id'");

if ($pinjam_hapus) { 
    echo "<script>alert('Data berhasil dihapus'); window.location.href='pinjam.php'</script>"; 
} else { 
    echo "<script>alert('Error: Data gagal dihapus!'); window.location.href='pinjam.php'</script>"; 
} 
?>
