<?php
class Zaklad{

    public string $nazev;
    public int $cena;

    public function __construct(string $nazev, int $cena)
    {
       $this->nazev = $nazev;
       $this->cena = $cena;
    }

}