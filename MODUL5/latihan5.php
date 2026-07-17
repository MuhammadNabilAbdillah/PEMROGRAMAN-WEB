<!DOCTYPE HTML>
<html>
<body>
    <h1>Manipulasi String dengan strtoupper()</h1>
    <?php
        // Membuat variabel string dengan kombinasi huruf kecil dan besar
        $kampus = "Sekolah Tinggi Teknologi Bontang";

        // Menampilkan teks asli sebelum dimanipulasi
        echo "Teks asli: " . $kampus . "<br>";

        // Menggunakan fungsi strtoupper() untuk mengubah menjadi huruf kapital semua
        $teks_kapital = strtoupper($kampus);

        // Menampilkan hasil manipulasi ke browser
        echo "Teks setelah strtoupper(): <b>" . $teks_kapital . "</b>";
    ?>
</body>
</html>