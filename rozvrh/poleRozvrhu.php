<?php


class poleRozvrhu{ //objekt pole rozvrhu
    public string $subject;
    public string $class;
    public string $teacher;
    public int $group;
    public int $numberOfGroups;
    public int $lesson;
    public string $day;


    public function __construct($subject,$class,$teacher,$group,$numberOfGroups,$lesson,$day) //jeho konstruktor
    {
        $this->subject = $subject;
        $this->class = $class;
        $this->teacher = $teacher;
        $this->group = $group;
        $this->numberOfGroups = $numberOfGroups;
        $this->lesson = $lesson;
        $this->day = $day;
    }
}