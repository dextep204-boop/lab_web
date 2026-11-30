
// завдання 2
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Робота з масивами</title>
</head>
<body>

<h1>Завдання 2. Робота з масивами</h1>
<h2>1. Повторювані елементи масиву</h2>

<?php
function findDuplicates($array) {
    $counts = array_count_values($array);
    $result = [];

    foreach ($counts as $value => $count) {
        if ($count > 1) {
            $result[] = $value;
        }
    }

    return $result;
}

$array = [1, 5, 3, 5, 7, 3, 9, 2, 1];

echo "Початковий масив: " . implode(", ", $array);
echo "<br>";
echo "Повторювані елементи: ";
echo implode(", ", findDuplicates($array));
?>

<hr>
<h2>2. Генератор імен тварин</h2>

<?php
function generateName($syllables) {
    $name = "";

    for ($i = 0; $i < 3; $i++) {
        $name .= $syllables[array_rand($syllables)];
    }

    return ucfirst($name);
}

$syllables = ["mi", "lo", "ka", "na", "ri", "to"];

echo "Згенероване ім'я: " . generateName($syllables);
?>

<form method="get">
    <button type="submit">Згенерувати нове ім'я</button>
</form>

<hr>
<h2>3. Створення випадкового масиву</h2>

<?php
function createArray() {
    $length = rand(3, 7);
    $array = [];

    for ($i = 0; $i < $length; $i++) {
        $array[] = rand(10, 20);
    }

    return $array;
}

$array1 = createArray();

echo "Випадковий масив: " . implode(", ", $array1);
echo "<br>";
echo "Довжина масиву: " . count($array1);
?>

<hr>
<h2>4. Об'єднання та сортування масивів</h2>

<?php
function mergeArrays($a, $b) {
    $result = array_merge($a, $b);
    $result = array_unique($result);
    sort($result);

    return $result;
}

$a = createArray();
$b = createArray();

echo "Перший масив: " . implode(", ", $a);
echo "<br>";
echo "Другий масив: " . implode(", ", $b);
echo "<br>";
echo "Результат: " . implode(", ", mergeArrays($a, $b));
?>


<hr>
<h2>5. Сортування користувачів</h2>

<?php
function sortUsers($users, $parameter) {
    if ($parameter === "age") {
        asort($users, SORT_NUMERIC);
    } else {
        ksort($users, SORT_STRING);
    }

    return $users;
}

$users = [
    "Олена" => 20,
    "Марія" => 19,
    "Андрій" => 23,
    "Іван" => 18,
    "Софія" => 21
];

$parameter = $_POST['sort'] ?? 'name';
echo "Вибраний параметр: " . $parameter . "<br>";
$sorted = sortUsers($users, $parameter);
?>

<form method="post">
    <select name="sort">
        <option value="name"
            <?= $parameter === 'name' ? 'selected' : '' ?>>
            За іменем
        </option>

        <option value="age"
            <?= $parameter === 'age' ? 'selected' : '' ?>>
            За віком
        </option>
    </select>

    <button type="submit">Сортувати</button>
</form>

<br>

<?php
echo "<b>Результат сортування:</b><br>";

foreach ($sorted as $name => $age) {
    echo "$name — $age років<br>";
}
?>

?>

</body>
</html>
