<!DOCTYPE HTML>
<html>
<body>
    <h1>Pengujian Operator Logika PHP</h1>
    <?php
        // Mengubah nilai variabel agar kondisi IF terpenuhi
        $umur = 20;                  // Diubah menjadi >= 17 (Kondisi 1: True)
        $sudah_punya_sim = true;     // Diubah menjadi true (Kondisi 2: True)

        // Evaluasi kondisi dengan operator perbandingan dan logika
        if ($umur >= 17 && $sudah_punya_sim == true) {
            echo "Status: <b>Anda boleh mengemudi.</b>";
        } else {
            echo "Status: <b>Anda tidak boleh mengemudi.</b>";
        }
    ?>
</body>
</html>