<!DOCTYPE html>
<!-- DOCTYPE = tipo do documento 
Diz ao navegador que é HTML5
FIXO -->

<html lang="pt-br">
<!-- html = estrutura principal da página
lang = idioma
pt-br = português do Brasil 
A estrutura <html> é FIXA -->

<head>
    <!-- head = cabeça da página (configurações invisíveis)
    FIXO -->

    <meta charset="UTF-8">
    <!-- meta = informação sobre a página
    charset = conjunto de caracteres
    UTF-8 = aceita acentos
    Quase sempre FIXO -->

    <title>Missão 05 - Classificador de IMC</title>
    <!-- title = título da aba do navegador
    Pode mudar -->

    <style>
        /* style = área de CSS (aparência da página)
        CSS = linguagem de estilo */

        body {
            /* body = corpo da página */

            font-family: monospace;
            /* font-family = família da fonte (tipo da letra) */

            background-color: #f4f4f4;
            /* background-color = cor de fundo */
        }

        .caixa {
            /* .caixa = classe CSS */

            width: 500px;
            /* width = largura */

            margin: 40px auto;
            /* margin = margem externa
            auto = centraliza horizontalmente */

            border: 2px dashed #333;
            /* border = borda
            dashed = linha pontilhada */

            padding: 20px;
            /* padding = espaço interno */

            background-color: white;
            /* background-color = cor de fundo */
        }

        .resultado {
            margin-top: 20px;
            /* margin-top = margem em cima */

            border-top: 2px dashed #333;
            /* border-top = borda de cima */

            border-bottom: 2px dashed #333;
            /* border-bottom = borda de baixo */

            padding: 15px 0;
            /* padding = espaço interno */
        }

        input {
            padding: 5px;
            margin: 5px 0;
        }

        button {
            padding: 5px 10px;
            cursor: pointer;
            /* cursor = tipo do cursor
            pointer = mãozinha */
        }

    </style>

</head>
<!-- head = fecha, é FIXO -->

<body>
    <!-- body = corpo da página (parte visível)
    FIXO -->

    <div class="caixa">
     <!-- <div> = divisão/bloco -->

        <h3>Classificador de IMC</h3>

        <form method="POST">
            <!-- form = formulário
            method="POST" = envia dados escondidos -->

            Peso (kg):
            <input type="number" name="peso" step="0.01" required>
            <!-- type="number" = aceita números
            name="peso" = nome do campo (igual no PHP)
            step="0.01" = permite casas decimais
            required = obrigatório preencher -->

            <br><br>

            Altura (m):
            <input type="number" name="altura" step="0.01" required>
            <!-- step="0.01" = permite número com ponto (ex: 1.75) -->

            <br><br>

            <button type="submit">CALCULAR IMC</button>
            <!-- type="submit" = envia o formulário -->

        </form>

        <?php
        if (isset($_POST['peso']) && isset($_POST['altura'])) {
            // if = se
            // isset = verifica se existe valor
            // && = E (as duas condições precisam ser verdadeiras)
            // $_POST = dados enviados pelo formulário

            $peso = $_POST['peso'];
            // $peso = variável
            // Recebe o peso digitado

            $altura = $_POST['altura'];
            // $altura = variável
            // Recebe a altura digitada

            $imc = $peso / ($altura * $altura);
            // $imc = variável
            // / = divisão
            // * = multiplicação
            // Fórmula: peso dividido por (altura vezes altura)

            echo "<div class='resultado'>";

            echo "Seu IMC é: " . number_format($imc, 2) . "<br><br>";
            // number_format = formata número
            // 2 = duas casas decimais
            // . = concatenação (juntar textos)
            // <br> = quebra de linha

            if ($imc < 18.5) {
                // Se IMC menor que 18.5

                echo "Situação: Magreza";
            } 

            elseif ($imc >= 18.5 && $imc <= 24.9) {
                // elseif = senão se
                // >= = maior ou igual
                // <= = menor ou igual

                echo "Situação: Peso Normal";
            } 
            
            else {
                // Se for maior que 24.9

                echo "Situação: Sobrepeso";
            }

            echo "</div>";
            // fecha divisão
        }
        ?>

    </div>

</body>
<!-- body = fecha, é FIXO -->

</html>
<!-- html = fecha, é FIXO -->