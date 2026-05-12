<?php 
require_once "koneksi.php";

$id = $_GET["id"];
if (isset($id)) {
    echo $id;
}
$data = mysqli_query($conn,"SELECT * FROM kamar WHERE id=$id");
$row = mysqli_fetch_assoc($data);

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
        font-family: Arial, sans-serif;
        background-color: #f0f0f0;
        text-align: center; 
        padding-top: 50px;
    }

    h2 {
        color: #333;
    }

    form {
        display: inline-block;
        background: #fff;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 8px;
    }

    input[type="text"] {
        width: 250px;
        padding: 8px;
        margin: 10px 0;
        border-radius: 4px;
        border: 1px solid #ddd;
    }

    input[type="submit"] {
        background-color: #3498db;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
    }

    input[type="submit"]:hover {
        background-color: #2980b9;
    }
    select {
        width: 250px;
        padding: 8px;
        margin: 10px 0;
        border-radius: 4px;
        border: 1px solid #ddd;
    } 
</style>
<body>
    <h2>Edit tamu</h2>
    <form action="proses_edit_kamar.php "method= "POST">
        <input type="hidden" name="id" value="<?= $id ?>">
 input nama: <br/>
    <input type="text" name="nama" value="<?= $row['nomor_kamar'] ?>"> <br/>
    input tipe: <br/>
            <select name="tipe" value="<?= $row['tipe_kamar'] ?>">
            <option value="">-- Pilih tipe --</option>
            <option value="">Single</option>
            <option value="">Double</option>
            <option value="">Suite</option>
            
        </select><br>
    input harga/malam: <br/>
    <input type="text" name="harga" value="<?= $row['harga_per_malam'] ?>"> <br/>
    input status: <br/>
    <select name="status" value="<?= $row['status'] ?>">
        <option value="">Tersedia</option>
        <option value="">Terisi</option>
    </select><br>
        <input type="submit" value="simpan">
    </form>
</body>
</html>