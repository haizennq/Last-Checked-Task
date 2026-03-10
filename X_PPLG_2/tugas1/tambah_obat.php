<?php
include "config.php";

if(isset($_POST['simpan'])){
    mysqli_query($conn,"
    INSERT INTO obat (nama_obat,dosis)
    VALUES ('$_POST[nama]','$_POST[dosis]')
    ");
    header("Location: admin.php");
}
?>

<h2>Tambah Obat</h2>
<form method="POST">
    Nama Obat:
    <input type="text" name="nama_obat" required>

    Dosis:
    <input type="text" name="dosis" required>

    <button type="submit" name="tambah_obat">
        Tambah
    </button>
</form>