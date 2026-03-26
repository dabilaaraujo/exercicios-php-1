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

    <title>Missão 06 - Seletor de Skins</title>
    <!-- title = título da aba do navegador -->

    <?php
    $cor = "white";
    $mensagem = "";
    $icone = "";
    // Variáveis criadas antes
    // Evita erro antes de enviar o formulário

    if (isset($_POST['personagem'])) {
        // if = se
        // isset = verifica se existe valor
        // $_POST = dados enviados pelo formulário

        $personagem = $_POST['personagem'];
        // $personagem = variável
        // Recebe o value escolhido no select

        switch ($personagem) {
            // switch = estrutura de escolha
            // Verifica vários casos

            case "mago":
                // case = caso

                $cor = "#ffae00";
                $mensagem = "Você domina os elementos!";
                $icone = "🔥";
                break;
                // break = parar o switch

            case "guerreiro":

                $cor = "#c0392b";
                $mensagem = "Força e honra!";
                $icone = "⚔️";
                break;

            case "arqueiro":

                $cor = "#27ae60";
                $mensagem = "Precisão é tudo!";
                $icone = "🏹";
                break;

            default:
                // default = padrão (caso nenhum seja escolhido)

                $mensagem = "Escolha um personagem!";
        }
    }
    ?>

    <style>
        body {
            font-family: monospace;
            background-color: #f4f4f4;
        }

        .caixa {
            width: 500px;
            margin: 40px auto;
            border: 2px dashed #333;
            padding: 20px;
            background-color: <?php echo $cor; ?>;
            /* background-color = cor de fundo
            echo = mostrar valor do PHP */
        }

        .resultado {
            margin-top: 20px;
            border-top: 2px dashed #333;
            border-bottom: 2px dashed #333;
            padding: 15px 0;
        }

        select {
            padding: 5px;
            margin: 5px 0;
        }

        button {
            padding: 5px 10px;
            cursor: pointer;
        }
    </style>

</head>

<body>

    <div class="caixa">

        <h3>Seletor de Skins</h3>

        <form method="POST">
            <!-- form = formulário -->

            Escolha seu herói:

            <select name="personagem" required>
                <!-- select = lista suspensa (dropdown)
                name = nome enviado ao PHP -->

                <option value="">Selecione</option>
                <!-- option = opção da lista
                value = valor que o PHP recebe -->

                <option value="mago">Mago</option>
                <option value="guerreiro">Guerreiro</option>
                <option value="arqueiro">Arqueiro</option>

            </select>

            <br><br>

            <button type="submit">CRIAR PERSONAGEM</button>

        </form>

        <?php
        if (isset($_POST['personagem'])) {

            echo "<div class='resultado'>";

            echo "<h2>$icone</h2>";
            // Mostra o emoji

            echo $mensagem;
            // Mostra a mensagem personalizada

            echo "</div>";
        }
        ?>

    </div>

</body>

</html>