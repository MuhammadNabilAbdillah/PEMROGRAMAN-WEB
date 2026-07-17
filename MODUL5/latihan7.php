<!DOCTYPE HTML>
<html>
<body>
    <h1>Implementasi PHP Constants</h1>
    <?php
        // Mendefinisikan konstanta untuk nama mata kuliah
        define("MATA_KULIAH", "Pemrograman Berbasis Web");

        // Menampilkan nilai konstanta ke halaman browser
        echo "Mata Kuliah Semester Ini: <b>" . MATA_KULIAH . "</b><br>";
        
        // Catatan pembuktian: Sifat konstanta tidak menggunakan tanda dolar ($) saat dipanggil
        echo "Konstanta MATA_KULIAH berhasil dipanggil tanpa menggunakan simbol dolar.";
    ?>
</body>
</html>