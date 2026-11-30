// завдання 1

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Робота з рядками</title>
</head>
<body>

<h1>Завдання 1. Робота з рядками</h1>
<h2>1. Заміна символів</h2>

<?php
$text = $_POST['text'] ?? '';
$find = $_POST['find'] ?? '';
$replace = $_POST['replace'] ?? '';

$result = str_replace($find, $replace, $text);
?>

<form method="post">
    <label>Текст:</label><br>
    <input type="text" name="text"
        value="<?= htmlspecialchars($text) ?>"><br><br>

    <label>Знайти:</label><br>
    <input type="text" name="find"
        value="<?= htmlspecialchars($find) ?>"><br><br>

    <label>Замінити:</label><br>
    <input type="text" name="replace"
        value="<?= htmlspecialchars($replace) ?>"><br><br>

    <label>Результат:</label><br>
    <input type="text"
        value="<?= htmlspecialchars($result) ?>" readonly><br><br>

    <button type="submit">Виконати заміну</button>
</form>

<hr>
<h2>2. Сортування міст</h2>

<form method="post">
    <label>Введіть назви міст через пробіл:</label><br>
    <input type="text" name="cities" required>
    <button type="submit">Сортувати</button>
</form>

<?php
if (isset($_POST['cities'])) {
    $cities = preg_split('/\s+/u', trim($_POST['cities']));
    sort($cities, SORT_STRING);

    echo "Результат: " . htmlspecialchars(implode(", ", $cities));
}
?>
</body>
</html>
