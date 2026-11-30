<?php
session_start();
// Завдання 2. Робота з session

$error = '';
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index2.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($login === 'Admin' && $password === 'password') {
        session_regenerate_id(true);
        $_SESSION['login'] = $login;

        header('Location: index2.php');
        exit;
    } else {
        $error = 'Невірний логін або пароль!';
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Робота з session</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        input {
            padding: 7px;
            margin-bottom: 10px;
        }

        button {
            padding: 7px 20px;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>

<h1>Завдання 2. Робота з session</h1>

<?php if (isset($_SESSION['login'])): ?>

    <h2>Добрий день, Admin!</h2>

    <a href="?logout=1">Вийти</a>

<?php else: ?>

    <h2>Авторизація</h2>

    <form method="post">

        <label>Логін:</label><br>
        <input type="text" name="login" required>
        <br>

        <label>Пароль:</label><br>
        <input type="password" name="password" required>
        <br>

        <button type="submit">Увійти</button>

    </form>

    <p class="error"><?= $error ?></p>

<?php endif; ?>

</body>
</html>
