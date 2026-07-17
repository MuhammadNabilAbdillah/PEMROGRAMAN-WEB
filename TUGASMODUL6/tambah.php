<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // Menggunakan Prepared Statement untuk keamanan SQL Injection
    $stmt = $conn->prepare("INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)");
    $stmt->bind_param("sii", $nama, $harga, $stok);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        form { width: 300px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; margin: 8px 0; box-sizing: border-box; }
        input[type="submit"] { background-color: #28a745; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; }
        .back-link { display: inline-block; margin-top: 15px; }
    </style>
</head>
<body>

    <h2>Form Tambah Produk Baru</h2>
    
    <form action="" method="post">
        <label>Nama Produk:</label>
        <input type="text" name="nama_produk" required>

        <label>Harga:</label>
        <input type="number" name="harga" min="0" required>

        <label>Stok:</label>
        <input type="number" name="stok" min="0" required>

        <input type="submit" value="Simpan Produk">
    </form>

    <a href="index.php" class="back-link">Kembali ke Halaman Utama</a>

</body>
</html>
<?php $conn->close(); ?>