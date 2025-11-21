<?php

class DeserializaceJson{
    

    public static function ZapisRozvrh() : array{
        $data = json_decode(file_get_contents(__DIR__."/hodiny.json")); // pomoc od ai __DIR__ najde cestu az po soubor a v tom souboru pak najde json pod nazvem hodiny

        $pole = []; //pole pro vsechny deserializovane hodiny

        foreach($data as $hodina) { // ziskana data pak projede a pro kazdy zaznam a vytvoří objekt poleRozvrhu

                $item = new poleRozvrhu(
                $hodina->subject,
                $hodina->class,
                $hodina->teacher,
                (int)$hodina->group,
                (int)$hodina->numberOfGroups,
                (int)$hodina->lesson,
                $hodina->day);

                array_push($pole, $item); // prida objekt do pole
        }
        return $pole; // vrati pole tech vytvorenych objektu
    }

}