<?php
require '../config/koneksi.php';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_kategori'];
    $ket = $_POST['keterangan'];

    $stmt = mysqli_prepare($connection, "INSERT INTO kategori_obat (nama_kategori, keterangan) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $nama, $ket);
    mysqli_stmt_execute($stmt);
    exit;
}
?>
<Doctype html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tambah Kategori Obat</title>
        <link rel="stylesheet" href="../assets/style.css">
    </head>
    <body>
        <div class="container">
            <div class="header-section">
                <h2>Tambah Kategori Obat</h2>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </div>
            <form method="POST">
                <div class="form-group">
                    <label>Nama Kategori:</label>
                    <input type="text" name="nama_kategori" class="from-control" required Placeholder="contoh: obat bebas terbatas">
                </div>
                <div class="form-group">
                    <label >Keterangan:</label>
                    <textarea name="keterangan" class="form-control" rows="3" placeholder="deskripsi singkat kategori"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Simpan kategori</button>
            </form>
        </div>
    </body>
</html>