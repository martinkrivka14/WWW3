<?php 


require_once("pizzaClass.php");
require_once("zaklad.php");
require_once("prisada.php");
session_start();

$_SESSION['info_doruceni'] = false;

$vsechny_pizzy = $_SESSION['vsechny_pizzy'] ?? [];

$spatne_udaje = $_SESSION['spatne_udaje'] ?? false;
$nevalidni_udaje = $_SESSION['nevalidni_udaje'] ?? false;

if(isset($_POST['zruseni'])){
    $_SESSION['vsechny_pizzy'] = [];
    header("Refresh:0");
}

$celkovaCena = 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizza Cart</title>
    <link rel="icon" type="png" href="/img/pizza_icon.png">
    <link rel="stylesheet" href="styleKosik.css">
</head>
<body>
    
    <h1>Obsah košíku</h1>
    <?php 
    if($spatne_udaje == true){
        echo "<h2>Nevyplnil jsi všechny udaje ve formuláři, zkus to znovu</h2>";
    }
    if($nevalidni_udaje == true){
        echo "<h2>Udaje které jsi zadal nejsou validní zkus to znovu</h2>";
    }
    
    ?>
    <div class = 'cart-container'>
<?php 

if(!empty($vsechny_pizzy)){
    $pocet = 0;
    
    foreach($vsechny_pizzy as $id => $item){

        $pizza = $item;

        $zakladPizzy = unserialize($pizza->zaklad);        

        echo "<div class = 'polozka'>";
        echo "<h3>Vybraný základ</h3>";
        echo "<ul>";
        echo "<li>". $zakladPizzy->nazev ." ". $zakladPizzy->cena. " Kč</li>";
        
        echo"</ul>";

        echo "<h3>Vybrané přísady</h3>";

        echo"<ul>";
        foreach($pizza->prisady as $prisada){
            $prisadaPizzy = unserialize($prisada);
            echo "<li>" . $prisadaPizzy->nazev. " ". $prisadaPizzy->cena. " Kč</li>";
        }
        echo "</ul>";


        echo "<h3>Celková cena této pizzy $pizza->cena";

        echo "  <form action = 'processRemove.php' method='post'>
                    <input type='hidden' name = 'pizza' value = '". $pizza->id ."'></input>
                    <input class ='remove' type='submit' name='zrus' value = 'Odeber položku z košíku'></button>
                </form>";
        
        echo "</div>";
        

        $celkovaCena += $pizza->cena;
    }
}

else{
    echo "<h3>Zatím jsi nevytvořil žádnou pizzu</h3>";
}


if($vsechny_pizzy != []){
?>


</div>

<div class= "buttonCancel">
    <form method="post">
        <button class="cancel" type="submit" name="zruseni">Zruš celou objednávku</button>
    </form>
</div>




<h3>Celková cena nákupu je <strong><?=$celkovaCena?></strong> Kč</h3>



    <div class="doruceni">
        <h3>Vyplň údaje pro doručení</h3>
        <form action="processKosik.php" method="post">

            <label for="jmeno">Zadejte vaše jméno</label>
            <input type="text" id="jmeno" name="jmeno"> <br>

            <label for="prijmeni">Zadejte vaše příjmení</label>
            <input type="text" id="prijmeni" name="prijmeni"> <br>
            
            <label for="email">Zadejte váší emailovou adresu</label>
            <input type="text" id="email" name="email"> <br>

            <label for="mesto">Zadejte vaše město</label>
            <input type="text" id="mesto" name="mesto"> <br>

            <label for="ulice">Zadejte ulici vašeho bydliště</label>
            <input type="text" id="ulice" name="ulice"> <br>

            <label for="cisloPopisne">Zadejte číslo popisné</label>
            <input type="number" id="cisloPopisne" name="cisloPopisne"> <br>

            <label for="telefon">Zadejte vaše telefoní číslo</label>
            <input type="text" id="telefon" name="telefon"> <br>

            <label for="reset">Resetuj Údaje</label>
            <input type="reset" id="reset" name="reset"> <br>
            
            <label for="potvrd">Potvrď svojí objednávku</label>
            <input type="submit" name="potvrd" value="Potvrdit"> <br>
        </form>
    </div>
<?php }?>    

    
    <a href="index.php" class="btn-back">Odejdi z košíku</a>
</body>
</html>

