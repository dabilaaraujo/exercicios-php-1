<!DOCTYPE html> <!--Informa ao navegador que o documento usa HTML5. FIXO-->
<html lang="pt-br"> <!--Abre o documento HTML-->
<head> <!--Início do cabeçalho FIXO-->
    <meta charset="UTF-8"> <!--Define o conjunto de caracteres, Permite acentos: ç, ã, é-->

    <!-- CSS -->     
     <title>Exercícios Práticos do Capítulo 3</title> <!-- Título da aba do navegador --> 

    <style> /*Início do CSS interno*/
        body { /*sempre existe*/
            font-family: Arial, sans-serif; /*fonte--><!--
            margin: 20px; /*espaço externo*/
        }

        .icone {
            fill: pink; /*cor interna do ícone, fill funciona somente em SVG*/
            width: 50px;/*tamanho*/
            height: 50px; /*tamanho*/
        }

        form { /*form é o seletor correto*/
            margin-bottom: 40px;
        }
    </style> <!--Fecha CSS-->
</head> <!--Fecha o cabeçalho-->
<body> <!--Corpo da página-->

    <!-- EXERCÍCIO 1 - FORMULÁRIO -->
    <h2>Formulário de Cadastro</h2> <!--<h2>segue hierarquia, sempre pode mudar-->

    <form> <!--Início do formulário-->
        <label>Nome:</label><br> <!--Texto que identifica o campo-->
        <input type="text" name="nome" required><br><br> <!--Campo de texto-->

        <label>E-mail:</label><br> 
        <input type="email" name="email" required><br><br><!--Campo de e-mail-->

        <label>Senha:</label><br>
        <input type="password" name="senha" minlength="8" required><br><br> <!--Campo de senha-->

        <label>Data de Nascimento:</label><br>
        <input type="date" name="data_nascimento" required><br><br> <!--Campo de data com calendário-->

        <button type="submit">Cadastrar</button> <!--Botão que envia o formulário-->
    </form> <!--Fecha o formulário-->

    <hr> 

    <!-- EXERCÍCIO 2 - PICTURE -->
    <h2>I<!--Linha horizontal de separaçãomagem Responsiva</h2> //Título da seção-->

    <picture> <!--Container de imagens responsivas/ Sempre usar <picture> quando há variação de imagem-->
        <source media="(max-width: 600px)" srcset="paisagem-mobile.jpg"> <!--Define imagem para telas pequenas-->
        <img src="foto.jpg" alt="Minha imagem" width="300"> <!--Imagem padrão (fallback)-->
    </picture> <!--Fecha o picture-->

    <hr> <!--Separação visual-->

    <!-- EXERCÍCIO 3 - ÍCONE SVG -->
    <h2>Ícone SVG</h2> <!--Título da seção -->

    <svg class="icone" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"> <!--Início do SVG-->
        <path d="M12 2L2 7l10 5 10-5-10-5z"/> <!--Desenha o ícone-->
    </svg> <!--Fecha o SVG-->

</body> <!--Fecha corpo e documento-->
</html> <!--Fecha corpo e documento-->