<?php
function tablycya($ryadky, $stovpci) {
    echo "<table border='1' cellspacing='2'>";
    for ($i = 1; $i <= $ryadky; $i++) {
        echo "<tr>";
        for ($j = 1; $j <= $stovpci; $j++) {
            $kolir = "rgb(" . rand(0, 255) . "," . rand(0, 255) . "," . rand(0, 255) . ")";
            echo "<td style='width:40px; height:40px; background-color:" . $kolir . "'></td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}

tablycya(6, 6);
?>
