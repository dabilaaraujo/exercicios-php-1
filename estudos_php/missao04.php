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

    <title>Missão 04 - Professor de Tabuada</title>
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
         /* input = campo de digitação */

            padding: 5px;
            /* padding = espaço interno */

            margin: 5px 0;
        }

        button {
            padding: 5px 10px;
            /* padding = espaço interno */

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

        <h3>Professor de Tabuada</h3>

        <form method="POST">
            <!-- form = formulário
            method="POST" = envia dados escondidos -->

            Quero a tabuada do: <input type="number" name="numero" required>
            <!-- type ="number" = aceita números
            name ="numero" deve ser igual no PHP
            required = obrigatório preencher -->

            <br><br>
            <!-- br = quebra de linha -->

            <button type="submit">GERAR</button>
            <!-- button = botão
            type="submit" = envia o formulário
            O texto pode mudar -->

        </form>
        <!-- form = fecha, é FIXO -->

        <?php
        if (isset($_POST['numero'])) {
            // if = se
            // isset = verifica se existe valor
            // $_POST = dados enviados pelo formulário
            // ['numero'] = nome do campo (igual ao input)

            $num = $_POST['numero'];
            // $num = variável (pode mudar o nome)
            // Recebe o número digitado pelo usuário

            echo "<div class='resultado'>";
            // echo = mostrar na tela
            // <div> = abrir divisão

            echo "<strong>Tabuada do $num:</strong><br><br>";
            // strong = texto em negrito
            // <br> = quebra de linha

            echo "<ul>";
            // ul = unordered list = Lista com bolinhas

            for ($i = 1; $i <= 10; $i++) {
                // for = laço de repetição
                // $i = 1 → começa no 1
                // $i <= 10 → vai até 10
                // $i++ → aumenta 1 a cada repetição

                $resultado = $num * $i;
                // $resultado = variável
                // * = multiplicação

                echo "<li>$num x $i = $resultado</li>";
                // li = item da lista
                // Mostra cada linha da tabuada
            }

            echo "</ul>";
            // fecha lista

            echo "</div>";
            // fecha divisão resultado
        }
        ?>
        <!-- Fecha o php -->

    </div>
    <!-- Fecha a div principal -->

</body>
<!-- body = fecha, é FIXO -->

</html>
<!-- html = fecha, é FIXO -->