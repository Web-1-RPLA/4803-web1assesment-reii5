<?php 
require_once "koneksi.php";

$id = $_GET["id"];
$data = mysqli_query($conn,"SELECT * FROM tamu WHERE id=$id");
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
</style>
<body>
    <h2>Edit tamu</h2>
    <form action="proses_edit_tamu.php "method= "POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    input nama: <br/>
    <input type="text" name="nama" value="<?= $row['nama'] ?>"> <br/>
    input no ktp: <br/>
    <input type="text" name="no_ktp" value="<?= $row['no_ktp'] ?>"><br/>
    input no hp: <br/>
    <input type="text" name="no_hp" value="<?= $row['no_hp'] ?>"> <br/>
    input alamat: <br/>
    <input type="text" name="alamat" value="<?= $row['alamat'] ?>"><br/>
        <input type="submit" value="simpan">
    </form>
</body>
</html>