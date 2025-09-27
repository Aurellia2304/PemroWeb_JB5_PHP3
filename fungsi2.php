<?php
function perkenalan($nama, $salam="Assalamualaikum"){
    echo $salam . ", ";
    echo "Perkenalkan, nama saya " . $nama . "<br/>";
    echo "Senang berkenalan dengan Anda<br/>";
}

perkenalan("Elia","Hallo");

echo "<hr>";

$saya = "Aurellia";
$ucapanSalam = "Selamat pagi";

perkenalan($saya);
?>