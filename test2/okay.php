<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Vítej</h1>
    <p>Ahoj, <?= $_SESSION['jmeno']?></p>
    <p><a href="logout.php">Odhlásit</a></p>
</body>
</html>