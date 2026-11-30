<?php
$sizes = [
    'large' => '28px',
    'medium' => '20px',
    'small' => '14px'
];

$size = $_COOKIE['font_size'] ?? 'medium';
$fontSize = $sizes[$size] ?? '20px';
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Друга сторінка</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            font-size: <?= $fontSize ?>;
        }
    </style>
</head>
<body>

<h1>Друга сторінка</h1>

<p>Розмір шрифту збережено за допомогою cookie.</p>

<p>Поточний розмір: <?= $fontSize ?></p>

<a href="index.php">Повернутися назад</a>

</body>
</html>
