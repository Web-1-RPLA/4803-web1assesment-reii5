<?php 
require_once "koneksi.php";

if (!isset($_POST['id']) || $_POST['id'] == "") {
    echo "<p>id tidak ditemukan.</p>";
    exit();
}
$id = $_POST['id'];
$nama = $_POST['nama'];
$noKtp = $_POST['no_ktp'];
$noHP = $_POST['no_hp'];
$alamat = $_POST['alamat'];

$sql = "UPDATE tamu SET nama='$nama', no_ktp='$noKtp',  no_hp='$noHP',  alamat='$alamat'WHERE id=$id";
 
if (mysqli_query($conn, $sql)) {
    echo "<p>Data berhasil diupdate.</p>";
    echo "<a href='index.php'>Kembali ke halaman utama</a>";
} else {
    echo "<p>Error: " . mysqli_error($conn) . "</p>";
}

?>