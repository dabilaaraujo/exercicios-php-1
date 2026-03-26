<!DOCTYPE html>
<!-- DOCTYPE = tipo do documento 
Diz ao navegador que é HTML5
FIXO -->

<html lang="pt-br">
<!-- html = estrutura principal da página
lang = idioma
pt-br = português do Brasil (pode mudar)
A estrutura <html> é FIXA -->

<head>
<!-- head = cabeça da página (configurações invisíveis)
FIXO -->

    <meta charset="UTF-8">
    <!-- meta = informação sobre a página
    charset = conjunto de caracteres
    UTF-8 = aceita acentos
    Quase sempre FIXO -->

    <title>Gerador de Cartão</title>
    <!-- title = título da aba
    Pode mudar -->

    <style>
    /* style = parte do CSS (aparência)
       Tudo aqui pode mudar */

        .cartao {
        /* .cartao = classe CSS
        O nome pode mudar, mas deve ser igual no HTML */

            border: 2px dashed #333;
            /* border = borda
            2px = espessura (pode mudar)
            dashed = estilo tracejado (pode ser solid, dotted etc)
            #333 = cor (pode mudar) */

            padding: 20px;
            /* padding = espaço interno
            Pode mudar */

            width: 300px;
            /* width = largura
            Pode mudar */

            background-color: #f9f9f9;
            /* background-color = cor de fundo
            Pode mudar */

            font-family: monospace;
            /* font-family = tipo da fonte
            Pode mudar */

            box-shadow: 5px 5px 10px #aaa;
            /* box-shadow = sombra
            Valores e cor podem mudar */
        }

    </style>

</head>
<!-- head = fecha, é FIXO -->

<body>
<!-- body = corpo da página (parte visível)
FIXO -->

    <h3>Gerador de Cartão</h3>
    <!-- h3 = título
    O texto pode mudar -->

    <form method="POST">
    <!-- form = formulário
    method = método de envio
    POST = envia dados escondidos
    Pode ser GET (aparece na URL)
    A estrutura do form é FIXA, mas valores podem mudar
    Estrutura é FIXA -->

        Nome: <input type="text" name="nome"><br><br>
        <!-- input = campo de entrada
        type="text" = aceita texto (pode mudar)
        name="nome" = nome do campo (deve ser igual no PHP)
        <br> = quebra de linha
        A estrutura é FIXA, mas valores podem mudar -->

        Cargo: <input type="text" name="cargo"><br><br>
        <!-- Mesmo raciocínio acima
        name="cargo" deve ser igual no PHP -->

        Email: <input type="email" name="email"><br><br>
        <!-- type="email" = valida formato de email
        Pode mudar para text
        name deve ser igual no PHP -->

        <button type="submit">Criar Cartão</button>
        <!-- button = botão
        type="submit" = envia formulário
        Texto pode mudar -->

    </form>
    <!-- form = fecha, é FIXO -->

    <br>
    <!-- br = quebra de linha -->
     

    <?php if (isset($_POST['nome'])) {

    echo '<div class="cartao">
            <h2>'. strtoupper($_POST['nome']) .'</h2>
            <p><strong>Cargo:</strong>'. strtoupper($_POST['cargo']) .'</p>
            <p><strong>Contato:</strong>'. strtoupper($_POST['email']) .'</p>
    </div>';

    }
    ?>

<?php if (isset($_POST['nome'])): ?>
<div class="cartao">
<h2><?php echo strtoupper($_POST['nome']); ?></h2>
<p><strong>Cargo:</strong> <?php echo $_POST['cargo']; ?></p>
<p><strong>Contato:</strong> <?php echo $_POST['email']; ?></p>
</div>
<?php endif; ?>

</body>
<!-- body = fecha, é FIXO -->

</html>
<!-- html = fecha, é FIXO -->