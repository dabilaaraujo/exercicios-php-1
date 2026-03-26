<!DOCTYPE html>
<!-- DOCTYPE = tipo do documento
Informa ao navegador que este arquivo usa HTML5. 
SEMPRE deve ser a primeira linha do arquivo. -->

<html lang="pt-br">
<!-- Abre o documento HTML. 
lang="pt-br" indica que o idioma do conteúdo é português do Brasil.
Ajuda acessibilidade e SEO(é ajudar o Google a entender seu site: Diz ao google “Este site está em português”). -->

<head>
    <!-- head = cabeça
    Início do HEAD. Aqui ficam configurações da página.
    Nada que está aqui aparece diretamente na tela. -->

    <meta charset="UTF-8">
    <!-- meta = metadados (dados sobre o site)/ charset = conjunto de caracteres/ UTF-8 = padrão que aceita acentos
    Define o conjunto de caracteres como UTF-8.
    Permite acentos, ç, ã, é, etc.
    SEM isso, textos em português podem quebrar. -->

    <title>Comparador de números</title>
    <!-- Define o título da página.
    É o nome que aparece na aba do navegador.
    NÃO aparece dentro do site. -->

</head>
<!-- Fecha o HEAD.
Tudo que vem depois disso já é conteúdo visível. -->

<body>
<!-- body = corpo da página (parte visível)
FIXO -->

    <h3>Qual número é maior?</h3>
    <!-- h3 = título
    O texto pode mudar -->

    <form method="POST">
    <!-- form = formulário
    method = método de envio
    POST = envia os dados de forma escondida
    Pode ser GET (aparece na URL)
    A estrutura do form é FIXA, mas valores podem mudar -->

        Número A: <input type="number" name="numA">
        <!-- input = campo de entrada
        type="number" = aceita apenas números (pode mudar para text, email etc)
        name="numA" = nome do campo (pode mudar, mas deve ser igual no PHP)
        A estrutura é FIXA, mas valores podem mudar -->

        Número B: <input type="number" name="numB">
        <!-- input = campo de entrada
        type="number" = aceita apenas números
        name="numB" = nome do campo (pode mudar, mas deve ser igual no PHP)
        A estrutura é FIXA, mas valores podem mudar -->

        <button type="submit">Comparar</button>
        <!-- button = botão
        type="submit" = envia o formulário
        O texto pode mudar -->

    </form>
    <!-- form = fecha, é FIXO -->

    <?php
    if (isset($_POST['numA']) && isset($_POST['numB'])) {
        // if = se
        // isset = verifica se existe valor
        // $_POST = dados enviados pelo formulário via POST (nome FIXO do PHP)
        // ['numA'] e ['numB'] = nomes dos campos (devem ser iguais ao name do input)
        // && = E (significa que os DOIS precisam existir)
        // Estrutura do if é FIXA, mas os nomes podem mudar

        $a = $_POST['numA'];
        // $a = variável (pode mudar o nome)
        // $_POST['numA'] = valor digitado no campo Número A
        // = significa atribuição (recebe valor)

        $b = $_POST['numB'];
        // $b = variável (pode mudar o nome)
        // $_POST['numB'] = valor digitado no campo Número B

        echo "<h3>Resultado:</h3>";
        // echo = mostrar na tela
        // <h3> = título
        // O texto pode mudar

        if ($a > $b) {
            // if = se
            // $a > $b = verifica se A é maior que B
            // > = maior que
            // Estrutura FIXA, comparação pode mudar

            echo "O número <strong>$a</strong> é maior que $b.";
            // echo = mostrar na tela
            // <strong> = deixa o texto em negrito
            // $a e $b = valores digitados pelo usuário
            // O texto pode mudar

        } elseif ($b > $a) {
            // elseif = senão se
            // Executa se a primeira condição for falsa
            // $b > $a = verifica se B é maior que A
            // Estrutura FIXA

            echo "O número <strong>$b</strong> é maior que $a.";
            // Mostra que B é maior
            // O texto pode mudar

        } else {
            // else = senão
            // Executa quando nenhuma das condições acima for verdadeira
            // Estrutura FIXA

            echo "Os números são <strong>IGUAIS</strong>.";
            // Mostra que os dois números são iguais
            // O texto pode mudar
        }
    }
    ?>
    <!-- fecha PHP -->

</body>
<!-- body = fecha, é FIXO -->

</html>
<!-- html = fecha, é FIXO -->