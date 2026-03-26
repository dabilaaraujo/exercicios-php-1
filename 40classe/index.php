<?php

require_once 'Venda.php';

$venda = new Venda(); //Cria uma nova venda.

$venda->atualizarStatus(StatusVenda::APROVADO); //:: acessa um item fixo do Enum.

echo $venda->getStatus(); //Mostra Aprovado/ Get significa pegar um valor dentro da classe e aqui usou porque normalmente os atributos da classe são private
//Chama o método get