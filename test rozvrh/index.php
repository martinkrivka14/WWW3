<?php

require_once 'Rozvrh.php';

?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rozvrh hodin</title>
</head>
<body>
    <h1>Střední odborná škola</h1>
    
    <?php
    Rozvrh::VypisRozvrh('hodiny.json');
    ?>
    
</body>
</html>