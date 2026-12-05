<?php
require '../config/koneksi.php';
$id = $_GET['id'];
// Check if the category is used in the obat table
try{
    $stmt = mysqli_prepare($connection, "DELETE FROM  kategori_obat WHERE id_kategori = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: index.php");
    
} catch (mysqli_sql_exception $e) {
    // Redirect to index.php with an error message
    header("Location: index.php?error=relasi");
}
 exit;
 ?>
