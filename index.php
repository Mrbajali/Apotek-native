<?php
require 'config/koneksi.php';

$jml_kategori =  mysqli_fetch_assoc(mysqli_query($connection, "SELECT count(*) as total FROM kategori_obat"))['total'];
$jml_obat = mysqli_fetch_assoc(mysqli_query($connection, "SELECT count(*) as total FROM obat"))['total'];
?>
<Doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - sistem apotek</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar">
        <h1>Apotek Sehat</h1>
            <ul>
                <li><a href="index.php" class="active">Dashboard</a></li>
                <li><a href="kategori/index.php">Kategori Obat</a></li>
                <li><a href="obat/index.php">Produk</a></li>
            </ul>
        </div>
    </nav>
    
<div class="container">
        <div class="header-section">
            <h2>Dashboard Apotek</h2>
        </div>    
            <p>selamat datang dipraktikum CRUD php native dengan relasi tabel <strong>kategori obat </strong>dan<strong> obat</strong></p>
    <div class="card-grid">
        <div class="card">
            <h3>total Kategori Obat</h3>
            <p><?= $jml_kategori; ?> item</p>
        </div>
        <div class="card">
            <h3>total jenis obat</h3>
            <p><?= $jml_obat; ?> item</p>
        </div>        
    </div>
</div>
</body>
</html>    
