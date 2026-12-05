<?php
require '../config/koneksi.php';

$id = $_GET['id'];
$stmt = mysqli_prepare($connection, "SELECT * FROM kategori_obat WHERE id_kategori = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_kategori'];
    $ket = $_POST['keterangan'];

    $update = mysqli_prepare($connection, "UPDATE kategori_obat SET nama_kategori = ?, keterangan = ? WHERE id_kategori = ?");
    mysqli_stmt_bind_param($update, "ssi", $nama, $ket, $id);
    mysqli_stmt_execute($update);
     header("Location: index.php");
     exit;
}
?>
<Doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori Obat</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="header-section">
            <h2>Edit Kategori Obat</h2>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>
        <form method="POST">
            <div class="form-group">
                <label>Nama Kategori:</label>
                <input type="text" name="nama_kategori" class="from-control" required value="<?= htmlspecialchars($data['nama_kategori']); ?>"required placeholder="contoh: obat bebas terbatas">
            </div>
            <div class="form-group">
                <label>Keterangan:</label>
                <textarea name="keterangan" class="form-control" rows="3"><?= htmlspecialchars($data['keterangan']); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">update kategori</button>
        </form>
    </div>
</body>
</html>