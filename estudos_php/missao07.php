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
    UTF-8 = aceita acentos -->

    <title>Missão 07 - Designer de Texto</title>
    <!-- title = título da aba do navegador -->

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
            auto = centraliza */

            border: 2px dashed #333;
            /* border = borda */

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
            /* border-top = borda de cima */

            border-bottom: 2px dashed #333;
            /* border-bottom = borda de baixo */

            padding: 15px 0;
            /* padding = espaço interno */
        }

        input {
         /* input = campo de digitação */
            padding: 5px;
            margin: 5px 0;
        }

        button {
            padding: 5px 10px;
            cursor: pointer;
            /* cursor = tipo do cursor pointer = mãozinha */
        }

    </style>

</head>
<!-- head = fecha, é FIXO -->

<body>
<!-- body = corpo da página (parte visível)
FIXO -->

    <div class="caixa">
     <!-- <div> = divisão/bloco -->

        <h3>Designer de Texto</h3>

        <form method="POST">
            <!-- form = formulário
            method="POST" = envia dados escondidos -->

            Tamanho (px): <input type="number" name="tamanho" required>
            <!-- type="number" = aceita números
            name="tamanho" = nome enviado ao PHP
            px = pixels (unidade de tamanho no CSS) -->

            <br><br>
            <!-- br = quebra de linha -->

            Cor: <input type="color" name="cor" required>
            <!-- type="color" = seletor de cor (color picker)
            name="cor" = nome enviado ao PHP -->

            <br><br>
            <!-- br = quebra de linha -->

            Mensagem: <input type="text" name="mensagem" required>
            <!-- type="text" = aceita texto
            name="mensagem" = nome enviado ao PHP -->

            <br><br>
            <!-- br = quebra de linha -->

            <button type="submit">APLICAR ESTILO</button>
            <!-- button = botão
            type="submit" = envia o formulário
            O texto pode mudar -->

        </form>

        <?php
        if (isset($_POST['tamanho']) && isset($_POST['cor']) && isset($_POST['mensagem'])) {
            // isset = verifica se foi enviado, se existe valor
            // && = E (todos precisam existir)

            $tamanho = $_POST['tamanho'];
            // Recebe o tamanho digitado

            $cor = $_POST['cor'];
            // Recebe a cor escolhida

            $mensagem = $_POST['mensagem'];
            // Recebe o texto digitado

            echo "<div class='resultado'>";

            echo "<p style='color: $cor; font-size: " . $tamanho . "px;'>";
            // p = parágrafo
            // style = estilo inline (direto na tag)
            // color = cor do texto
            // font-size = tamanho da fonte
            // . = concatenação (juntar texto com variável)
            // px = unidade de medida obrigatória no CSS

            echo $mensagem;
            // Mostra a mensagem digitada

            echo "</p>";
            // Fecha o parágrafo

            echo "</div>";
            // Fecha a divisão
        }
        ?>

    </div>

</body>

</html>