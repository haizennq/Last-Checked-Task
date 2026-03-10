<?php
include "config.php";

$id = $_GET['id'];

mysqli_query($conn,"
UPDATE jadwal SET status='sudah' WHERE id='$id'
");

header("Location: nenek.php");
?>