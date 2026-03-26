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

    <title>Missão 02 - A Máquina do Tempo</title>
    <!-- title = título da aba do navegador
    Pode mudar -->

    <style>
        /* style = área de CSS (aparência da página)
        CSS = linguagem de estilo (cores, tamanhos, posição)
        Tudo aqui pode mudar */

        body {
            /* body = corpo da página */
            font-family: monospace;
            /* font-family = tipo da letra
            Pode mudar */

            background-color: #f4f4f4;
            /* background-color = cor de fundo
            Pode mudar */
        }

        .caixa {
            /* .caixa = classe CSS
            O nome pode mudar, mas deve ser igual no HTML */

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
        }

        h3 {
            /* h3 = título */
            text-align: left;
        }

        input {
            /* input = campo de digitação */
            padding: 5px;
            margin: 5px 0;
        }

        button {
            /* button = botão */
            padding: 5px 10px;
            cursor: pointer;
            /* cursor = tipo do ponteiro do mouse
            pointer = mãozinha */
        }

        .resultado {
            /* .resultado = classe CSS */
            margin-top: 20px;
            border-top: 2px dashed #333;
            border-bottom: 2px dashed #333;
            padding: 15px 0;
        }
    </style>

</head>
<!-- head = fecha, é FIXO -->

<body>
    <!-- body = corpo da página (parte visível)
FIXO -->

    <div class="caixa">
        <!-- div = divisão/bloco
        class="caixa" chama a classe CSS criada acima -->

        <h3>Descubra sua idade</h3>

        <form method="POST">
            <!-- form = formulário
            method="POST" = envia dados escondidos
            A estrutura é FIXA, mas valores podem mudar -->

            Ano de Nascimento: <input type="number" name="ano" required>
            <!-- type="number" = aceita apenas números
            name="ano" = nome do campo (DEVE ser igual no PHP)
            required = obrigatório -->

            <br><br>

            <button type="submit">CALCULAR</button>
            <!-- type="submit" = envia o formulário -->

        </form>

        <?php
        if (isset($_POST['ano'])) {
            // if = se
            // isset = verifica se existe valor
            // $_POST = dados enviados pelo formulário
            // ['ano'] = nome do campo (deve ser igual ao input)
            // Estrutura do if é FIXA

            $anoNascimento = $_POST['ano'];
            // $anoNascimento = variável (pode mudar o nome)
            // Recebe o valor digitado no formulário

            $anoAtual = date("Y");
            // date() = função do PHP para pegar data atual
            // "Y" = formato do ano com 4 dígitos (ex: 2026)
            // NÃO é fixo no código, pega automático

            $idade = $anoAtual - $anoNascimento;
            // $idade = variável
            // Faz a conta: Ano Atual - Ano Nascimento
            // Conforme pedido no exercício

            echo "<div class='resultado'>";
            // echo = mostrar na tela
            // <div> = bloco
            // class='resultado' chama a classe CSS

            echo "Estamos em $anoAtual. Você tem (ou fará) $idade anos.";
            // Mostra a frase exatamente como pedido
            // $anoAtual = ano atual automático
            // $idade = resultado da conta

            echo "</div>";
            // Fecha div resultado
        }
        ?>

    </div>
    <!-- fecha div caixa -->

</body>
<!-- body = fecha, é FIXO -->

</html>
<!-- html = fecha, é FIXO -->