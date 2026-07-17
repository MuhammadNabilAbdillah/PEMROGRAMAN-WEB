<?php
include 'koneksi.php';

// Ambil data produk berdasarkan ID untuk ditampilkan di form
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM produk WHERE id_produk = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if (!$row) {
        echo "Data tidak ditemukan!";
        exit();
    }
}

// Proses pembaruan data saat form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id_produk'];
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $stmt = $conn->prepare("UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?");
    $stmt->bind_param("siii", $nama, $harga, $stok, $id);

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
    <title>Edit Produk</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        form { width: 300px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; margin: 8px 0; box-sizing: border-box; }
        input[type="submit"] { background-color: #007bff; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; }
        .back-link { display: inline-block; margin-top: 15px; }
    </style>
</head>
<body>

    <h2>Form Edit Data Produk</h2>
    
    <form action="" method="post">
        <input type="hidden" name="id_produk" value="<?php echo $row['id_produk']; ?>">

        <label>Nama Produk:</label>
        <input type="text" name="nama_produk" value="<?php echo htmlspecialchars($row['nama_produk']); ?>" required>

        <label>Harga:</label>
        <input type="number" name="harga" value="<?php echo $row['harga']; ?>" min="0" required>

        <label>Stok:</label>
        <input type="number" name="stok" value="<?php echo $row['stok']; ?>" min="0" required>

        <input type="submit" value="Update Produk">
    </form>

    <a href="index.php" class="back-link">Batal</a>

</body>
</html>
<?php $conn->close(); ?>