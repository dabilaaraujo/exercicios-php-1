<?php

Class ConfigBanco {
    public const TIPO_BANCO = "MySQL";
    public const MAX_CONEXOES = 100;
}


//Exercício 36: Configurações do Banco (Constantes = Não muda o valor, Depois de definidos, não podem ser alterados)
//Contexto (História): As configurações de conexão com o banco de dados (como o tipo do banco e o número
//máximo de conexões) não mudam durante a execução e são iguais para todas as instâncias. Não faz sentido usar variáveis comuns. Devemos usar Constantes de Classe.
//Lista de Requisitos:
//1. Crie o arquivo ConfigBanco.php.
//2. Defina a classe ConfigBanco.
//3. Crie uma constante pública TIPO_BANCO com valor "MySQL".
//4. Crie uma constante pública MAX_CONEXOES com valor 100.
//5. No arquivo index.php, exiba esses valores sem criar um objeto (new ConfigBanco),
//acessando diretamente pela classe
