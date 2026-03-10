<?php

$zodiak = NULL;

function cek_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == NULL){
            return 0;
        }else{
            return $_GET[$data];
        }
    }else{
        return 0;
    }
}

$cek_bulan = cek_data("bulan");
$cek_tanggal = cek_data("tgl");

if($cek_bulan == 1){
    if($cek_tanggal >= 20 && $cek_tanggal <= 31){
        $zodiak = "Aquarius";
    }elseif($cek_tanggal >= 1 && $cek_tanggal <= 19){
        $zodiak = "Capricorn";
    }
}elseif($cek_bulan == 2){
    if($cek_tanggal >= 1 && $cek_tanggal <= 18){
        $zodiak = "Aquarius";
    }elseif($cek_tanggal >= 19 && $cek_tanggal <= 29){
        $zodiak = "Pisces";
    }
}elseif($cek_bulan == 3){
    if($cek_tanggal >= 1 && $cek_tanggal <= 20){
        $zodiak = "Pisces";
    }elseif($cek_tanggal >= 21 && $cek_tanggal <= 31){
        $zodiak = "Aries";
    }
}elseif($cek_bulan == 4){
    if($cek_tanggal >= 1 && $cek_tanggal <= 19){
        $zodiak = "Aries";
    }elseif($cek_tanggal >= 20 && $cek_tanggal <= 30){
        $zodiak = "Taurus";
    }
}elseif($cek_bulan == 5){
    if($cek_tanggal >= 1 && $cek_tanggal <= 20){
        $zodiak = "Taurus";
    }elseif($cek_tanggal >= 21 && $cek_tanggal <= 31){
        $zodiak = "Gemini";
    }
}elseif($cek_bulan == 6){
    if($cek_tanggal >= 1 && $cek_tanggal <= 20){
        $zodiak = "Gemini";
    }elseif($cek_tanggal >= 21 && $cek_tanggal <= 30){
        $zodiak = "Cancer";
    }
}elseif($cek_bulan == 7){
    if($cek_tanggal >= 1 && $cek_tanggal <= 22){
        $zodiak = "Cancer";
    }elseif($cek_tanggal >= 23 && $cek_tanggal <= 31){
        $zodiak = "Leo";
    }
}elseif($cek_bulan == 8){
    if($cek_tanggal >= 1 && $cek_tanggal <= 22){
        $zodiak = "Leo";
    }elseif($cek_tanggal >= 23 && $cek_tanggal <= 31){
        $zodiak = "Virgo";
    }
}elseif($cek_bulan == 9){
    if($cek_tanggal >= 1 && $cek_tanggal <= 22){
        $zodiak = "Virgo";
    }elseif($cek_tanggal >= 23 && $cek_tanggal <= 30){
        $zodiak = "Libra";
    }
}elseif($cek_bulan == 10){
    if($cek_tanggal >= 1 && $cek_tanggal <= 22){
        $zodiak = "Libra";
    }elseif($cek_tanggal >= 23 && $cek_tanggal <= 31){
        $zodiak = "Scorpio";
    }
}elseif($cek_bulan == 11){
    if($cek_tanggal >= 1 && $cek_tanggal <= 21){
        $zodiak = "Scorpio";
    }elseif($cek_tanggal >= 22 && $cek_tanggal <= 30){
        $zodiak = "Sagitarius";
    }
}elseif($cek_bulan == 12){
    if($cek_tanggal >= 1 && $cewwwwk_tanggal <= 21){
        $zodiak = "Sagitarius";
    }elseif($cek_tanggal >= 22 && $cek_tanggal <= 31){
        $zodiak = "Capricorn";
    }
}


?>