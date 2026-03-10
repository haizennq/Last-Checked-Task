<?php include 'kalkulasi.php'; ?>
<html>
    <head>
        <title>Konversi Suhu</title>
        <style>
            body { font-family: sans-serif; padding: 20px; }
            span { color: blue; }
            .btn-clear { display: inline-block; margin-top: 10px; padding: 5px 10px; background: #f0f0f0; border: 1px solid #ccc; text-decoration: none; color: black; }
        </style>
    </head>
    <body>
        <h1>Celcius = <?= cek_data("celcius");?><span>°C</span></h1>
        <h1>Farenheit = <?= cek_data("farenheit");?><span>°F</span></h1>
        <h1>Reamur = <?= cek_data("reamur");?><span>°R</span></h1>
        <h1>Kelvin = <?= cek_data("kelvin");?><span>K</span></h1>
        
        
        <form action="" method="GET">
            <label>Celcius</label>
            <input type="number" step="any" name="celcius">
            <input type="submit" name="dor" value="Hitung_C">
            <br><br>
            <label>Farenheit</label>
            <input type="number" step="any" name="farenheit">
            <input type="submit" name="dor" value="Hitung_F">
            <br><br>
            <label>Reamur</label>
            <input type="number" step="any" name="reamur">
            <input type="submit" name="dor" value="Hitung_R">
            <br><br>
            <label>Kelvin</label>
            <input type="number" step="any" name="kelvin">
            <input type="submit" name="dor" value="Hitung_K">
        </form>

        <a href="index.php" class="btn-clear">Bersihkan</a>
    </body>
</html>