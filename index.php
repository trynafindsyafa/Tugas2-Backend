<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ezar’s assignment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
    <h2>Ezar Athilla Musyafa</h2>
    </nav>

    
    <h2 style="text-align:center; margin-bottom:20px;">Form Pendaftaran Jasa Fotografi</h2>

    <div class="container">
        <?php
        require_once "Form.php";

        $form = new Form("process.php");

        // Text
        $form->inputText("nama", "Nama Klien");

        // Password
        $form->inputPassword("password", "Buat Password");

        // Radio
        $form->inputRadio("jenis_sesi", "Jenis Sesi Foto", [
            "wedding" => "Wedding",
            "wisuda" => "Wisuda",
            "prewedding" => "Prewedding",
            "produk" => "Produk"
        ]);

        // Checkbox
        $form->inputCheckbox("tambahan", "Tambahan Layanan", [
            "album" => "Cetak Album",
            "drone" => "Drone",
            "editing" => "Editing Ekstra"
        ]);

        // Dropdown
        $form->inputSelect("paket", "Pilih Paket Harga", [
            "basic" => "Basic",
            "premium" => "Premium",
            "exclusive" => "Exclusive"
        ]);

        // Textarea
        $form->inputTextarea("catatan", "Catatan Khusus");

        // Submit
        $form->submit("Daftar Sekarang");

        $form->close();
        ?>
    </div>
</body>
</html>
