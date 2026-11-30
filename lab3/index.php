<?php
// Завдання 1. 
$sizes = [
    'large' => '28px',
    'medium' => '20px',
    'small' => '14px'
];

if (isset($_GET['size']) && isset($sizes[$_GET['size']])) {
    setcookie('font_size', $_GET['size'], time() + 86400 * 30, '/');

    header('Location: index.php');
    exit;
}

$size = $_COOKIE['font_size'] ?? 'medium';
$fontSize = $sizes[$size] ?? '20px';
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Робота з cookie</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            font-size: <?= $fontSize ?>;
        }
    </style>
</head>
<body>

<h1>Завдання 1. Робота з cookie</h1>

<a href="?size=large">Великий шрифт</a> |
<a href="?size=medium">Середній шрифт</a> |
<a href="?size=small">Маленький шрифт</a>

<p>Це текст для перевірки розміру шрифту.</p>

<p>Вибраний розмір: <?= $fontSize ?></p>

<a href="page.php">Перейти на іншу сторінку</a>

</body>
</html>
