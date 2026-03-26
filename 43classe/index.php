<?php

require_once 'Email.php';
require_once 'Alerta.php';
// Importa as classes necessárias

$email = new Email();
// new → cria um objeto
// Email → implementação concreta do Notificador

$alerta = new Alerta($email);
// new → cria um objeto Alerta
// ($email) → injeta a dependência
// Aqui acontece a INJEÇÃO DE DEPENDÊNCIA

$alerta->enviarAlerta("Sistema fora do ar!");
// ->enviarAlerta → chama o método
// "Sistema fora do ar!" → mensagem enviada