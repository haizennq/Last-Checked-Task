<?php
include "config.php";
?>

<link rel="stylesheet" href="admin.css">
<h1>👨‍⚕️ Panel Admin - Jadwal Obat Nenek</h1>

<hr>
<h2>Tambah Obat</h2>

<form method="POST">
    Nama Obat:
    <input type="text" name="nama_obat" required>

    Dosis:
    <input type="text" name="dosis" required>

    <button type="submit" name="tambah_obat">Tambah</button>
</form>

<?php
if(isset($_POST['tambah_obat'])){
    mysqli_query($conn,"
    INSERT INTO obat (nama_obat,dosis)
    VALUES ('$_POST[nama_obat]','$_POST[dosis]')
    ");
    echo "<script>
            alert('Obat berhasil ditambahkan!');
            window.location='admin.php';
        </script>";
}
?>

<hr>

<h2>Daftar Obat</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Nama Obat</th>
    <th>Dosis</th>
    <th>Aksi</th>
</tr>

<?php
$obat = mysqli_query($conn,"SELECT * FROM obat");
while($o=mysqli_fetch_assoc($obat)){
?>

<tr>
    <td><?= $o['nama_obat']?></td>
    <td><?= $o['dosis']?></td>
    <td>
        <a href="hapus_obat.php?id=<?= $o['id']?>"onclick="return confirm('Yakin ingin menghapus obat ini?')">Hapus</a>
    </td>
</tr>

<?php } ?>
</table>

<hr>


<h2>Tambah Jadwal</h2>

<form method="POST">

Pilih Obat:
<select name="obat_id">
<?php
$obat = mysqli_query($conn,"SELECT * FROM obat");
while($o=mysqli_fetch_assoc($obat)){
?>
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

<button type="submit" name="tambah_jadwal">Tambah</button>

</form>

<?php
if(isset($_POST['tambah_jadwal'])){
    mysqli_query($conn,"
    INSERT INTO jadwal (obat_id,hari,jam,status)
    VALUES ('$_POST[obat_id]','$_POST[hari]','$_POST[jam]','belum')
    ");
    echo "<script>
            alert('Jadwal berhasil ditambahkan!');
            window.location='admin.php';
        </script>";
}
?>

<hr>

<h2>Daftar Jadwal</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Obat</th>
    <th>Hari</th>
    <th>Jam</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn,"
SELECT jadwal.*, obat.nama_obat
FROM jadwal
JOIN obat ON jadwal.obat_id = obat.id
");

while($row=mysqli_fetch_assoc($data)){
?>

<tr>
    <td><?= $row['nama_obat']?></td>
    <td><?= $row['hari']?></td>
    <td><?= $row['jam']?></td>
    <td><?= $row['status']?></td>
    <td>
        <a href="edit_jadwal.php?id=<?= $row['id']?>">Edit</a> |
        <a href="hapus_jadwal.php?id=<?= $row['id']?>">Hapus</a>
    </td>
</tr>

<?php } ?>
</table>