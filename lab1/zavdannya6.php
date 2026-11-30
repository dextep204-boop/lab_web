<?php
$chyslo = mt_rand(100, 300);
echo "Випадкове число: " . $chyslo . "<br><br>";

$s = (string)$chyslo;
$c1 = $s[0];
$c2 = $s[1];
$c3 = $s[2];

$suma = $c1 + $c2 + $c3;
echo "1) Сума цифр: " . $suma . "<br>";

echo "2) У двійковій системі: " . decbin($chyslo) . "<br>";
echo "У шістнадцятковій системі: " . dechex($chyslo) . "<br>";

$navpaky = (int)($c3 . $c2 . $c1);
echo "3) Число навпаки: " . $navpaky . "<br>";

$cyfry = array($c1, $c2, $c3);
rsort($cyfry);
echo "4) Найбільше число: " . $cyfry[0] . $cyfry[1] . $cyfry[2];
?>
