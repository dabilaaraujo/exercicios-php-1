<!DOCTYPE html>
<!-- DOCTYPE = tipo do documento 
Diz ao navegador que é HTML5
FIXO -->

<html lang="pt-br">
<!-- html = estrutura principal da página
lang = idioma
pt-br = português do Brasil (pode mudar para en, es etc)
A estrutura <html> é FIXA -->

<head>
<!-- head = cabeça da página (configurações invisíveis)
FIXO -->

    <meta charset="UTF-8">
    <!-- meta = informação sobre a página
    charset = conjunto de caracteres
    UTF-8 = aceita acentos
    Quase sempre FIXO -->

    <title>Sistema de Login</title>
    <!-- title = título da aba do navegador
    Pode mudar -->

</head>
<!-- head = fecha, é FIXO -->

<body>
<!-- body = corpo da página (parte visível)
FIXO -->

    <h3>Sistema de Login</h3>
    <!-- h3 = título
    O texto pode mudar -->

    <form method="POST">
    <!-- form = formulário
    method = método de envio
    POST = envia os dados de forma escondida
    Pode ser GET (aparece na URL)
    A estrutura do form é FIXA, mas valores podem mudar -->

        Senha: <input type="password" name="senha_digitada">
        <!-- input = campo de entrada
        type="password" = esconde o que é digitado (pode mudar para text, email etc)
        name="senha_digitada" = nome do campo (pode mudar, mas deve ser igual no PHP)
        A estrutura é FIXA, mas valores podem mudar -->

        <button type="submit">Entrar</button>
        <!-- button = botão
        type="submit" = envia o formulário
        O texto pode mudar -->

    </form>
    <!-- form = fecha, é FIXO -->

    <?php
    if (isset($_POST['senha_digitada'])) {
    // if = se
    // isset = verifica se existe valor
    // $_POST = dados enviados pelo formulário via POST (nome FIXO do PHP)
    // ['senha_digitada'] = nome do campo (tem que ser igual ao name do input)
    // Estrutura do if é FIXA, mas o nome pode mudar

        $senhaSecreta = "123456";
        // $senhaSecreta = variável (pode mudar o nome)
        // "123456" = senha definida por mim (pode mudar)
        // = significa atribuição (recebe valor)

        if ($_POST['senha_digitada'] === $senhaSecreta) {
        // if = se
        // $_POST['senha_digitada'] = valor digitado pelo usuário
        // === = comparação TOTAL (valor e tipo iguais)
        // $senhaSecreta = variável criada acima
        // Estrutura do if é FIXA, mas valores podem mudar

            echo "<h3 style='color:blue'>Acesso Permitido! Painel aberto.</h3>";
            // echo = mostrar na tela
            // <h3> = título
            // style='color:blue' = muda a cor do texto (pode mudar a cor)
            // O texto pode mudar

        } else {
        // else = senão
        // Executa quando a condição acima for falsa
        // Estrutura FIXA

            echo "<h3 style='color:red'>Senha Incorreta. Tente novamente.</h3>";
            // echo = mostrar na tela
            // style='color:red' = muda a cor para vermelho (pode mudar)
            // O texto pode mudar
        }

    }
    ?>
    <!-- fecha PHP -->

</body>
<!-- body = fecha, é FIXO -->

</html>
<!-- html = fecha, é FIXO -->