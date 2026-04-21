<?php 
include_once("koneksi.php");
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM masakan WHERE id_menu=$id");
header("Location: memas.php");
?>
