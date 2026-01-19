<?php

require_once("prisada.php");
require_once("zaklad.php");
require_once("pizzaClass.php");
session_start();



if(empty($_POST)){

    //header("location: /forms", true, 400);
    echo "Konec";
    header("location: /pizza", true, 303);
    
    die();

}



if(isset($_POST['zaklad']) && isset($_POST['prisada'])){

$cena = 0;

$vsechny_pizzy = [];

$zaklad = ($_POST['zaklad']) ?? null;
$prisady = $_POST['prisada'] ?? [];


$obj = unserialize($zaklad);
$cena += $obj->cena;

foreach($prisady as $prisada){
    $obj = unserialize($prisada);
    $cena += $obj->cena;
}

$random = rand(1, 1000);

$id = $cena+$random;

$nova_pizza = new pizzaClass($id,$cena, $zaklad,$prisady);



$pizzy = $_SESSION['vsechny_pizzy'] ?? [];

array_push($pizzy, $nova_pizza);

}

if (!empty($zaklad) && !empty($prisady)) {

    $_SESSION['vsechny_pizzy'] = $pizzy;
    header("Location: /pizza/index.php", true, 303);
    exit;
}
else{
    echo 'Vyplnte zaklad a prisady spravne.';
}







// pro testovani zobrazovani poctu polozek v kosiku
