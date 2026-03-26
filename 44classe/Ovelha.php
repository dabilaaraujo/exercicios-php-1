<?php

class Ovelha {
    public string $nome;

    public function __clone() {
        $this->nome .= " (Clone)";
    }
}

/* Exercício 44: A Ovelha Dolly (Clonagem)
Contexto (História):
Quando você atribui um objeto a outra variável ($a = $b), o PHP não copia, ele aponta para o
mesmo lugar. Se mudar um, muda o outro.
Para copiar de verdade, usamos clone. Às vezes, ao clonar, queremos mudar algo
automaticamente (ex: limpar o ID ou mudar o nome para "Cópia"). Usamos __clone para isso.
Lista de Requisitos:
1. Crie a classe Ovelha em Ovelha.php com propriedade $nome.
2. Crie o método mágico __clone(). Dentro dele, altere o nome atual concatenando "
(Clone)".
3. No index.php, crie a Ovelha "Dolly". Clone ela para uma variável $dolly2.
4. Mostre o nome das duas para provar que são diferentes.*/