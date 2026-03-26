<?php

require_once 'Pai.php';

class Filho extends Pai {
    public function revelar() {
        echo "\nO segredo é: " . $this->segredo . "\n";
    }
}