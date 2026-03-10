<?php
include "config.php";
$id = $_GET['id'];
mysqli_query($conn,"DELETE FROM jadwal WHERE id='$id'");
header("Location: admin.php");
?>