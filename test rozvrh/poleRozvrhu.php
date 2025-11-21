<?php

class PoleRozvrhu{
    public string $subject;
    public string $class;
    public string $teacher;
    public int $group;
    public int $numberOfGroups;
    public int $lesson;
    public string $day;

    public function __construct(array $data = [])
    {
        if(!empty($data)){
            $this->subject = $data['subject'] ?? '';
            $this->class = $data['class'] ?? '';
            $this->teacher = $data['teacher'] ?? '';
            $this->group = intval($data['group'] ?? 0);
            $this->numberOfGroups = intval($data['numberOfGroups'] ?? 1);
            $this->lesson = intval($data['lesson'] ?? 0);
            $this->day = $data['day'] ?? '';
        }
    }

    public function __set($name, $value)
    {
        if(property_exists($this, $name)){
            $this->$name = $value;
        }
    }

    public function __get($name)
    {
        if(property_exists($this, $name)){
            return $this->$name;
        }
        return null;
    }
} 