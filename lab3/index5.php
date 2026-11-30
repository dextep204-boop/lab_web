<?php
// завдання 5
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!preg_match('/^[a-zA-Z0-9_-]+$/', $login)
        || $password === '') {

        $message = 'Введіть коректний логін та пароль!';

    } else {

        $folder = __DIR__ . '/users/' . $login;

        if (is_dir($folder)) {

            $message = 'Папка з таким логіном вже існує!';

        } else {

            mkdir($folder, 0755, true);

            $directories = ['video', 'music', 'photo'];

            foreach ($directories as $dir) {

                mkdir($folder . '/' . $dir);

                file_put_contents(
                    $folder . '/' . $dir . '/file1.txt',
                    'Перший файл'
                );

                file_put_contents(
                    $folder . '/' . $dir . '/file2.txt',
                    'Другий файл'
                );
            }

            file_put_contents(
                $folder . '/password.txt',
                password_hash($password, PASSWORD_DEFAULT)
            );

            $message = 'Каталог та всі вкладені папки створено!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Робота з каталогами</title>
</head>
<body style="font-family: Arial; margin: 30px;">

<h1>Завдання 5. Робота з каталогами</h1>

<h2>Створення каталогу</h2>

<form method="post">

    <label>Логін:</label><br>
    <input type="text" name="login" required>

    <br><br>

    <label>Пароль:</label><br>
    <input type="password" name="password" required>

    <br><br>

    <button type="submit">Створити каталог</button>

</form>

<p><?= htmlspecialchars($message) ?></p>

<a href="delete.php">Видалити каталог</a>

</body>
</html>
