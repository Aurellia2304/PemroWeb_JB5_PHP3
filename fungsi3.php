<?php
function hitungUmur($thn_lahir, $thn_sekarang){
    $umur = $thn_sekarang - $thn_lahir;
    return $umur;
}

echo "Umur Aurellia adalah " . hitungUmur(2006, 2025) . " tahun";
?>