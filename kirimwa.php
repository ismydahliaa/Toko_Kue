<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama   = htmlspecialchars($_POST["nama"]);
    $produk = htmlspecialchars($_POST["produk"]);
    $jumlah = htmlspecialchars($_POST["jumlah"]);
    $kontak = htmlspecialchars($_POST["kontak"]);

    $nomor_wa = "6285780402693"; 

    $pesan = "Halo, saya ingin memesan:%0ANama: $nama%0AProduk: $produk%0AJumlah: $jumlah%0AKontak: $kontak";

    $url = "https://wa.me/$nomor_wa?text=$pesan";
    header("Location: $url");
    exit();
} else {
    echo "Akses tidak diizinkan.";
}
?>
