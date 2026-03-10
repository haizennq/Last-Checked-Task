<?php
include "config.php";

$obat = mysqli_query($conn,"SELECT * FROM obat");

if(isset($_POST['simpan'])){
    mysqli_query($conn,"
    INSERT INTO jadwal (obat_id,hari,jam)
    VALUES ('$_POST[obat]','$_POST[hari]','$_POST[jam]')
    ");
    header("Location: admin.php");
}
?>

<h2>Tambah Jadwal</h2>

<form method="POST">

Pilih Obat:
<select name="obat">
<?php while($o=mysqli_fetch_assoc($obat)){ ?>
<option value="<?= $o['id']?>"><?= $o['nama_obat']?></option>
<?php } ?>
</select>

Hari:
<select name="hari">
<option>Senin</option>
<option>Selasa</option>
<option>Rabu</option>
<option>Kamis</option>
<option>Jumat</option>
<option>Sabtu</option>
<option>Minggu</option>
</select>

Jam:
<input type="time" name="jam" required>

<br><br>
<button name="simpan">Simpan</button>

</form>