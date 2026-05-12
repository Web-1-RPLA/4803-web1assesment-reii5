<?php 
require_once "koneksi.php";


if (!isset($_POST['nama']) || $_POST['nama'] == "") {
    echo "<p>nama tidak boleh kosong.</p>";
    exit();
}


// if (!isset($_POST['no_ktp']) || $_POST['no_ktp'] == "") {
//     echo "<p>nama 1tidak boleh kosong.</p>";
//     exit();
// }

// if (!isset($_POST['no_hp']) || $_POST['no_hp'] == "") {
//     echo "<p>nama2 tidak boleh kosong.</p>";
//     exit();
// }

// if (!isset($_POST['alamat']) || $_POST['alamat'] == "") {
//     echo "<p>nama3 tidak boleh kosong.</p>";
//     exit();}

$sql = "INSERT INTO kamar (nomor_kamar, tipe_kamar, harga_per_malam, status) VALUES  ('$_POST[nama]', '$_POST[tipe]', '$_POST[harga]', '$_POST[status]')";
if (!mysqli_query($conn, $sql)) {
    echo "gagal";
    exit();
}

header("Location: kamar.php");
?>