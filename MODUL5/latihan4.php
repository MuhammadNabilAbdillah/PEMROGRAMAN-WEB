<!DOCTYPE HTML>
<html>
<body>
    <h1>Mengecek Tipe Data dengan var_dump()</h1>
    <?php
        // Membuat variabel untuk setiap tipe data
        $nama_produk = "Laptop Gaming";     // Tipe Data: String
        $stok_barang = 15;                  // Tipe Data: Integer
        $berat_produk = 2.4;                // Tipe Data: Float / Double
        $siap_dikirim = true;               // Tipe Data: Boolean

        // Memeriksa tipe data dan nilai menggunakan var_dump()
        echo "<h3>Hasil Pemeriksaan Variabel:</h3>";
        
        echo "Variabel \$nama_produk: ";
        var_dump($nama_produk);
        echo "<br><br>";

        echo "Variabel \$stok_barang: ";
        var_dump($stok_barang);
        echo "<br><br>";

        echo "Variabel \$berat_produk: ";
        var_dump($berat_produk);
        echo "<br><br>";

        echo "Variabel \$siap_dikirim: ";
        var_dump($siap_dikirim);
        echo "<br><br>";
    ?>
</body>
</html>