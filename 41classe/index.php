<?php

require_once 'UsuarioDTO.php';
/*require_once → importa o arquivo UsuarioDTO.php
once → garante que o arquivo será carregado apenas uma vez
Sem isso, a classe UsuarioDTO não existiria aqui
*/

$usuario = new UsuarioDTO(10);
// new → cria um novo objeto
// UsuarioDTO → classe usada como molde
// (10) → valor passado para o construtor
// Esse 10 será atribuído ao readonly $id

echo $usuario->id;
// echo → imprime algo na tela
// $usuario → objeto criado
// ->id → acessa a propriedade pública id
// Resultado na tela: 10

// $usuario->id = 20;
// ❌ ESTA LINHA DARÁ ERRO SE FOR DESCOMENTADA
// Motivo: a propriedade é readonly
// readonly significa que o valor NÃO pode ser alterado depois de definido