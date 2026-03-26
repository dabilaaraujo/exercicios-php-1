<?php

class Cofre {

    private string $senha;

    public function setSenha(string $novaSenha) {
        if (strlen($novaSenha) <=5) {
            echo "ERRO: Senha muito curta.\n";
            return;
        }

        $this->senha = $novaSenha;
        echo "Senha alterada com sucesso!\n";
    }   

    public function getSenha() {
        return $this->senha;
    }
}