<?php 

session_start();


$prisadyPole = $_SESSION['prisady'] ?? [];

$pocetPrisad = is_array($prisadyPole) ? count($prisadyPole) : 0;



spl_autoload_register(function($classname){
    require_once($classname . ".php");    //automatické načítání tříd
});

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>


    <div class="bin">
        <i class="fa-solid fa-cart-shopping"></i>
        <h5>Košík(<?= $pocetPrisad ?>)</h5>
    </div>


    <div class="container">
        <h1>Sestav si vlastní pizzu</h1>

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