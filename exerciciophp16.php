<?php

class Cachorro {
    public string $nome;
    public function latir() {
        
        echo "O $this->nome diz: Au Au!";
    }
}

$cachorro = new Cachorro();
$cachorro->nome = "Rex";
$cachorro->latir();

?>