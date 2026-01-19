<?php

session_start();


$jmeno = trim(htmlspecialchars($_POST['jmeno']));
$prijmeni = trim(htmlspecialchars($_POST['prijmeni']));
$email = trim(htmlspecialchars($_POST['email']));
$mesto = trim(htmlspecialchars($_POST['mesto']));
$ulice = trim(htmlspecialchars($_POST['ulice']));
$cisloPopisne = trim(htmlspecialchars($_POST['cisloPopisne']));
$telefon = trim(htmlspecialchars($_POST['telefon']));

$valid = true;
$pattern = '/[a-zA-ZÁ-Žá-ž\s-]{2,}+/u';
$patternM = '/[a-zA-ZÁ-Žá-ž0-9\s\.-]{2,}+/u';
$patternU =  '/[a-zA-ZÁ-Žá-ž0-9\s\.-]{2,}+/u';
$patternT =  '/(\+420)?\s?[1-9]\d{2}\s?\d{3}\s?\d{3}+/u';

if(!empty($jmeno) && !empty($prijmeni) && !empty($email) &&  !empty($mesto) && !empty($ulice) && !empty($cisloPopisne) && !empty($telefon)){


    $valid &= 1 === preg_match($pattern, $jmeno);
    $valid &= 1 === preg_match($pattern, $prijmeni);
    $valid &= 1 === preg_match($patternM, $mesto);
    $valid &= 1 === preg_match($patternU, $ulice);
    $valid &= 1 === preg_match($patternT, $telefon);

    $valid &= filter_var($email, FILTER_VALIDATE_EMAIL) !== false;



    if($valid == false){

        header("Location: /pizza/kosik.php", true, 303);
        $_SESSION['nevalidni_udaje'] = true;
        $_SESSION['spatne_udaje'] = false;
        
    }
    else{
    header("Location: /pizza/index.php?jmeno=$jmeno", true, 303);
    $_SESSION['spatne_udaje'] = false;
    $_SESSION['nevalidni_udaje'] = false;
    $_SESSION['vsechny_pizzy'] = [];
    $_SESSION['info_doruceni'] = true;
}

}
else{
    header("Location: /pizza/kosik.php", true, 303);
    $_SESSION['spatne_udaje'] = true;
    $_SESSION['nevalidni_udaje'] = false;
}

?>

