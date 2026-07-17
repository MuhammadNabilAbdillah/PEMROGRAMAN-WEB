<?php
// Menentukan variabel ukuran baju yang akan diperiksa
$ukuran_baju = "L";

echo "Ukuran baju yang dipilih: " . $ukuran_baju . "<br>";

// Struktur percabangan switch statement
switch ($ukuran_baju) {
    case "S":
        echo "Pesan: Anda memilih ukuran Small (Kecil).";
        break;
    case "M":
        echo "Pesan: Anda memilih ukuran Medium (Sedang).";
        break;
    case "L":
        echo "Pesan: Anda memilih ukuran Large (Besar).";
        break;
    case "XL":
        echo "Pesan: Anda memilih ukuran Extra Large (Sangat Besar).";
        break;
    default:
        echo "Pesan: Ukuran tidak valid atau tidak tersedia.";
}
?>