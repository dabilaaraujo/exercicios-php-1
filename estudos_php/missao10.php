<!DOCTYPE html>
<!-- DOCTYPE = tipo do documento
Diz ao navegador que é HTML5
FIXO -->

<html lang="pt-br">
<!-- html = estrutura principal da página
lang = idioma da página
pt-br = português do Brasil
A estrutura <html> é FIXA -->

<head>
    <!-- head = cabeça da página
    Parte invisível (configurações)
    FIXO -->

    <meta charset="UTF-8">
    <!-- meta = informação sobre a página
    charset = conjunto de caracteres
    UTF-8 = aceita acentos
    Quase sempre FIXO -->

    <title>Missão 10 - Cupom Fiscal</title>
    <!-- title = título da aba do navegador
    Pode mudar -->

    <style>
     /* CSS = linguagem de estilo (aparência) */

        body {
         /* body = corpo da página */

            font-family: monospace;
            /* font-family = tipo da fonte */

            background-color: #f4f4f4;
            /* background-color = cor de fundo */
        }

        .caixa {
         /* .caixa = classe CSS */

            width: 600px;
            /* width = largura */

            margin: 40px auto;
            /* margin = margem externa
            40px = margem em cima e embaixo
            auto = centraliza horizontalmente */

            border: 2px dashed #333;
            /* border = borda
            2px = espessura
            dashed = pontilhado
            #333 = cor */

            padding: 20px;
            /* padding = espaço interno */

            background-color: white;
            /* background-color = cor de fundo */
        }

        .cupom {
         /* .cupom = área do recibo */

            margin-top: 20px;
            /* margin-top = margem superior */

            background-color: #fff9c4;
            /* background-color = cor de fundo */

            border: 2px dashed #999;
            /* border = borda
            2px = espessura
            dashed = pontilhado
            #999 = cor */

            padding: 15px;
            /* padding = espaço interno */
        }

        input {
            padding: 5px;
            /* padding = espaço interno */

            margin: 5px 0;
            /* margin = margem externa
            5px = margem em cima e embaixo */
        }

        button {
            padding: 5px 10px;
            /* padding = espaço interno */

            cursor: pointer;
            /* cursor = tipo do cursor
            pointer = mãozinha */
        }

    </style>

</head>
<!-- head fecha aqui (FIXO) -->

<body>
<!-- body = parte visível da página
FIXO -->

<div class="caixa">
 <!-- <div> = tag, divisão/bloco -->

    <h3>CUPOM FISCAL</h3>

    <form method="POST">
        <!-- form = formulário
        method="POST" = envia dados escondidos -->

        Produto: <input type="text" name="produto" required>
        <!-- type="text" = aceita texto
        name="produto" = nome usado no PHP
        required = obrigatório -->

        <br><br>
        <!-- br = quebra de linha -->

        Preço: <input type="number" name="preco" step="0.01" required>
        <!-- type="number" = aceita número
        step="0.01" = permite decimal
        name="preco" = usado no PHP -->

        <br><br>
        <!-- br = quebra de linha -->

        Quantidade: <input type="number" name="qtd" required>
        <!-- name="qtd" = nome usado no PHP -->

        <br><br>
        <!-- br = quebra de linha -->

        <button type="submit">EMITIR RECIBO</button>
        <!-- type="submit" = envia formulário -->

    </form>

    <?php
    date_default_timezone_set("America/Sao_Paulo");
    // date_default_timezone_set = define fuso horário

    if (isset($_POST['produto']) && isset($_POST['preco']) && isset($_POST['qtd'])) {
        // if = se
        // isset = verifica se existe valor
        // && = E (todas precisam existir)
        // $_POST = dados enviados pelo formulário

        $produto = $_POST['produto'];
        // variável que recebe nome do produto

        $preco = $_POST['preco'];
        // variável que recebe preço

        $qtd = $_POST['qtd'];
        // variável que recebe quantidade

        $total = $preco * $qtd;
        // cálculo do total
        // * = multiplicação

        echo "<div class='cupom'>";
        // echo = mostrar na tela

        echo "<strong>MERCADINHO PHP</strong><br>";
        // strong = negrito
        // <br> = quebra de linha

        echo "Data: " . date("d/m/Y H:i") . "<br>";
        // date = pega data atual
        // d = dia
        // m = mês
        // Y = ano
        // H = hora
        // i = minuto
        // . = concatenação

        echo "--------------------------------<br>";

        echo "Item: " . strtoupper($produto) . "<br>";
        // strtoupper = transforma texto em maiúsculo

        echo "Qtd: " . $qtd . " x R$ " . number_format($preco, 2) . "<br>";
        // number_format = formata número
        // 2 = duas casas decimais

        echo "--------------------------------<br>";

        echo "TOTAL: R$ " . number_format($total, 2) . "<br><br>";

        echo "Obrigado pela preferência!";

        echo "</div>";
        // fecha a div do cupom 
    }
    ?>

</div>
<!-- fecha a div da caixa -->

</body>
<!-- body fecha (FIXO) -->

</html>
<!-- html fecha (FIXO) -->