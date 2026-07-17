<?php
// Inisialisasi variabel untuk menampung pesan error dan data hasil input
$error_nama = $error_email = $error_pesan = "";
$nama = $email = $pesan_input = "";
$sukses = false;

// Memeriksa apakah form telah dikirimkan menggunakan metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valid = true;

    // 1. Validasi dan pembersihan Input Nama Lengkap
    if (empty($_POST["nama"])) {
        $error_nama = "Nama lengkap wajib diisi.";
        $valid = false;
    } else {
        $nama = htmlspecialchars(trim($_POST["nama"]));
    }

    // 2. Validasi dan pembersihan Input Alamat Email
    if (empty($_POST["email"])) {
        $error_email = "Alamat email wajib diisi.";
        $valid = false;
    } else {
        $email = htmlspecialchars(trim($_POST["email"]));
        // Tambahan validasi format email agar lebih profesional
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_email = "Format alamat email tidak valid.";
            $valid = false;
        }
    }

    // 3. Validasi dan pembersihan Input Pesan/Komentar
    if (empty($_POST["pesan"])) {
        $error_pesan = "Pesan atau komentar tidak boleh kosong.";
        $valid = false;
    } else {
        $pesan_input = htmlspecialchars(trim($_POST["pesan"]));
    }

    // Jika lolos semua validasi di sisi server
    if ($valid) {
        $sukses = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Sederhana</title>
    <style>
        /* Desain dan Styling dengan CSS Internal */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        header {
            text-align: center;
            border-bottom: 2px solid #eaeaea;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        header h1 {
            font-size: 24px;
            color: #2c3e50;
            margin: 0;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #34495e;
        }
        input[type="text"], input[type="email"], textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus, input[type="email"]:focus, textarea:focus {
            border-color: #3498db;
            outline: none;
        }
        textarea {
            resize: vertical;
            height: 120px;
        }
        .error-message {
            color: #e74c3c;
            font-size: 13px;
            margin-top: 5px;
            display: block;
        }
        button {
            background-color: #3498db;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            width: 100%;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #2980b9;
        }
        .result-box {
            margin-top: 30px;
            background-color: #e8f8f5;
            border-left: 5px solid #2ecc71;
            padding: 20px;
            border-radius: 4px;
        }
        .result-box h3 {
            color: #27ae60;
            margin-top: 0;
        }
        .result-item {
            margin-bottom: 10px;
            font-size: 15px;
        }
        .result-item strong {
            color: #2c3e50;
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>Buku Tamu Digital STITEK Bontang</h1>
    </header>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="<?php echo $nama; ?>" placeholder="Masukkan nama lengkap Anda">
            <span class="error-message"><?php echo $error_nama; ?></span>
        </div>

        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email" value="<?php echo $email; ?>" placeholder="contoh@email.com">
            <span class="error-message"><?php echo $error_email; ?></span>
        </div>

        <div class="form-group">
            <label for="pesan">Pesan / Komentar</label>
            <textarea id="pesan" name="pesan" placeholder="Tuliskan pesan atau komentar Anda di sini..."><?php echo $pesan_input; ?></textarea>
            <span class="error-message"><?php echo $error_pesan; ?></span>
        </div>

        <button type="submit">Kirim Pesan</button>
    </form>

    <?php if ($sukses): ?>
        <div class="result-box">
            <h3>✓ Terima Kasih! Pesan Berhasil Dikirim.</h3>
            <div class="result-item"><strong>Nama Lengkap:</strong> <?php echo $nama; ?></div>
            <div class="result-item"><strong>Alamat Email:</strong> <?php echo $email; ?></div>
            <div class="result-item"><strong>Pesan/Komentar:</strong><br><?php echo nl2br($pesan_input); ?></div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>_+++