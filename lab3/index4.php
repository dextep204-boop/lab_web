<?php
// Завдання 4. Завантаження зображень
$message = '';
$image = '';

$folder = __DIR__ . '/uploads/';

if (!is_dir($folder)) {
    mkdir($folder, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_FILES['photo']) &&
        $_FILES['photo']['error'] === UPLOAD_ERR_OK) {

        $file = $_FILES['photo']['tmp_name'];
        $info = getimagesize($file);

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif'
        ];

        if ($info && isset($allowed[$info['mime']])
            && $_FILES['photo']['size'] <= 2000000) {

            $extension = $allowed[$info['mime']];
            $filename = uniqid('photo_') . '.' . $extension;

            if (move_uploaded_file($file, $folder . $filename)) {
                $message = 'Зображення успішно завантажено!';
                $image = 'uploads/' . $filename;
            } else {
                $message = 'Помилка збереження файлу!';
            }

        } else {
            $message = 'Оберіть зображення до 2 МБ!';
        }

    } else {
        $message = 'Помилка завантаження файлу!';
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завантаження зображень</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        button {
            padding: 8px 15px;
        }

        img {
            max-width: 400px;
            border: 1px solid gray;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<h1>Завдання 4. Завантаження зображень</h1>

<form method="post" enctype="multipart/form-data">

    <label>Оберіть зображення:</label><br><br>

    <input type="file" name="photo"
           accept="image/*" required>

    <br><br>

    <button type="submit">Завантажити</button>

</form>

<p><?= htmlspecialchars($message) ?></p>

<?php if ($image !== ''): ?>

    <h2>Завантажене зображення:</h2>

    <img src="<?= htmlspecialchars($image) ?>"
         alt="Завантажене зображення">

    <p>Файл збережено: <?= htmlspecialchars($image) ?></p>

<?php endif; ?>

</body>
</html>
