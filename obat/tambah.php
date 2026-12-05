<?php
require '../config/koneksi.php';
$kategori = mysqli_query($connection, "SELECT * FROM kategori_obat");
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = $_POST['kode_obat'];
    $nama = $_POST['nama_obat'];
    $id_kategori = $_POST['id_kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    
    $stmt = mysqli_prepare($connection, "INSERT INTO obat (kode_obat, nama_obat, id_kategori, harga, stok) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssiii", $kode, $nama, $id_kategori, $harga, $stok);
    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit;
}
?>
<!Doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Obat</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="header-section">
            <h2>Tambah Obat</h2>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>
        <form method="POST">
            <div class="form-group">
                <label>Kode Obat:</label>
                <input type="text" name="kode_obat" class="from-control" required placeholder="contoh: OB001">
            </div>
            <div class="form-group">
                <label>Nama Obat</label>
                <input type="text" name="nama_obat" class="from-control" required placeholder="contoh: ibuprofhen">
            </div>
            <div class="form-group">
                <label>Kategori Obat:</label>
                <select name="id_kategori" class="from-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php while ($kat = mysqli_fetch_assoc($kategori)) : ?>
                        <option value="<?= $kat['id_kategori']; ?>"><?= htmlspecialchars($kat['nama_kategori']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Harga(Rp)</label>
                <input type="number" name="harga" class="from-control" required min="0" >
            </div>
            <div class="form-group">
                <label>Stok Awal</label>
                <input type="number" name="stok" class="from-control" required min="0">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Obat</button>
        </form>
    </div>
</body>
</html>