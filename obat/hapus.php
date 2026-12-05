<?php
require '../config/koneksi.php';
$id = $_GET['id'];
// Check if the category is used in the obat table
$stmt= mysqli_prepare($connection, "DELETE FROM obat WHERE id_obat = ?");
MYSQLI_STMT_BIND_PARAM($stmt, "i", $id);
MYSqli_stmt_execute($stmt);

header("Location: index.php");
exit;
?>