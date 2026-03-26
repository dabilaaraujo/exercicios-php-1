<?php

require_once 'Pagamento.php';

class pix extends Pagamento {
    public function executar() {
        echo "\nPagamento via PIX realizado!\n";
    }
}
