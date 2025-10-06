<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Лабораторная работа №1</title>
</head>
<body>
<form method="post">
     <input type="number" name="a" required><br><br>
     <input type="number" name="b" required><br><br>
    <input type="submit" value="Рассчитать">
</form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $a = (int)$_POST['a'];
        $b = (int)$_POST['b'];

        if ($a > 0 && $b > 0 && $a > $b) {
            $count = int($a, $b);
            echo "Количество отрезков B: $count";
        } else {
            echo "Ошибка: A и B должны быть положительными и A > B";
        }
    }
    ?>
</body>
</html>
