<?php

require_once 'LoginInterface.php';

class FacebookLogin implements LoginInterface {
    public function autenticar() {
        echo "Redirecionando para o Facebook...";
    }
}