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

    <title>Calculadora Simples</title> 
    <!-- title = título da aba do navegador
     Pode mudar -->

    <style> 
    /* style = parte do CSS (aparência)
     Tudo aqui pode mudar */

        input { 
        /*input = campo de entrada
        NÃO é fixo: Espaço abaixo do input */
            display: block;
            /* NÃO é fixo: Faz os inputs ficarem um embaixo do outro */
        }

        .resultado {
            font-size: 20px;
            /* NÃO é fixo: Tamanho da fonte */
            color: green;
            /* NÃO é fixo: Cor do texto */
            font-weight: bold;
            /* NÃO é fixo: Deixa em negrito */
        }

    </style> 
    <!-- FIXO: Fim do CSS -->
</head> 
<!-- FIXO: Fim do head -->

<body> 
<!-- body = corpo da página (parte visível)
FIXO -->

    <h3>Somar dois números</h3> 
    <!-- NÃO é fixo: Texto pode mudar -->

    <form method="POST"> 
    <!-- method NÃO é fixo (pode ser GET), mas a estrutura da tag é fixa -->

        Valor 1:
        <input type="number" name="n1" required>
        <!-- type pode mudar, name NÃO é fixo (mas deve combinar com o PHP) -->

        Valor 2:
        <input type="number" name="n2" required>
        <!-- Mesmo caso do input acima -->

        <button type="submit">Calcular Soma</button>
        <!-- Texto do botão NÃO é fixo -->

    </form> <!-- FIXO: Fecha o formulário -->

    <?php /* FIXO: Início do PHP */

    if (isset($_POST['n1']) && isset($_POST['n2'])) {
    /*if = "se"
    isset = "está definido?" / "existe?"
    $_POST = dados enviados pelo formulário pelo método POST (nome fixo do PHP)
    ['n1'] e ['n2'] = nomes dos campos do formulário (NÃO são fixos, dependem do name do input)*/


        $v1 = $_POST['n1'];
        /* $v1 = variável criada para guardar um valor (NÃO é fixa)
        $_POST = fixo (é superglobal do PHP)
        ['n1'] = nome do campo do formulário (pode mudar)
        Estamos pegando o valor digitado no campo n1 e guardando dentro da variável $v1.*/

        $v2 = $_POST['n2'];
        /* Mesma lógica da variável acima */

        $soma = $v1 + $v2;
        /* $soma = variável criada para guardar o resultado (NÃO é fixa)
        + = operador de soma (pode mudar para -, * ou /)
        Estamos somando os dois valores digitados pelo usuário.*/

        echo "<hr>";
        /* NÃO é fixo: Apenas mostra uma linha de separação na tela */

        echo "<p class='resultado'>A soma de $v1 + $v2 é igual a: $soma</p>";
        /* /*
        echo = mostrar na tela (fixo)
        <p> = parágrafo em HTML
        class='resultado' = nome da classe CSS (pode mudar)
        Texto dentro das aspas = pode mudar
        $v1, $v2 e $soma = variáveis criadas por você (podem mudar)
        Mostra na tela o resultado da soma com os valores digitados.*/
    }

    ?> <!-- FIXO: Fim do PHP -->

</body> <!-- FIXO: Fecha body -->

</html> <!-- FIXO: Fecha html -->