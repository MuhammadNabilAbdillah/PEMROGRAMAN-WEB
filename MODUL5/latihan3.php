<!DOCTYPE HTML>
<html>
<body>
    <h1>Menghitung Luas Persegi Panjang</h1>
    <?php
        // Membuat dua variabel untuk menyimpan panjang dan lebar
        $panjang = 12;
        $lebar = 7;

        // Menghitung luas persegi panjang
        $luas = $panjang * $lebar;

        // Menampilkan data variabel dan hasil perhitungan ke browser
        echo "Panjang persegi panjang: " . $panjang . " cm<br>";
        echo "Lebar persegi panjang: " . $lebar . " cm<br>";
        echo "<b>Luas persegi panjang tersebut adalah: " . $luas . " cm²</b>";
    ?>
</body>
</html>