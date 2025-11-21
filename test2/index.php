<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <form action="process.php" method="post">
        <div class="row">
            <label for="inputJmeno">Jméno</label>
            <input type="text" name="jmeno" id="inputJmeno" placeholder="Zadej jméno">
        </div>
        <div class="row">
            <label for="inputHeslo">Heslo</label>
            <input type="password" name="heslo" id="inputHeslo" placeholder="Zadej heslo">
        </div>
        <div class="row">
            <label for="inputHeslo2">Heslo Znovu</label>
            <input type="password" name="heslokontrola" id="inputHeslo2" placeholder="Pro kontrolu zadej heslo znovu">
        </div>
        <div class="row">
            <input type="checkbox" name="souhlas" id="checkSouhlas" value="ano">
            <label for="checkSouhlas">Souhlasím s podmínkami</label>
        </div>

        <div class="row">
            <button type="submit">Odeslat</button>
        </div>
    </form>
</body>
</html>