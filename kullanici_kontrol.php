<?php


if (empty($_POST['kullanici_adi']) || empty($_POST['sifre'])) {
    echo "<p style='color:red;'>Lütfen tüm alanları doldurun</p>";
    exit;
}


$kullanici_adi = htmlspecialchars(trim($_POST['kullanici_adi']));
$sifre = htmlspecialchars(trim($_POST['sifre']));


$dogru_kullanici = "admin";
$dogru_sifre = "1234";


if ($kullanici_adi === $dogru_kullanici && $sifre === $dogru_sifre) {
    echo "<p style='color:green;'>Giriş başarılı, hoş geldiniz admin</p>";
} else {
    echo "<p style='color:red;'>Kullanıcı adı veya şifre hatalı</p>";
}

?>