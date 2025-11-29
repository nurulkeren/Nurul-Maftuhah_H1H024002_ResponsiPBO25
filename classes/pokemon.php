<?php

abstract class Pokemon {
    protected $name;
    protected $type;
    protected $level;
    protected $hp;
    protected $specialMove;

    public function __construct($name, $type, $level, $hp, $specialMove) {
        $this->name = $name;
        $this->type = $type;
        $this->level = $level;
        $this->hp = $hp;
        $this->specialMove = $specialMove;
    }

    abstract public function specialMove();

    public function train($intensity, $trainingType) {
        
        if ($trainingType == "Attack" || $trainingType == "Speed") {
            $this->level += ceil($intensity / 8);
            $this->hp += ceil($intensity / 6);
        } else {
            $this->level += ceil($intensity / 12);
            $this->hp += ceil($intensity / 10);
        }
    }

    public function getData() {
        return [
            "name" => $this->name,
            "type" => $this->type,
            "level" => $this->level,
            "hp" => $this->hp,
            "specialMove" => $this->specialMove
        ];
    }
}
