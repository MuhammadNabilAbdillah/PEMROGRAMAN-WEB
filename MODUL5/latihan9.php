<?php
// Menentukan variabel angka yang akan diperiksa
$angka = 15; 

echo "Angka yang dimasukkan: " . $angka . "<br>";

// Struktur logika if...elseif...else
if ($angka > 0) {
    echo "Hasil: Angka tersebut adalah POSITIF.";
} elseif ($angka < 0) {
    echo "Hasil: Angka tersebut adalah NEGATIF.";
} else {
    echo "Hasil: Angka tersebut adalah NOL.";
}
?>