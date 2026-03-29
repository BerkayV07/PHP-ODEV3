<?php

if (
    empty($_POST['urun_adi']) ||
    empty($_POST['fiyat']) ||
    empty($_POST['adet']) ||
    empty($_POST['kdv'])
) {
    echo "Lütfen zorunlu alanları doldurun.";
    exit;
}

$urun_adi = htmlspecialchars(trim($_POST['urun_adi']));
$fiyat = (float) $_POST['fiyat'];
$adet = (int) $_POST['adet'];
$kdv = (float) $_POST['kdv'];
$indirim_kodu = htmlspecialchars(trim($_POST['indirim']));


$ara_toplam = $fiyat * $adet;
$kdv_tutari = $ara_toplam * ($kdv / 100);

$indirim_orani = 0;

if ($indirim_kodu === "IND20") {
    $indirim_orani = 20;
} elseif ($indirim_kodu === "IND50") {
    $indirim_orani = 50;
}

$indirim_tutari = $ara_toplam * ($indirim_orani / 100);


$genel_toplam = $ara_toplam + $kdv_tutari - $indirim_tutari;


echo "<h2>$urun_adi için toplam tutar: $genel_toplam TL</h2>";

echo "Birim Fiyat: $fiyat TL <br>";
echo "Adet: $adet <br><br>";

echo "Ara Toplam: $ara_toplam TL <br>";
echo "KDV Tutarı: $kdv_tutari TL <br>";

if ($indirim_orani > 0) {
   echo "<br>$indirim_kodu indirim kodu uygulanmıştır ve İndirim Tutarı: $indirim_tutari TL";
} else {
    echo "İndirim uygulanmadı <br>";
}

echo "<br><strong>Genel Toplam: $genel_toplam TL</strong>";

?>