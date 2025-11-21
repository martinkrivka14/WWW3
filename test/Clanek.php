<?php
class Clanek extends Item{
    private static int $lastId = 100;
    private string $titulek, $obsah;

    public function __construct(int $id = 0)
    {
        $this->titulek = "Nenastaveno";
        $this->obsah = "Nebylo nic napsáno";
        if($id > 0)
            $this->id = $id;
        else
            $this->id = ++self::$lastId;
    }

    public function __get($name)
    {
        parent::__get($name);
        if(!array_key_exists($name, get_class_vars(__CLASS__))){
            throw new Exception("Klíč {$name} tady neexistuje");
        }
        return $this->$name;
    }

    public function __set($name, $value)
    {
        if(!array_key_exists($name, get_class_vars(__CLASS__))){
            throw new Exception("Klíč {$name} tady neexistuje");
        }


        if(in_array($name, ["id", "autor"])){
            throw new Exception("vlastnost {$name} je jenom pro čtení");
        }

        $this->$name = $value;
    }

    /*Iterator
    function rewind(): void
    {
        
    }

    function next(): void
    {
        
    }

    function valid(): bool
    {
        
    }

    function key(): mixed
    {
        
    }

    function current(): mixed
    {
        
    }*/


}