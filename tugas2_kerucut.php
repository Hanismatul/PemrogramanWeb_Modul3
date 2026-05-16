<?php
$pki = 3.14;
$r = 7;
$s = 10;

//luas alas
$luasAlas = $pki*$r*$r;

//luas permukaan
$luasPermukaan = ($pki*$r*$r) + ($pki*$r*$r);

echo "Jari-jari : ".$r."<br>";
echo "Garis Pelukis : ".$s."<br><br>";

echo "Luas Alas Kerucut = ".$luasAlas."<br>";
echo "Luas Permukaan Kerucut = ".$luasPermukaan;
?>