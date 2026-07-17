<!DOCTYPE html>
<html>
<head>
    <title>Latihan Kondisi Bertingkat PHP</title>
</head>
<body>
    <h1>Cek Kategori Nilai</h1>
<?php
// Silakan ubah nilai ini untuk menguji variasi output kategori
$nilai = 85; 
echo "<p>Nilai Anda: <strong>$nilai</strong></p>";

// Struktur evaluasi logika bertingkat menggunakan if, elseif, dan else
if ($nilai > 90) {
    echo "<p style='color: green; font-weight: bold;'>Kategori: Sangat Baik</p>";
} elseif ($nilai > 80) {
    echo "<p style='color: blue; font-weight: bold;'>Kategori: Baik</p>";
} elseif ($nilai > 70) {
    echo "<p style='color: orange; font-weight: bold;'>Kategori: Cukup</p>";
} else {
    echo "<p style='color: red; font-weight: bold;'>Kategori: Kurang / Perlu Belajar Lagi</p>";
}
?>
</body>
</html>