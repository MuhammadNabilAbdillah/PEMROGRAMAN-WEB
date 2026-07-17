<?php
// Mendefinisikan indexed array berisi daftar nama teman sekelas
$teman_sekelas = ["Nabil", "Ikbal", "Danis", "Adit", "Juan"];

echo "<h3>Daftar Nama Teman Sekelas:</h3>";

// Menggunakan foreach untuk menampilkan semua elemen array
foreach ($teman_sekelas as $index => $nama) {
    // Menampilkan nomor urut (indeks + 1) dan nama teman
    echo ($index + 1) . ". " . $nama . "<br>";
}
?>