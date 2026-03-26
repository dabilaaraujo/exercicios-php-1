<!DOCTYPE html>
<!-- DOCTYPE = tipo do documento 
Diz ao navegador que é HTML5
FIXO -->

<html lang="pt-br">
<!-- html = estrutura principal da página
lang = idioma
pt-br = português do Brasil
FIXO -->

<head>
    <!-- head = configurações invisíveis da página
    FIXO -->

    <meta charset="UTF-8">
    <!-- charset = conjunto de caracteres
    UTF-8 = aceita acentos
    Quase sempre FIXO -->

    <title>Missão 09 - Conta do Restaurante</title>
    <!-- title = título da aba do navegador -->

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

            width: 550px;
            /* width = largura */

            margin: 40px auto;
            /* margin = margem externa
            auto = centraliza horizontalmente */

            border: 2px dashed #333;
            /* border = borda
            dashed = pontilhado */

            padding: 20px;
            /* padding = espaço interno */

            background-color: white;
            /* background-color = cor de fundo */
        }

        .resultado {
         /* área onde aparece o resultado */

            margin-top: 20px;
            /* margin-top = margem em cima */

            border-top: 2px dashed #333;
            /* border-top = borda apenas em cima */

            border-bottom: 2px dashed #333;
            /* border-bottom = borda apenas embaixo */

            padding: 15px 0;
            /* padding = espaço interno */
        }

        input, select {
         /* select = caixa de seleção */

            padding: 5px;
            /* padding = espaço interno */

            margin: 5px 0;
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

<body>
<!-- body = parte visível da página
FIXO -->

<div class="caixa">
 <!-- <div> = tag, divisão/bloco -->

    <h3>CONTA DO RESTAURANTE</h3>

    <form method="POST">
        <!-- form = formulário
        method="POST" = envia dados escondidos -->

        Valor do Prato: <input type="number" name="valor" step="0.01" required>
        <!-- type="number" = aceita apenas números
        name="valor" = nome usado no PHP
        step="0.01" = permite casas decimais
        required = obrigatório -->

        <br><br>
        <!-- br = quebra de linha -->

        Qualidade: <select name="gorjeta">
            <!-- select = lista suspensa
            name="gorjeta" = nome usado no PHP -->

            <option value="0">Ruim (0%)</option>
            <!-- option = opção
            value="0" = 0% -->

            <option value="0.10">Bom (10%)</option>
            <!-- value="0.10" = 10% -->

            <option value="0.20">Excelente (20%)</option>
            <!-- value="0.20" = 20% -->

        </select>

        <br><br>
        <!-- br = quebra de linha -->

        <button type="submit">CALCULAR</button>
        <!-- type="submit" = envia formulário -->

    </form>

    <?php
    if (isset($_POST['valor']) && isset($_POST['gorjeta'])) {
        // if = se
        // isset = verifica se existe valor
        // && = E (as duas precisam existir)
        // $_POST = dados enviados pelo formulário

        $valor = $_POST['valor'];
        // variável que recebe valor do prato

        $gorjeta = $_POST['gorjeta'];
        // variável que recebe porcentagem escolhida

        $valor_gorjeta = $valor * $gorjeta;
        // cálculo da gorjeta
        // * = multiplicação

        $total = $valor + $valor_gorjeta;
        // soma valor + gorjeta

        echo "<div class='resultado'>";

        echo "Conta: R$ " . number_format($valor, 2) . "<br>";
        // number_format = formata número
        // 2 = duas casas decimais

        echo "Gorjeta: R$ " . number_format($valor_gorjeta, 2) . "<br>";

        echo "TOTAL: R$ " . number_format($total, 2);

        echo "</div>";
    }
    ?>

</div>

</body>

</html>