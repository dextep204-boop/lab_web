<?php
function kvadraty($n) {
    echo "<body style='background-color:black'>";
    for ($i = 1; $i <= $n; $i++) {
        $rozmir = rand(20, 120);
        $x = rand(0, 90);
        $y = rand(0, 85);
        echo "<div style='position:absolute; left:" . $x . "%; top:" . $y . "%; width:" . $rozmir . "px; height:" . $rozmir . "px; background-color:red'></div>";
    }
    echo "</body>";
}

kvadraty(20);
?>
