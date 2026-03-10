<?php
$conn = mysqli_connect("localhost","root","root","jadwal_nenek");

if(!$conn){
    die("Koneksi gagal: ".mysqli_connect_error());
}
?>