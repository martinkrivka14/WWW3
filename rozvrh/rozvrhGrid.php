<?php
class RozvrhGrid{
    public static function PripavGrid():array{

        $rozvrh = DeserializaceJson::ZapisRozvrh();

        $nazevTridy = $_POST['nazevTridy'] ?? '';
        $grid = [];

        $jmenoUcitele = $_POST['jmenoUcitele'] ?? '';


        foreach($rozvrh as $item):
            // filtr podle třídy
            if ($nazevTridy !== '' && $item->class != $nazevTridy) {
                continue; // přeskočíme, pokud se neshoduje
            }

            // filtr podle učitele
            if ($jmenoUcitele !== '' && $item->teacher != $jmenoUcitele) {
                continue; // přeskočíme, pokud se neshoduje
            }

            // přidání do gridu
            $grid[$item->day][$item->lesson][] = $item;
        endforeach;
         
        return $grid;
    }
}