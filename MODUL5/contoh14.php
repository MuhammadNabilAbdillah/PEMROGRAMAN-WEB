<!DOCTYPE html>
<html>
<body>
    <form method="post" action="contoh14.php">
        Nama: <input type="text" name="name">
        <input type="submit">
    </form>
    <br>
<?php
if (isset($_POST['name'])) {
    $nama = htmlspecialchars($_POST['name']);
    echo "Halo, " . $nama . "!";
}
?>
</body>
</html>