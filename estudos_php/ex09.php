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

    <title>O cardápio</title> 
    <!-- Define o título da página.
    É o nome que aparece na aba do navegador.
    NÃO aparece dentro do site. -->

</head> 
<!-- Fecha o HEAD.
Tudo que vem depois disso já é conteúdo visível. -->

<body>
<!-- body = corpo da página (parte visível)
FIXO -->

    <h3>Lanchonete PHP</h3>
    <!-- h3 = título
    O texto pode mudar -->

    <form method="POST">
    <!-- form = formulário
    method = método de envio
    POST = envia os dados de forma escondida
    Pode ser GET (aparece na URL)
    Estrutura FIXA, valores podem mudar -->

        Escolha seu lanche: 
        
        <select name="lanche">
        <!-- select = lista suspensa (caixinha de opções)
        name="lanche" = nome do campo (pode mudar, mas deve ser igual no PHP)
        Estrutura FIXA, nome pode mudar -->

            <option value="x-burguer">X-Burguer</option>
            <!-- option = opção da lista
            value="x-burguer" = valor enviado para o PHP (pode mudar)
            X-Burguer = texto que aparece para o usuário (pode mudar)
            Estrutura FIXA -->

            <option value="x-salada">X-Salada</option>
            <!-- Outra opção
            value pode mudar
            Texto pode mudar -->

            <option value="x-bacon">X-Bacon</option>
            <!-- Outra opção
            value pode mudar
            Texto pode mudar -->

        </select>
        <!-- select = fecha, é FIXO -->

        <button type="submit">Ver Preço</button>
        <!-- button = botão
        type="submit" = envia o formulário
        Texto pode mudar -->

    </form>
    <!-- form = fecha, é FIXO -->

    <?php
    if (isset($_POST['lanche'])) {
    // if = se
    // isset = verifica se existe valor
    // $_POST = dados enviados via POST (nome FIXO do PHP)
    // ['lanche'] = nome do campo (deve ser igual ao name do select)
    // Estrutura FIXA, nome pode mudar

        $lanche = $_POST['lanche'];
        // $lanche = variável (pode mudar o nome)
        // Recebe o valor escolhido na lista

        $preco = 0;
        // $preco = variável (pode mudar o nome)
        // 0 = valor inicial
        // = significa atribuição (recebe valor)

        switch ($lanche) {
        // switch (trocar) = estrutura de decisão múltipla
        // Analisa o valor da variável $lanche
        // Estrutura FIXA

            case 'x-burguer':
            // case = caso
            // 'x-burguer' = valor que será comparado (deve ser igual ao value do option)
            // Pode mudar

                $preco = 25.00;
                // Define o preço
                // Valor pode mudar

                break;
                // break (quebrar) = para a execução do switch
                // FIXO (sempre precisa para não continuar nos próximos casos)

            case 'x-salada':
                $preco = 28.50;
                break;

            case 'x-bacon':
                $preco = 32.00;
                break;
        }

        echo "<h4>Você escolheu: $lanche</h4>";
        // echo = mostrar na tela
        // <h4> = título menor
        // $lanche = mostra o que o usuário escolheu
        // Texto pode mudar

        echo "<h1>Preço: R$ " . number_format($preco, 2, ',', '.') . "</h1>";
        // echo = mostrar na tela
        // number_format = função do PHP para formatar números
        // $preco = valor que será formatado
        // 2 = duas casas decimais
        // ',' = separador decimal (vírgula)
        // '.' = separador de milhar (ponto)
        // A função é FIXA, mas valores podem mudar

    }
    ?>
    <!-- fecha PHP -->

</body>
<!-- body = fecha, é FIXO -->

</html>
<!-- html = fecha, é FIXO -->