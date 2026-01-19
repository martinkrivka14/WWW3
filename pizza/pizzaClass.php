<?php
class pizzaClass{

    public int $id;
    public int $cena;
    public string $zaklad; 
    public array $prisady;

    public function __construct(int $id,int $cena, string $zaklad, array $prisady)
    {
        $this->id = $id;
        $this->cena = $cena;
        $this->zaklad = $zaklad;
        $this->prisady = $prisady;
    }



}
?>