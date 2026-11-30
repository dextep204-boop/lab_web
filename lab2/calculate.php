<?php
require_once __DIR__ . '/Function/func.php';
if (!isset($_POST['x'], $_POST['y']) ||
    !is_numeric($_POST['x']) ||
    !is_numeric($_POST['y'])) {

    header('Location: index4.php');
    exit;
}

$x = (float) $_POST['x'];
$y = (float) $_POST['y'];
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Результати обчислень</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        table {
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: yellow;
            font-size: 24px;
        }
    </style>
</head>
<body>

<h1>Результати обчислень</h1>

<p>x = <?= $x ?></p>
<p>y = <?= $y ?></p>

<table>
    <tr>
        <th>x<sup>y</sup></th>
        <th>x!</th>
        <th>my_tg(x)</th>
        <th>sin(x)</th>
        <th>cos(x)</th>
        <th>tg(x)</th>
    </tr>

    <tr>
        <td><?= my_pow($x, $y) ?></td>
        <td><?= factorial($x) ?></td>
        <td><?= my_tg($x) ?></td>
        <td><?= my_sin($x) ?></td>
        <td><?= my_cos($x) ?></td>
        <td><?= tg($x) ?></td>
    </tr>
</table>

<br>

<a href="index4.php">Повернутися назад</a>

</body>
</html>
