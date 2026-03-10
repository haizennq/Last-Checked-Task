<?php
include "config.php";

$hari_ini = date('l');

$hari_translate = [
'Monday'=>'Senin',
'Tuesday'=>'Selasa',
'Wednesday'=>'Rabu',
'Thursday'=>'Kamis',
'Friday'=>'Jumat',
'Saturday'=>'Sabtu',
'Sunday'=>'Minggu'
];

$hari = $hari_translate[$hari_ini];

$data = mysqli_query($conn,"
SELECT jadwal.*, obat.nama_obat, obat.dosis
FROM jadwal
JOIN obat ON jadwal.obat_id = obat.id
WHERE hari='$hari' AND status='belum'
ORDER BY jam ASC
");
?>
<link rel="stylesheet" href="nenek.css">

<h2>💊 Jadwal Obat Hari <?= $hari ?></h2>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<div style="border:1px solid #ccc;padding:15px;margin:10px;border-radius:10px;">
    <h3><?= $row['nama_obat']?></h3>
    <p>Dosis: <?= $row['dosis']?></p>
    <p>Jam: <?= $row['jam']?></p>

    <a href="minum.php?id=<?= $row['id']?>">
        <button style="background:green;color:white;padding:10px;border:none;border-radius:5px;">
            ✅ Sudah Minum
        </button>
    </a>
</div>

<?php } ?>

<?php
if(mysqli_num_rows($data)==0){
    echo "<h3>🎉 Semua obat hari ini sudah diminum!</h3>";
}
?>