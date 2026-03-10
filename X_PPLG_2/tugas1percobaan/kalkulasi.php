<?php
$hasil = [
    "celcius" => 0,
    "farenheit" => 0,
    "kelvin" => 0,
    "reamur" => 0
];

if (isset($_GET['dor'])) {
    $tombol = $_GET['dor'];

    if ($tombol == "Hitung_C" && !empty($_GET['celcius'])) {
        $c = $_GET['celcius'];
        global $hasil;
        $hasil['celcius']   = $c;
        $hasil['farenheit'] = ($c * 9/5) + 32;
        $hasil['reamur']    = $c * 4/5;
        $hasil['kelvin']    = $c + 273.15;

    } elseif ($tombol == "Hitung_F" && !empty($_GET['farenheit'])) {
        $f = $_GET['farenheit'];
        global $hasil;
        $hasil['farenheit'] = $f;
        $hasil['celcius']   = ($f - 32) * 5/9;
        $hasil['reamur']    = ($f - 32) * 4/9;
        $hasil['kelvin']    = ($f - 32) * 5/9 + 273.15;

    } elseif ($tombol == "Hitung_R" && !empty($_GET['reamur'])) {
        $r = $_GET['reamur'];
        global $hasil;
        $hasil['reamur']    = $r;
        $hasil['celcius']   = $r * 5/4;
        $hasil['farenheit'] = ($r * 9/4) + 32;
        $hasil['kelvin']    = ($r * 5/4) + 273.15;

    } elseif ($tombol == "Hitung_K" && !empty($_GET['kelvin'])) {
        $k = $_GET['kelvin'];
        global $hasil;
        $hasil['kelvin']    = $k;
        $hasil['celcius']   = $k - 273.15;
        $hasil['farenheit'] = ($k - 273.15) * 9/5 + 32;
        $hasil['reamur']    = ($k - 273.15) * 4/5;
    }
}

function cek_data($skala) {
    global $hasil;
    if (isset($hasil[$skala]) && $hasil[$skala] !== null) {
        return $hasil[$skala];
    }
    return 0;
}
?>