<?php 

session_start();

$pizzy = $_SESSION['vsechny_pizzy'] ?? [];
$_SESSION['spatne_udaje'] = false;
$_SESSION['nevalidni_udaje'] = false;


$pocetPizza = is_array($pizzy) ? count($pizzy) : 0;

spl_autoload_register(function($classname){
    require_once($classname . ".php");    //automatické načítání tříd
});

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizza Maker</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>


    <div class="bin">
        <i class="fa-solid fa-cart-shopping"></i>
        <a href="kosik.php">Košík(<?= $pocetPizza ?>)</a>   
    </div>


    <div class="container">
        <h1>Sestav si vlastní pizzu</h1>

        <?php 

        if(($_SESSION['info_doruceni'] ?? false) === true ){    


        echo "<h3 class='info'>Objednávka proběhla v pořádku, nyní je košík prázdný</h3>"; 
        $_SESSION['info_doruceni'] = false;
        }

        ?>
        

        <form action="processIndex.php" method="post">
                <label>Vyber Základ</label>
                <?= PizzaForm::VypisZaklady() ?>    

                <label> Vyber přísady</label>
                <?=  PizzaForm::VypisPrisady() ?>   

                <label for="potvrd">Přidej pizzu do košiku </label>
                <input type="submit" name="potvrd" value="Přidat do košíku">
        </form>
    </div>

</body>
</html>