<?php

$misyac = 10;

if ($misyac == 12 || $misyac == 1 || $misyac == 2) {
    $sezon = "зима";
} else if ($misyac == 3 || $misyac == 4 || $misyac == 5) {
    $sezon = "весна";
} else if ($misyac == 6 || $misyac == 7 || $misyac == 8) {
    $sezon = "літо";
} else if ($misyac == 9 || $misyac == 10 || $misyac == 11) {
    $sezon = "осінь";
} else {
    $sezon = "такого місяця не існує";
}

echo "Номер місяця: " . $misyac . "<br>";
echo "Пора року: " . $sezon;
?>
