<?php

$corFundo = "white";
$titulo = "Cor do fundo";
// Váriavel = Primeiro define uma cor padrão caso nada tenha sido enviado ainda
if (isset($_POST['cor_escolhida'])) {
    //isset = "está definido?" / "existe?"
    //$_POST = dados enviados pelo formulário pelo método POST (nome fixo do PHP)
    $corFundo = $_POST['cor_escolhida'];
}

?>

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
    <style>
        /* style = parte do CSS (aparência)
     Tudo aqui pode mudar */

        body {
            /*body = corpo da página (parte visível)*/
            background-color: <?php echo $corFundo; ?>;
        }

        .conteudo {
            background: white; /*background = fundo*/
            padding: 20px; /*padding = preenchimento*/
            width: 300px; /*width= largura*/
            margin: 50px auto; /*margin = margem*/
            border-radius: 10px; /*border-radius = raio da fronteira*/
        }
    </style>
</head>

<body>
    <div class="conteudo">
        <!--div = tag sem significado estrutural-->
        <h3>
            <?php
            echo $titulo;
            ?>
        </h3>
        <form method="POST">
            <select name="cor_escolhida">
                <option value="white">Branco</option>
                <option value="#ffcccc">Vermelho Claro</option>
                <option value="#ccffcc">Verde Claro</option>
                <option value="#ccccff">Azul Claro</option>
            </select>
            <br><br>
            <button type="submit">Mudar Cor</button> <!--type = tipo/ submit = enviar -->
        </form>
    </div> <!--div = divisão, aqui está fechando-->

</body> <!-- FIXO: Fecha body -->

</html> <!-- FIXO: Fecha html -->