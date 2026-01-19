<?php

require_once("pizzaClass.php");

session_start();

$pizzaId = $_POST['pizza'];
$seznamPizz = $_SESSION['vsechny_pizzy'];

$smazana = false;
$index = 0;

foreach($seznamPizz as $item){

    $pizza = $item;

    if($pizza->id == $pizzaId){
        $smazana = true;
        $start = array_slice($seznamPizz,0,$index);
        $konec = array_slice($seznamPizz,$index+1);
        $novyArray = array_merge($start,$konec);
    }
    $index++;
}

if($smazana == true){
    $_SESSION['vsechny_pizzy'] = $novyArray;
    header("Location: /pizza/kosik.php?smazanoId=$pizzaId", true, 303);
}
else{
    header("Location: /pizza/kosik.php?nenajito", true, 303);
}
    

    

?>