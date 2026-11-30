<?php
// Завдання 3. Робота з файлами
$file = __DIR__ . '/comments.txt';

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['name'], $_POST['comment'])) {

    $name = trim($_POST['name']);
    $comment = trim($_POST['comment']);

    if ($name !== '' && $comment !== '') {
        $data = [
            'name' => $name,
            'comment' => $comment
        ];

        file_put_contents(
            $file,
            json_encode($data, JSON_UNESCAPED_UNICODE) . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );
    }

    header('Location: index3.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Робота з файлами</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        input, textarea {
            padding: 7px;
            width: 300px;
        }

        table {
            border-collapse: collapse;
            width: 600px;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: lightblue;
        }
    </style>
</head>
<body>

<h1>Завдання 3. Робота з файлами</h1>

<h2>1. Додавання коментарів</h2>

<form method="post">

    <label>Ім'я:</label><br>
    <input type="text" name="name" required>
    <br><br>

    <label>Коментар:</label><br>
    <textarea name="comment" rows="4" required></textarea>
    <br><br>

    <button type="submit">Додати коментар</button>

</form>

<h2>Усі коментарі</h2>

<table>
    <tr>
        <th>Ім'я</th>
        <th>Коментар</th>
    </tr>

    <?php
    if (file_exists($file)) {
        $handle = fopen($file, 'r');

        if ($handle) {
            while (($line = fgets($handle)) !== false) {
                $data = json_decode($line, true);

                if (is_array($data)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($data['name']) . "</td>";
                    echo "<td>" . htmlspecialchars($data['comment']) . "</td>";
                    echo "</tr>";
                }
            }

            fclose($handle);
        }
    }
    ?>

</table>

<hr>
<h2>2. Порівняння двох файлів</h2>

<?php
$words1 = preg_split('/\s+/u',
    trim(file_get_contents(__DIR__ . '/file1.txt')));

$words2 = preg_split('/\s+/u',
    trim(file_get_contents(__DIR__ . '/file2.txt')));

// Слова, які є тільки в першому файлі
$onlyFirst = array_unique(array_diff($words1, $words2));

// Слова, які є в обох файлах
$common = array_unique(array_intersect($words1, $words2));

// Слова, які повторюються більше двох разів
// у кожному файлі
$count1 = array_count_values($words1);
$count2 = array_count_values($words2);

$repeated = [];

foreach ($count1 as $word => $count) {
    if ($count > 2 && ($count2[$word] ?? 0) > 2) {
        $repeated[] = $word;
    }
}

if (isset($_POST['create_files'])) {
    file_put_contents(__DIR__ . '/only_first.txt',
        implode(PHP_EOL, $onlyFirst));

    file_put_contents(__DIR__ . '/common.txt',
        implode(PHP_EOL, $common));

    file_put_contents(__DIR__ . '/repeated.txt',
        implode(PHP_EOL, $repeated));

    echo "<p>Три файли успішно створено!</p>";
}
?>

<p><b>Перший файл:</b>
    <?= htmlspecialchars(implode(' ', $words1)) ?>
</p>

<p><b>Другий файл:</b>
    <?= htmlspecialchars(implode(' ', $words2)) ?>
</p>

<p><b>Тільки в першому файлі:</b>
    <?= htmlspecialchars(implode(', ', $onlyFirst)) ?>
</p>

<p><b>В обох файлах:</b>
    <?= htmlspecialchars(implode(', ', $common)) ?>
</p>

<p><b>Повторюються більше двох разів:</b>
    <?= htmlspecialchars(implode(', ', $repeated)) ?>
</p>

<form method="post">
    <button type="submit" name="create_files">
        Створити файли
    </button>
</form>

<h3>Видалення файлу</h3>

<form method="post">
    <label>Введіть ім'я файлу:</label><br>
    <input type="text" name="filename"
           placeholder="common.txt" required>

    <button type="submit">Видалити</button>
</form>

<?php
if (isset($_POST['filename'])) {
    $filename = trim($_POST['filename']);

    $allowed = [
        'only_first.txt',
        'common.txt',
        'repeated.txt'
    ];

    if (in_array($filename, $allowed, true)) {
        $path = __DIR__ . '/' . $filename;

        if (file_exists($path)) {
            if (unlink($path)) {
                echo "<p>Файл успішно видалено!</p>";
            } else {
                echo "<p>Не вдалося видалити файл!</p>";
            }
        } else {
            echo "<p>Файл не існує!</p>";
        }
    } else {
        echo "<p>Видалення цього файлу заборонено!</p>";
    }
}
?>

<hr>
<h2>3. Сортування слів за алфавітом</h2>

<?php
$wordsFile = __DIR__ . '/words.txt';

$words = preg_split('/\s+/u',
    trim(file_get_contents($wordsFile)),
    -1, PREG_SPLIT_NO_EMPTY);

echo "<p><b>Початковий список:</b> "
    . htmlspecialchars(implode(', ', $words)) . "</p>";

if (isset($_POST['sort_words'])) {

    sort($words, SORT_STRING);

    file_put_contents($wordsFile, implode(' ', $words));

    echo "<p><b>Відсортований список:</b> "
        . htmlspecialchars(implode(', ', $words)) . "</p>";

    echo "<p>Слова успішно відсортовано та збережено у файл!</p>";
}
?>

<form method="post">
    <button type="submit" name="sort_words">
        Сортувати слова
    </button>
</form>

</body>
</html>
