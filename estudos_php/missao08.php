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
    <!-- head = cabeça da página (configurações invisíveis)
    FIXO -->

    <meta charset="UTF-8">
    <!-- charset = conjunto de caracteres
    UTF-8 = aceita acentos
    Quase sempre FIXO -->

    <title>Missão 08 - Porta Secreta</title>
    <!-- title = título da aba -->

    <style>
        /* CSS = linguagem de estilo (aparência) */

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
            /* border = borda
            dashed = linha pontilhada */

            padding: 20px;
            /* padding = espaço interno */

            background-color: white;
            /* background-color = cor de fundo */
        }

        .sucesso {
         /* área onde aparece o resultado */

            margin-top: 20px;
            /* margin-top = margem em cima */

            padding: 10px;
            /* padding = espaço interno */

            border: 2px solid green;
            /* border = borda */

            color: green;

            font-weight: bold;
            /* font-weight = espessura da letra
            bold = negrito */
        }

        .erro {
         /* área onde aparece o resultado */

            margin-top: 20px;
            padding: 10px;
            border: 2px solid red;
            color: red;
            font-weight: bold;
        }

        input {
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

    <h3>PORTA SECRETA</h3>

    <form method="POST">
        <!-- form = formulário
        method="POST" = envia dados escondidos -->

        Senha VIP: <input type="password" name="senha" required>
        <!-- type="password" = esconde o que a pessoa digita
        name="senha" = nome usado no PHP
        required = obrigatório -->

        <br><br>
        <!-- br = quebra de linha -->

        <button type="submit">ENTRAR</button>
        <!-- button = botão
        type="submit" = envia o formulário
        O texto pode mudar -->

    </form>

    <?php
    if (isset($_POST['senha'])) {
     // isset = verifica se foi enviado

        $senha = $_POST['senha'];
        // variável que recebe a senha digitada

        if ($senha === "admin") {
         // === = estritamente igual (igual valor e tipo)

            echo "<div class='sucesso'>";
            echo "🔓 Acesso Permitido. Bem-vindo!";
            echo "</div>";
        } 

        else {
            echo "<div class='erro'>";
            echo "🚫 Intruso Detectado!";
            echo "</div>";
        }
    }
    ?>

</div>

</body>

</html>