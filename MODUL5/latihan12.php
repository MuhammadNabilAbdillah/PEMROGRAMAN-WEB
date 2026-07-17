<?php
// Membuat fungsi sapa dengan dua parameter
function sapa($nama, $waktu) {
    echo "Selamat " . $waktu . ", " . $nama . "!<br>";
}

// Memanggil fungsi sapa dengan argumen yang berbeda
sapa("Budi", "Pagi");
sapa("Siti", "Siang");
sapa("Andi", "Malam");
?>