<?php


session_start();




// po submitu formuláře se sem odešlou data na server a do kosiku se propisi
//zde bude logika pro zpracovani formulare a pridani do kosiku



//submitnuty formular 


if(empty($_POST)){

    //header("location: /forms", true, 400);
    echo "Konec";
    header("location: /pizza", true, 303);
    
    die();

}



if(isset($_POST['zaklad']) && isset($_POST['prisada'])){

$zaklad = trim(htmlspecialchars($_POST['zaklad'])) ?? null;
$prisady = $_POST['prisada'] ?? [];

}

if(!empty($zaklad) && !empty($prisady)){

    header("Location: /pizza/kosik.php", true, 303);
    $_SESSION['zaklad'] = $zaklad;
    $_SESSION['prisady'] = $prisady;
}
else{
    echo 'Vyplnte zaklad a prisady spravne.';
}







// pro testovani zobrazovani poctu polozek v kosiku
