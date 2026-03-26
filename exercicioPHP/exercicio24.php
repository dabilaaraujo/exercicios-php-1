<?php

$logs = [
    "INFO: Produto sem estoque",
    "ERROR: Falha na conexão com Banco de Dados",
    "INFO: Somente na cor azul",
    "ERROR: Timeout no pagamento\n"
];

echo "\n--- RELATÓRIO DE ERROS ---\n\n";

$apenasErros = array_filter($logs, function($linha) {
    return str_contains($linha, "ERROR");
});

foreach ($apenasErros as $erro) {
    print_r($apenasErros);
}

?>