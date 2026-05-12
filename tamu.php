<?php 
require_once "koneksi.php";

$sql = "SELECT * FROM tamu ";
$result = mysqli_query($conn, $sql);

  if (!$result) {
        die("Error: " . mysqli_error($conn));
    }



?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4903 607062500041 Sofian Triadi</title>
</head>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f8f9fa;
        padding: 40px;
        color: #333;
    }
    h2 {
        color: #2c3e50;
        border-bottom: 2px solid #3498db;
        padding-bottom: 10px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin: 20px 0;
        border-radius: 8px;
        overflow: hidden;
    }
    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }
    th {
        background-color: #3498db;
        color: white;
        text-transform: uppercase;
        font-size: 13px;
    }
    tr:hover {
        background-color: #f1f1f1;
    }
    .btn {
        text-decoration: none;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: bold;
    }
    .btn-edit { background-color: #f1c40f; color: #000; }
    .btn-hapus { background-color: #e74c3c; color: #fff; }
    .btn-tambah { 
        background-color: #2ecc71; 
        color: white; 
        padding: 10px 20px; 
        display: inline-block;
        margin-bottom: 15px;
    }
</style>
<body>
    <h2>mahasiswa</h2>
    <a href="create_tamu.php">Tambah Tamu</a>
    <script>
        function konfirmasiHapus() {
            return confirm("Hapus data ini?");
        }
    </script>
    <table border="2"> 
        <tr>
        <th>ID</th>
        <th>Nama </th>
        <th>NoKtp</th>
        <th>NoHp</th>
        <th>Alamat</th>
        <th>Aksi</th>
        </tr>
    <?php
    $nomor = 0; 
    while ($row = mysqli_fetch_assoc($result)){
    $nomor ++;
    
    ?>
        <tr>
            <td><?= $nomor; ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['no_ktp'] ?></td>
            <td><?= $row['no_hp'] ?></td>
            <td><?= $row['alamat'] ?></td>
           
            <td>
                <a href="edit_tamu.php?id=<?= $row['id']; ?>">Edit</a>
                 <a href="delete_tamu.php?id=<?= $row['id']; ?>" onclick="return konfirmasiHapus()">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <a href="index.php">Home</a>

</body>
</html>