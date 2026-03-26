<?php

require_once 'Aluno.php'; 

$aluno = new Aluno("Carlos Silva");

echo "Aluno matriculado: " . $aluno->nome;