<?php

function perkenalan($nama, $salam="Assalamualaikum"){
    echo $salam.", ";
    echo "Perkenalkan, nama saya ".$nama."<br/>";
    echo "Senang berkenalan dengan Anda<br/>";
}

perkenalan("Shinta","Halo");

echo "<hr>";

$saya = "Della";
$ucapanSalam = "Selamat pagi";

perkenalan($saya);
?> 
