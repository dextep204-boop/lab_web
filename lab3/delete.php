<?php
$message = '';
// Функція видалення каталогу
function deleteDirectory($folder) {

    foreach (scandir($folder) as $item) {

        if ($item === '.' || $item === '..') {
            continue;
        }

        $path = $folder . '/' . $item;

        if (is_dir($path) && !is_link($path)) {
            deleteDirectory($path);
        } else {
            unlink($path);
        }
    }

    return rmdir($folder);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!preg_match('/^[a-zA-Z0-9_-]+$/', $login)) {

        $message = 'Некоректний логін!';

    } else {

        $folder = __DIR__ . '/users/' . $login;
        $passwordFile = $folder . '/password.txt';

        if (!is_dir($folder) || !is_file($passwordFile)) {

            $message = 'Каталог не існує!';

        } elseif (!password_verify(
            $password,
            file_get_contents($passwordFile)
        )) {

            $message = 'Невірний пароль!';

        } else {

            if (deleteDirectory($folder)) {
                $message = 'Каталог та всі його файли видалено!';
            } else {
                $message = 'Помилка видалення каталогу!';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Видалення каталогу</title>
</head>
<body style="font-family: Arial; margin: 30px;">

<h1>Видалення каталогу</h1>

<form method="post">

    <label>Логін:</label><br>
    <input type="text" name="login" required>

    <br><br>

    <label>Пароль:</label><br>
    <input type="password" name="password" required>

    <br><br>

    <button type="submit">Видалити каталог</button>

</form>

<p><?= htmlspecialchars($message) ?></p>

<a href="index5.php">Повернутися назад</a>

</body>
</html>
