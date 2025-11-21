<?php
//require_once("Item.php");
class Clanky{
    public static function generujClanky(int $pocet) : array{
        $data = json_decode(file_get_contents("posts.json"));

        return array_map(function($item) {
            $clanek = new Clanek();
            $clanek->titulek = $item->title;
            $clanek->obsah = $item->content;
            return $clanek;
        }, array_slice($data, 0, $pocet));
    }
}


