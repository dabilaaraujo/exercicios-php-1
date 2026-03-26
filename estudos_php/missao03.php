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

    <title>Missão 03 - Alerta de Temperatura</title>
    <!-- title = título da aba do navegador
    Pode mudar -->

    <?php
    $cor = "white";
    // $cor = variável (pode mudar o nome)
    // Começa com branco como padrão
    // Isso evita erro antes de enviar o formulário

    if (isset($_POST['temperatura'])) {
        // if = se
        // isset = verifica se existe valor
        // $_POST = dados enviados pelo formulário
        // ['temperatura'] = nome do input (deve ser igual no HTML)

        $temp = $_POST['temperatura'];
        // $temp = variável (pode mudar o nome)
        // Recebe o valor digitado pelo usuário

        if ($temp > 25) {
            // Se temperatura for maior que 25

            $cor = "#fc5b5b";
            // background ficará vermelho
        } else {
            // Se for menor ou igual a 25

            $cor = "#add8e6";
            // azul claro
        }
    }
    ?>

    <style>
        /* style = área de CSS (aparência da página)
        CSS = linguagem de estilo */

        body {
            /* body = corpo da página */

            background-color: <?php echo $cor; ?>;
            /* background-color = cor de fundo
            echo = mostra valor da variável
            $cor = variável criada no PHP
            A página inteira muda de cor */

            font-family: monospace;
        }

        .caixa {
            /* .caixa = classe CSS */

            width: 500px;
            /* width = largura
            Pode mudar */
            margin: 40px auto;
            /* auto = centraliza horizontalmente
            Pode mudar */
            border: 2px dashed #333;
            /* border = borda
            dashed = linha pontilhada
            Pode mudar */
            padding: 20px;
            /* padding = espaço interno
            Pode mudar */
            background-color: white;
            /* background-color = cor de fundo
            Pode mudar */
        }

        .resultado {
            margin-top: 20px;
            border-top: 2px dashed #333;
            /* border-top = borda de cima*/
            border-bottom: 2px dashed #333;
            /* border-bottom = borda de baixo*/
            padding: 15px 0;
        }

        input {
            padding: 5px;
            margin: 5px 0;
        }

        button {
            padding: 5px 10px;
            cursor: pointer;
        }
    </style>

</head>
<!-- head = fecha, é FIXO -->

<body>
    <!-- body = corpo da página (parte visível)
FIXO -->

    <div class="caixa">

        <h3>Monitor de Temperatura</h3>

        <form method="POST">
            <!-- form = formulário

            method="POST" = envia dados escondidos -->

            Temperatura:
            <input type="number" name="temperatura" required>
            <!-- type="number" = aceita números
            name="temperatura" deve ser igual no PHP -->

            <br><br>

            <button type="submit">VERIFICAR</button>
            <!-- type="submit" = envia o formulário -->

        </form>

        <?php
        if (isset($_POST['temperatura'])) {
            // if = se
            // isset = verifica se existe valor
            // $_POST = dados enviados pelo formulário
            // ['temperatura'] = nome do campo (deve ser igual ao input)
            // Estrutura do if é FIXA

            echo "<div class='resultado'>";

            echo "Temperatura informada: 0°C <br><br>";
            // Mostra a temperatura digitada
            // $temp = variável que recebeu o valor do input
            // °C = graus Celsius
            // <br> = quebra de linha

            if ($temp > 25) {
                echo "☀️🔥 ALERTA! Temperatura muito alta!";
            } else {
                echo "Está fresquinho! ❄️";
            }

            echo "</div>";
            /*</div> = fechar uma divisão (fechar uma caixa)*/
        }
        ?>

    </div>

</body>
<!-- body = fecha, é FIXO -->

</html>
<!-- html = fecha, é FIXO -->