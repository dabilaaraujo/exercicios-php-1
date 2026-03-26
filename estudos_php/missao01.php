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

    <title>O Crachá do Evento</title>
    <!-- title = título da aba do navegador
    Pode mudar -->

    <style>
        /* style = área de CSS (aparência da página)
        CSS = linguagem de estilo (cores, tamanhos, posição)
        Tudo aqui pode mudar */

        body {
            /* body = corpo da página */
            font-family: Arial, sans-serif;
            /* font-family = família da fonte (tipo da letra)
            Pode mudar */

            background-color: #8c87d1;
            /* background-color = cor de fundo
            Pode mudar */
        }

        h2 {
            /* h2 = título nível 2 */
            text-align: center;
            /* text-align = alinhamento do texto
            center = centralizado (pode mudar) */
        }

        form {
            /* form = formulário */
            text-align: center;
            margin-bottom: 20px;
            /* margin-bottom = espaço embaixo
            Pode mudar */
        }

        input {
            /* input = campo de digitação */
            padding: 5px;
            /* padding = espaço interno
            Pode mudar */

            margin: 5px;
            /* margin = espaço externo
            Pode mudar */
        }

        button {
            /* button = botão */
            padding: 8px 15px;
            cursor: pointer;
            /* cursor = tipo do ponteiro do mouse
            pointer = mãozinha
            Pode mudar */
        }

        .cracha {
            /* .cracha = classe CSS
            O nome pode mudar, mas deve ser igual no HTML */

            width: 300px;
            /* width = largura
            Pode mudar */

            margin: 0 auto;
            /* auto = centraliza automaticamente
            Pode mudar */

            border: 3px dashed #333;
            /* borda tracejada */
            /* border = borda
            solid = linha sólida
            Pode mudar */

            border-top: 8px dashed #007BFF;
            /* border-top = borda de cima
            Pode mudar */

            background-color: #ffffff;
            /* background-color = cor de fundo
            Pode mudar */

            text-align: center;
            padding: 20px;

            box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.2);
            /* box-shadow = sombra
            Pode mudar */
        }

        .evento {
            /* .evento = classe CSS */
            font-weight: bold;
            /* font-weight = peso da fonte
            bold = negrito
            Pode mudar */

            margin-bottom: 20px;
            /* espaço externo embaixo do elemento */
        }

        .nome {
            /* .nome = classe CSS */
            font-size: 20px;
            /* font-size = tamanho da fonte
            Pode mudar */

            font-weight: bold;
            margin-top: 10px;
        }

        .empresa {
            /* .empresa = classe CSS */
            color: #555;
            /* color = cor do texto
            Pode mudar */
        }
    </style>

</head>
<!-- head = fecha, é FIXO -->

<body>
    <!-- body = corpo da página (parte visível)
FIXO -->

    <h2>Gerador de Crachá</h2>
    <!-- h2 = título
    O texto pode mudar -->

    <form method="POST">
        <!-- form = formulário
    method = método de envio
    POST = envia dados escondidos
    Pode ser GET (aparece na URL)
    A estrutura do form é FIXA, mas valores podem mudar -->

        Nome: <input type="text" name="nome" required><br><br>
        <!-- input = campo de entrada
        type="text" = aceita texto (pode mudar para email, password etc)
        name="nome" = nome do campo (DEVE ser igual no PHP)
        required = obrigatório
        <br> = quebra de linha
        A estrutura é FIXA, mas valores podem mudar -->

        Empresa: <input type="text" name="empresa" required><br><br>
        <!-- Mesmo raciocínio acima
        name="empresa" deve ser IGUAL no PHP
        Se mudar aqui, tem que mudar no PHP também -->

        <button type="submit">GERAR CRACHÁ</button>
        <!-- button = botão
        type="submit" = envia o formulário
        O texto pode mudar -->

    </form>
    <!-- form = fecha, é FIXO -->

    <br>
    <!-- br = quebra de linha -->

    <?php
    if (isset($_POST['nome']) && isset($_POST['empresa'])) {
        // if = se
        // isset = verifica se existe valor
        // $_POST = dados enviados pelo formulário via POST (nome FIXO do PHP)
        // ['nome'] e ['empresa'] = nomes dos campos (devem ser iguais ao name do input)
        // && = E (as duas condições precisam ser verdadeiras)
        // Estrutura do if é FIXA, mas os nomes podem mudar

        $nome = strtoupper($_POST['nome']);
        // $nome = variável (pode mudar o nome)
        // strtoupper = transforma texto em MAIÚSCULO
        // $_POST['nome'] = valor digitado pelo usuário
        // Estrutura pode mudar, mas $_POST é FIXO

        $empresa = $_POST['empresa'];
        // $empresa = variável (pode mudar o nome)
        // Recebe o valor digitado no campo empresa

        echo "<div class='cracha'>";
        // echo = mostrar na tela
        // <div> = divisão/bloco
        // class='cracha' = chama a classe CSS criada acima
        // O nome da classe deve ser igual ao CSS

        echo "<div class='evento'>EVENTO TECH 2026</div>";
        // Texto pode mudar
        // class='evento' deve existir no CSS

        echo "<div class='nome'>$nome</div>";
        // $nome = variável criada acima
        // Mostra o nome digitado

        echo "<div class='empresa'>$empresa</div>";
        // $empresa = variável criada acima
        // Mostra a empresa digitada

        echo "</div>";
        // Fecha a div principal

    }
    ?>
    <!-- fecha PHP -->

</body>
<!-- body = fecha, é FIXO -->

</html>
<!-- html = fecha, é FIXO -->