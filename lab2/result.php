<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index3.php');
    exit;
}

if ($_POST['password'] !== $_POST['password2']) {
    echo "Паролі не збігаються!";
    echo '<br><a href="index3.php">Повернутися</a>';
    exit;
}

$data = [
    'login' => $_POST['login'] ?? '',
    'gender' => $_POST['gender'] ?? '',
    'city' => $_POST['city'] ?? '',
    'games' => $_POST['games'] ?? [],
    'about' => $_POST['about'] ?? ''
];

$_SESSION['user'] = $data;

$photo = '';

if (isset($_FILES['photo']) &&
    $_FILES['photo']['error'] === UPLOAD_ERR_OK) {

    $file = $_FILES['photo']['tmp_name'];
    $info = getimagesize($file);

    $allowed = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    if ($info && in_array($info['mime'], $allowed)
        && $_FILES['photo']['size'] <= 5000000) {

        $photo = 'data:' . $info['mime'] . ';base64,'
               . base64_encode(file_get_contents($file));
    }
}

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Результат реєстрації</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }
        img {
            max-width: 250px;
            border: 1px solid gray;
        }
    </style>
</head>
<body>

<h1>Реєстрація успішна!</h1>

<p><b>Логін:</b> <?= e($data['login']) ?></p>

<p><b>Пароль:</b> ********</p>

<p><b>Стать:</b> <?= e($data['gender']) ?></p>

<p><b>Місто:</b> <?= e($data['city']) ?></p>

<p><b>Улюблені ігри:</b>
    <?= e(implode(', ', $data['games'])) ?>
</p>

<p><b>Про себе:</b> <?= e($data['about']) ?></p>

<p><b>Фотографія:</b></p>

<?php if ($photo !== ''): ?>
    <img src="<?= e($photo) ?>" alt="Фотографія">
<?php else: ?>
    <p>Фотографію не завантажено або файл непідтримуваний.</p>
<?php endif; ?>

<br><br>

<a href="index3.php">Повернутися до форми</a>

</body>
</html>
