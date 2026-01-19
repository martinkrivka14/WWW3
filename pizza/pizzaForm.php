<?php

require_once("zaklad.php");
require_once("pizzaClass.php");

class PizzaForm{

    public static function PripravZaklady() : array {
    $zaklady = [];

    $klasicky = new Zaklad("Klasický", 180);
    array_push($zaklady, $klasicky);

    $syr = new Zaklad("Se sýrem", 210);
    array_push($zaklady, $syr);

    $koreni = new Zaklad("S Kořením", 195);
    array_push($zaklady, $koreni);

    return $zaklady;
    }


    public static function VypisZaklady() : void {

    $seznamZakladu = self::PripravZaklady();

    foreach($seznamZakladu as $zaklad){

        echo "<label for='" . $zaklad->nazev . "'></label>";
        echo "<input type='radio' name='zaklad' value='" . serialize($zaklad) . "'>" . $zaklad->nazev . " - " . $zaklad->cena . " Kč<br>";

    }

    }

    public static function PripravPrisady() : array {

        $prisady = [];

        $bazalka = new Prisada("Bazalka", 10);
        array_push($prisady, $bazalka);

        $extraSyr = new Prisada("Extra sýr", 30);
        array_push($prisady, $extraSyr);

        $cibule = new Prisada("Cibule", 15);
        array_push($prisady, $cibule);

        $olivy = new Prisada("Olivy", 20);
        array_push($prisady, $olivy);

        $ananas = new Prisada("Ananas", 25);
        array_push($prisady, $ananas);

        $slanina = new Prisada("Slanina", 15);
        array_push($prisady, $slanina);

        return $prisady;

    }


    public static function VypisPrisady() : void {

        $seznamPrisad = self::PripravPrisady();

        foreach($seznamPrisad as $prisada){

            echo "<label for='" . $prisada->nazev . "'></label>";
            echo "<input type='checkbox' name='prisada[]' value='" . serialize($prisada) . "'>" . $prisada->nazev . " - " . $prisada->cena . " Kč<br>";

        }

    }


}
