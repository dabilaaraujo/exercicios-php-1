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

    <title>Verificação de Idade</title>
    <!-- title = título da aba do navegador
     Pode mudar -->

    <style>
        /* style = parte do CSS (aparência)
     Tudo aqui pode mudar */
        .msg {
            padding: 10px;
            /*padding = preenchimento*/
            color: white;
            font-weight: bold;
            /*font-weight = peso da fonte*/
            width: 200px;
            /*width= largura*/
            text-align: center;
            /*text-align = alinhamento de texto*/
        }

        .aprovado {
            background-color: green;
            /*background = fundo*/
        }

        .reprovado {
            background-color: red;
            /*background = fundo*/
        }
    </style>
</head>

<body>
    <!-- body = corpo da página (parte visível)
FIXO -->

    <h3>Verificação de Idade</h3>
    <!-- h3 = título 
     Texto pode mudar -->

    <form method="POST">
    <!-- form = formulário
     method = método de envio
     POST = envia dados de forma escondida
     Pode ser GET(é uma superglobal do PHP, ela pega os dados que vieram pela URL, 
     serve para buscar informações, fazer pesquisas, filtrar produtos)
     Estrutura é fixa -->

        Digite sua idade: <input type="number" name="idade" required>
        <!-- input = campo de entrada
        required = obrigatório
        type="text" = tipo texto (pode mudar para email, numero, etc)
        Pode mudar o tipo-->

        <button type="submit">Verificar</button>
        <!-- button = botão
        type(tipo)="submit(enviar)" = envia o formulário
        Texto pode mudar -->

    </form>
    <br>

    <?php
    if (isset($_POST['idade'])) {
        //"Existe algum valor enviado no campo idade?"
        //isset = "está definido?" ou "existe?", Ele verifica se a variável realmente recebeu algum valor.
        //$_POST = dados enviados pelo formulário pelo método POST (nome fixo do PHP)

        $idade = (int)$_POST['idade'];
        //Aqui poderia colocar qualquer nome na variável
        //Força ser número inteiro
        if ($idade >= 18) {
            echo "<div class='msg aprovado'>Pode Entrar! </div>";
            //div = tag sem significado estrutural
        } else {
            echo "<div class='msg reprovado'>Proibido Menores </div>";
        }
    }
    ?>
</body>

</html>