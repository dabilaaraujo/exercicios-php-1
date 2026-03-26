<!DOCTYPE html>
<!-- DOCTYPE = tipo do documento 
Diz ao navegador que é HTML5
FIXO -->

<html lang="pt-br">
<!-- html = estrutura principal da página
lang = idioma 
pt-br = português do Brasil. O idioma pode mudar
A estrutura <html> é fixa -->

<head>
<!-- head = cabeça da página (configurações invisíveis)
FIXO -->

    <meta charset="UTF-8">
    <!-- meta = informação sobre a página
     charset = conjunto de caracteres
     UTF-8 = aceita acentos
     Quase sempre fixo -->

    <title>Gerador de Tarefas</title>
    <!-- title = título da aba do navegador
     Pode mudar -->

    <style>
    /*style = parte do CSS (aparência)
     Tudo aqui pode mudar*/
    </style>

</head>
<!-- head = fecha, é FIXO -->

<body>
<!-- body = corpo da página (parte visível)
FIXO -->

    <h3>Gerador de Tarefas</h3>
    <!-- h3 = título
    O texto pode mudar -->

    <form method="POST">
    <!-- form = formulário
    method = método de envio
    POST = envia os dados de forma escondida
    Pode ser GET (aparece na URL)
    A estrutura do form é FIXA -->

        Quantas tarefas você tem hoje? <input type="number" name="qtd" min="1" max="50">
        <!-- input = campo de entrada
        type="number" = aceita apenas números (pode mudar para text, email etc)
        name="qtd" = nome do campo (pode mudar, mas deve ser igual no PHP)
        min="1" = número mínimo permitido (pode mudar)
        max="50" = número máximo permitido (pode mudar)
        A estrutura é fixa, mas os valores podem mudar -->

        <button type="submit">Gerar Lista</button>
        <!-- button = botão
        type="submit" = envia o formulário
        O texto pode mudar -->

    </form>

    <ul>
        <!-- ul = unordered list (lista não ordenada)
    Estrutura é FIXA, mas o conteúdo dentro pode mudar -->

        <?php
        if (isset($_POST['qtd'])) {
            // if = se
            // isset = verifica se existe valor
            // $_POST = dados enviados pelo formulário via POST (nome FIXO do PHP)
            // ['qtd'] = nome do campo (tem que ser igual ao name do input)

            $total = (int)$_POST['qtd'];
            // $total = variável (pode mudar o nome)
            // (int) = força ser número inteiro
            // $_POST['qtd'] = valor digitado pelo usuário

            for ($i = 1; $i <= $total; $i++) {
                // Loop(repetição) PHP gerando HTML
                // for = estrutura de repetição (laço)
                // $i = variável contador (pode mudar o nome)
                // $i = 1 = começa no 1 (pode mudar)
                // $i <= $total = repete até chegar no total
                // $i++ = soma +1 a cada repetição

                echo "<li>Tarefa número $i</li>";
                // echo = mostrar na tela
                // <li> = list item (item da lista um embaixo do outro)
                // $i = número atual da repetição
                // O texto pode mudar
            }
        }
        ?>
    </ul> <!-- ul = fecha, é FIXO -->
</body> <!-- body = fecha, é FIXO -->

</html>