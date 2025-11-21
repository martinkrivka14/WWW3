<?php

if(empty($_POST)){

    //header("location: /forms", true, 400);
    echo "Konec";
    header("location: /test2", true, 303);
    
    die();

}


//var_dump($_GET,$_POST);

$jmeno = trim(htmlspecialchars($_POST['jmeno']));

$hJmeno = $_COOKIE['jmeno'] ?? null;

if(empty($jmeno)){
    echo "Není zadané jméno";
}else{
    session_start();

    // setcookie("jmeno",$jmeno, time()+ 2 * 60, "". "", false, true);

    $_SESSION['jmeno'] = $jmeno;

    header("Location: /test2/okay.php", true, 303);
    exit();
}
