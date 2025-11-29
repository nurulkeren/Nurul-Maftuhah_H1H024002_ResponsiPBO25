<?php
require_once "Pokemon.php";

class FlyingPokemon extends Pokemon {

    public function __construct() {
        parent::__construct(
            "Spearow",
            "Flying",
            5,
            40,
            "Aerial Ace"
        );
    }

    public function specialMove() {
        return "Spearow menggunakan <b>Aerial Ace</b>! Serangan cepat yang tidak pernah meleset.";
    }
}
