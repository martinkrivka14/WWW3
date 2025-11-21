<?php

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
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin: 5px 0;
        }
        

        th {
            background-color: black;
            color: white;
            padding: 5px;
            text-align: center;
        }

        td {
            min-width: 80px;
            min-height: 80px;
            padding: 20px;
            text-align: center;
            vertical-align: middle;
        }

        div{
            
            box-shadow: 3px 3px 5px black; 
            padding: 10px;
            justify-content: center;
        }


        body{
            font-size: small;
        }

        nav{
            display: flex;
        }

    </style>
</head>
<body>
    
    <?php 
    $data = DeserializaceJson::ZapisRozvrh();
    $nazvyTrid = [];
    $jmenaUcitelu = [];

    foreach($data as $item):
        $nazvyTrid[] = $item->class;
        $jmenaUcitelu[] = $item->teacher;
    endforeach;

    $nazvyUnikatnichTrid = array_unique($nazvyTrid);
    $jmenaUnikatnichUcitelu = array_unique($jmenaUcitelu);

    $vybranaTrida = $_POST['nazevTridy'] ?? '';
    $vybranyUcitel = $_POST['jmenoUcitele'] ?? '';

    
    ?>
    <h1>Střední odborná škola Pardubice</h1>
    <h2>Rozvrh třídy 3.B</h2> 

    <nav class="selects">
        <form method="post">
            <select name="nazevTridy" onchange="this.form.submit()"> 
                <option value="" <?= $vybranaTrida === '' ? 'selected' : '' ?>>Vyber třídu</option>
                <?php foreach ($nazvyUnikatnichTrid as $trida): ?>
                    <option value="<?= $trida ?>" <?= $vybranaTrida === $trida ? 'selected' : '' ?>>
                        <?= $trida ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <form method="post">
            <select name="jmenoUcitele" onchange="this.form.submit()">
                <option value="" <?= $vybranyUcitel === '' ? 'selected' : '' ?>>Vyber Učitele</option>
                <?php foreach ($jmenaUnikatnichUcitelu as $ucitel): ?>
                    <option value="<?= $ucitel ?>" <?= $vybranyUcitel === $ucitel ? 'selected' : '' ?>>
                        <?= $ucitel ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </nav>



    <?php
    echo Rozvrh::VypisRozvrh(); //volání metody VypisRovrh z třídy RozvrhVypis
    ?>


</body>
</html>