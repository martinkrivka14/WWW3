<?php 

session_start();
$zaklad = $_SESSION['zaklad'] ?? null;

// zde bude trida nakupni kosik

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styleKosik.css">
</head>
<body>
    
    <h1>Obsah kosiku</h1>
    <h2>Ahoj <?= $zaklad ?>  </h2>

    <div class="cart-container">
        <h3>Vybraný základ</h3>

        <ul>
            <li><?= htmlspecialchars($zaklad) ?></li>
        </ul>


        <h3>Vybrané přísady:</h3>
        <ul>
            <?php 
            
            $prisady = $_SESSION['prisady'] ?? [];

            foreach($prisady as $prisada){
                echo "<li>" . htmlspecialchars($prisada) . "</li>";
            }

            ?>
        </ul>
    </div>

  

    <a href="index.php" class="btn-back">Odejdi z košíku</a>
</body>
</html>

