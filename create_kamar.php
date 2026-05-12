<?php 
require_once "koneksi.php";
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
    <h2>Tambah kamar</h2>
    <form action="proses_create_kamar.php "method= "POST">
     input nama: <br/>
    <input type="text" name="nama" id=""> <br/>
    input tipe: <br/>
            <select name="tipe">
            <option value="">-- Pilih tipe --</option>
            <option value="">Single</option>
            <option value="">Double</option>
            <option value="">Suite</option>
            
        </select><br>
    input harga/malam: <br/>
    <input type="text" name="harga" id=""> <br/>
    input status: <br/>
    <select name="status" id="">
        <option value="">Tersedia</option>
        <option value="">Terisi</option>
    </select><br>
        <input type="submit" value="simpan">
    </form>
</body>
</html>