<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mitt första PHP-script</title>
</head>
<body>
    <h1><?= "Mitt första PHP-script (från PHP)" ?></h1>

    <?php

        $summa = 23 + 44;
        echo "<p>Summan av 23 + 44 = $summa</p>";  

    ?>

    <div>
        <ul>
            <li><a href="hello.php">Hello World!</a></li>
            <li><a href="info.php">Info</a></li>
        </ul>
    </div>

    <footer>Sidan genereades av PHP <?= date('Y-m-d H:i:s') ?></footer>
</body>
</html>