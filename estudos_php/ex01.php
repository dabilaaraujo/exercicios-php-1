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

    <title>Exercício 01</title>
    <!-- title = título da aba do navegador
     Pode mudar -->

    <style>
     /* style = parte do CSS (aparência)
     Tudo aqui pode mudar */

        body {
            font-family: Arial, sans-serif;
            /* body = corpo
            font-family = tipo da fonte
            Pode mudar */

            padding: 20px;
            /* padding = espaço interno
            Pode mudar */
        }

        .caixa {
          /* .caixa = classe CSS
          Nome pode mudar */

            background-color: #d1ecf1;
            /* background-color = cor de fundo
            Pode mudar */

            color: #0c5460;
            /* color = cor do texto
            Pode mudar */

            padding: 15px;
            /* espaço interno
            Pode mudar */

            border: 1px solid #bee5eb;
            /* border = borda
            Pode mudar */

            border-radius: 5px;
            /* border-radius = cantos arredondados
            Pode mudar */

            margin-top: 15px;
            /* margem acima
            Pode mudar */
        }
    </style>
</head>

<body>
<!-- body = corpo da página (parte visível)
FIXO -->

    <h2>Digite seu nome</h2>
     <!-- h2 = título menor
     Texto pode mudar -->

    <form method="POST">
     <!-- form = formulário
     method = método de envio
     POST = envia dados de forma escondida
     Pode ser GET(é uma superglobal do PHP, ela pega os dados que vieram pela URL, 
     serve para buscar informações, fazer pesquisas, filtrar produtos)
     Estrutura é fixa -->

        <input type="text" name="usuario" placeholder="Seu nome aqui" required>
          <!-- 
          placeholder = espaço reservado
          required = obrigatório
          input = campo de entrada
          type="text" = tipo texto (pode mudar para email, numero, etc)
          Pode mudar o tipo

          name ="usuario" = nome do campo
          Se mudar aqui, precisa mudar no PHP também
          Pode mudar

          placeholder = texto dentro do campo
          Pode mudar

          required = obrigatório preencher
          Pode remover -->

        <button type="submit">Enviar</button>
          <!-- button = botão
          type(tipo)="submit(enviar)" = envia o formulário
          Texto pode mudar -->

    </form>

    <?php
    // início do PHP
    // FIXO

    if (isset($_POST['usuario'])) {
        // if = condição (SE)
        // isset = verifica se existe
        // $_POST = pega dados enviados pelo formulário
        // 'usuario' precisa ser igual ao name do input
        // Pode mudar o nome, mas precisa ser igual ao input

        $nome = $_POST['usuario'];
        // $nome = variável (pode ter qualquer nome)
        // Pode mudar

        echo "<div class='caixa'>Olá, <strong>$nome</strong>! Seja bem-vindo(a).</div>";
        // echo = mostrar na tela
        // div = divisão/caixa
        // class='caixa' = usa o estilo criado no CSS
        // Texto pode mudar
    }

    ?> 

</body> 
<!-- Fecha o BODY.
Depois disso não pode ter conteúdo visível. -->

</html> 
<!-- Fecha o documento HTML.
Esta linha encerra o arquivo. -->
