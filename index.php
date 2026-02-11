<?php
require_once 'OdemeMetodu.php';
require_once 'BaseOdeme.php';
require_once 'KartlaOdeme.php';
require_once 'NagdOdeme.php';


$istifadeciBalansi = 20.00; 
$mehsulunQiymeti = 150.00;  


echo "Sizin balansınız: " . $istifadeciBalansi . " AZN\n";
echo "Məhsulun qiyməti: " . $mehsulunQiymeti . " AZN\n";
echo "\n";


$secim = readline("Ödəniş üsulunu seçin (1: Kart, 2: Nağd): ");


if ($mehsulunQiymeti > $istifadeciBalansi && $secim == "1") {
    die("Balansınızda kifayət qədər vəsait yoxdur!\n");
}

if ($secim == "1") {
    $odenis = new KartlaOdeme($mehsulunQiymeti);
} elseif ($secim == "2") {
    $odenis = new NagdOdeme($mehsulunQiymeti);
} else {
    die("Yanlış seçim!\n");
}

$odenis->ode();


$istifadeciBalansi -= $mehsulunQiymeti;
echo "\nYeni balansınız: " . $istifadeciBalansi . " AZN\n";