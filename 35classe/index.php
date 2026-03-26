<?php
require_once 'EmailEnvio.php';
require_once 'SmsEnvio.php';

use App\Email\Envio as EmailEnvio;
use App\Sms\Envio as SmsEnvio;
$e = new EmailEnvio();
$s = new SmsEnvio();
echo $e->enviar() . "\n";
echo $s->enviar();