<?php
// Mendefinisikan array berisi nama-nama hari
$daftar_hari = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"];

echo "<h3>Daftar Hari dalam Seminggu:</h3>";

// Struktur perulangan foreach untuk menampilkan semua elemen array
foreach ($daftar_hari as $hari) {
    echo "Hari: " . $hari . "<br>";
}
?>