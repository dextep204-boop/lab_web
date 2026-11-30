<?php
// завдання 3

session_start();

$data = $_SESSION['user'] ?? [];

$languages = [
    'ukr' => 'Українська',
    'pol' => 'Польська',
    'eng' => 'Англійська',
    'deu' => 'Німецька',
    'fra' => 'Французька'
];

if (isset($_GET['lang']) && isset($languages[$_GET['lang']])) {
    setcookie('lang', $_GET['lang'], time() + 15552000, '/');
    header('Location: index3.php');
    exit;
}

$lang = $_COOKIE['lang'] ?? 'ukr';

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Форма реєстрації</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }
        td {
            padding: 6px;
        }
        .languages a {
            font-size: 30px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<h1>Завдання 3. Робота з формою</h1>

<div class="languages">
    <a href="?lang=ukr">🇺🇦</a>
    <a href="?lang=pol">🇵🇱</a>
    <a href="?lang=eng">🇺🇸</a>
    <a href="?lang=deu">🇩🇪</a>
    <a href="?lang=fra">🇫🇷</a>
</div>

<p><b>Вибрана мова:
    <?= e($languages[$lang] ?? 'Українська') ?>
</b></p>

<h2>Реєстрація користувача</h2>

<form action="result.php" method="post"
      enctype="multipart/form-data">

<table>
    <tr>
        <td>Логін:</td>
        <td>
            <input type="text" name="login"
            value="<?= e($data['login'] ?? '') ?>" required>
        </td>
    </tr>

    <tr>
        <td>Пароль:</td>
        <td><input type="password" name="password" required></td>
    </tr>

    <tr>
        <td>Пароль (ще раз):</td>
        <td><input type="password" name="password2" required></td>
    </tr>

    <tr>
        <td>Стать:</td>
        <td>
            <label>
                <input type="radio" name="gender" value="Чоловік"
                <?= ($data['gender'] ?? 'Чоловік') === 'Чоловік'
                    ? 'checked' : '' ?>>
                Чоловік
            </label>

            <label>
                <input type="radio" name="gender" value="Жінка"
                <?= ($data['gender'] ?? '') === 'Жінка'
                    ? 'checked' : '' ?>>
                Жінка
            </label>
        </td>
    </tr>

    <tr>
        <td>Місто:</td>
        <td>
            <select name="city">
                <?php
                $cities = ['Житомир', 'Київ', 'Бердичів', 'Львів'];

                foreach ($cities as $city) {
                    $selected = ($data['city'] ?? '') === $city
                        ? 'selected' : '';

                    echo "<option $selected>$city</option>";
                }
                ?>
            </select>
        </td>
    </tr>

    <tr>
        <td>Улюблені ігри:</td>
        <td>
            <?php
            $games = [
                'Футбол',
                'Баскетбол',
                'Волейбол',
                'Шахи',
                'World of Tanks'
            ];

            foreach ($games as $game) {
                $checked = in_array($game, $data['games'] ?? [])
                    ? 'checked' : '';

                echo "<label>
                    <input type='checkbox' name='games[]'
                    value='$game' $checked>
                    $game
                </label><br>";
            }
            ?>
        </td>
    </tr>

    <tr>
        <td>Про себе:</td>
        <td>
            <textarea name="about" rows="5" cols="30"><?= e($data['about'] ?? '') ?></textarea>
        </td>
    </tr>

    <tr>
        <td>Фотографія:</td>
        <td>
            <input type="file" name="photo"
                   accept="image/jpeg,image/png,image/webp">
        </td>
    </tr>

    <tr>
        <td></td>
        <td>
            <button type="submit">Зареєструватися</button>
        </td>
    </tr>
</table>

</form>

</body>
</html>
