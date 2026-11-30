
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Робота з функціями</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        input {
            padding: 5px;
            width: 150px;
        }

        button {
            width: 100px;
            padding: 5px;
        }
    </style>
</head>
<body>

<h1>Завдання 4. Робота з функціями</h1>

<form action="calculate.php" method="post">

    <label>x:</label>
    <input type="number" name="x"
           value="4" step="any" required>

    <label>y:</label>
    <input type="number" name="y"
           value="3" step="any" required>

    <button type="submit">=</button>

</form>

</body>
</html>
