<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplos 5 while</title>
</head>
<body>
    <h1>Multiplos de 5 con while</h1>
    <?php
        $num = 1;
        while ($num <= 100) {
            if ($num % 5 == 0) {
                echo $num . "<br>";
            }
            $num++;
        }
    ?>
</body>
</html>