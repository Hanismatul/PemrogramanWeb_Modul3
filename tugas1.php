<?php

$SaldoAwal = 2000000;
$bunga = 0.03;
$bulan = 11;

$SaldoAkhir = $SaldoAwal +($SaldoAwal * $bunga * $bulan);

echo "Saldo akhir setelah ".$bulan."bulan adalah : Ap".
$SaldoAkhir;

?>