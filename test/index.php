<?php
//phpinfo();


define("POCET_CLANKU", 28);
$vypsano = 0;
$uzivatel = "Admin";



spl_autoload_register(function($classname){
    require_once($classname . ".php");
});

$clanky = Clanky::generujClanky(POCET_CLANKU);



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <nav>
        <?php
        if(isset($uzivatel)):
        ?>
        <a href="logout.php">Odhlásit</a>
        <?php 
         else:
          ?>
         <a href="login.php">Přihlásit</a>
         <?php
         endif;
         ?>
        
    </nav>
    <main>
        <section>
    <?php 
    foreach($clanky as $clanek): ?>

            <article>
                <h1><?= $clanek->titulek ?></h1>
                <?= $clanek->obsah ?>
                <?= $clanek->id ?>
                <a href="read.php?id=">Číst více</a>
            </article>
<?php endforeach; ?>
        </section>

    
    </main>
</body>
</html>
