<?php

class SqlBuilder {
    private string $query = ''; //private=só a propria classe pode acessar/ = ' ' =começa vazio/ $query= onde guardamos o SQL

    public function select(string $tabela): self //self= a própria classe, retorna ao objeto
    {
        $this->query = "SELECT * FROM $tabela";
        return $this;
    }

    public function where(string $condicao): self
    {
        $this->query .= " WHERE $condicao";
        return $this;
    }

    public function getQuery(): string
    {
        return $this->query;
    }
}

//Exercício 39: O MonSqlBuildertador de SQL (Interface Fluente)
//Contexto (História):
//Frameworks modernos permitem encadear métodos para escrever código como se fosse uma
//frase. Ex: $sql->select()->from()->where(). Isso se chama "Interface Fluente". O segredo é
//sempre retornar o próprio objeto (return $this) no final de cada método.
//Lista de Requisitos:
//1. Crie a classe  em SqlBuilder.php.
//2. Adicione uma propriedade privada $query (string).
//3. Crie o método select(string $tabela). Ele define o texto "SELECT * FROM $tabela" e
//retorna self (o próprio objeto).
//4. Crie o método where(string $condicao). Ele concatena " WHERE $condicao" e retorna
//self.
//5. Crie o método getQuery() que retorna a string final.
//6. No index.php, chame os métodos em uma única linha (encadeados).