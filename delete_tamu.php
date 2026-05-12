<?php
require_once "koneksi.php";

$id = $_GET["id"];


$sql = "DELETE FROM tamu WHERE id= '$id'";

if (mysqli_query($conn, $sql)) {
    header("refresh:3;url=tamu.php");
    echo "<p>Data berhasil di hapus.</p>";
} else {
    echo "Ups, data gagal di hapus";
}
?>