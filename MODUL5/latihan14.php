<!DOCTYPE html>
<html>
<body>
    <form method="get" action="latihan14.php">
        Nama: <input type="text" name="name">
        <input type="submit" value="Kirim">
    </form>
    <br>
<?php
// Mengubah pemeriksaan data menggunakan $_GET
if (isset($_GET['name'])) {
    $nama = htmlspecialchars($_GET['name']);
    echo "Halo, " . $nama . "!";
}
?>
</body>
</html>