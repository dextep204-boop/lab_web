<?php
function my_sin($x) {
    return sin($x);
}

function my_cos($x) {
    return cos($x);
}

function tg($x) {
    return tan($x);
}

function my_tg($x) {
    if (abs(cos($x)) < 0.0000000001) {
        return "Не визначено";
    }

    return sin($x) / cos($x);
}

function my_pow($x, $y) {
    return pow($x, $y);
}

function factorial($x) {
    if ($x < 0 || floor($x) != $x || $x > 170) {
        return "Не визначено";
    }

    $result = 1;

    for ($i = 1; $i <= $x; $i++) {
        $result *= $i;
    }

    return $result;
}
?>
