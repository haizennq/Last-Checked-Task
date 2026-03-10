<?php
include "config.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM jadwal WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

$obat = mysqli_query($conn,"SELECT * FROM obat");

if(isset($_POST['update'])){
    mysqli_query($conn,"
    UPDATE jadwal SET
    obat_id='$_POST[obat]',
    hari='$_POST[hari]',
    jam='$_POST[jam]'
    WHERE id='$id'
    ");
    header("Location: admin.php");
}
?>

<h2>Edit Jadwal</h2>

<form method="POST">

Pilih Obat:
<select name="obat">
<?php while($o=mysqli_fetch_assoc($obat)){ ?>
<option value="<?= $o['id']?>"
<?= $o['id']==$row['obat_id'] ? 'selected' : '' ?>>
<?= $o['nama_obat']?>
</option>
<?php } ?>
</select>

Hari:
<select name="hari">
<?php
$hari_list=['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
foreach($hari_list as $h){
?>
<option <?= $h==$row['hari'] ? 'selected':'' ?>>
<?= $h ?>
</option>
<?php } ?>
</select>

Jam:
<input type="time" name="jam" value="<?= $row['jam']?>" required>

<br><br>
<button name="update">Update</button>

</form>