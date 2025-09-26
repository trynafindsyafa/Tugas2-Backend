<?php
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $nama = $_POST['nama'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $jenis_sesi = $_POST['jenis_sesi'];
    $tambahan = isset($_POST['tambahan']) ? implode(", ", $_POST['tambahan']) : "";
    $paket = $_POST['paket'];
    $catatan = $_POST['catatan'];

    $sql = "INSERT INTO pendaftaran_fotografi (nama, password, jenis_sesi, tambahan, paket, catatan) 
            VALUES ('$nama', '$password', '$jenis_sesi', '$tambahan', '$paket', '$catatan')";

    if (mysqli_query($conn, $sql)) {
        echo "Pendaftaran berhasil!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
