<!DOCTYPE html>
<!-- DOCTYPE = tipo do documento
Diz ao navegador que é HTML5
FIXO -->

<html lang="pt-br">
<!-- Abre o documento HTML. 
lang="pt-br" indica que o idioma do conteúdo é português do Brasil.
Ajuda acessibilidade e SEO(é ajudar o Google a entender seu site: Diz ao google “Este site está em português”). -->

<head>
    <!-- head = cabeça
    Início do HEAD. Aqui ficam configurações da página.
    Nada que está aqui aparece diretamente na tela. -->

    <meta charset="UTF-8">
    <!-- meta = metadados (dados sobre o site)/ 
    charset = conjunto de caracteres
    UTF-8 = padrão que aceita acentos SEM isso, textos em português podem quebrar. -->

    <title>Termos de Uso (Checkbox)</title>
    <!-- Checkbox = caixa de seleção
    Define o título da página.
    É o nome que aparece na aba do navegador.
    NÃO aparece dentro do site. -->

</head>
<!-- Fecha o HEAD.
Tudo que vem depois disso já é conteúdo visível. -->

<body>
    <!-- body = corpo da página (parte visível)
FIXO -->

    <h3>Cadastro no Site</h3>
    <!-- h3 = título
    O texto pode mudar -->

    <form method="POST">
        <!-- form = formulário
    method = método de envio
    POST = envia os dados de forma escondida
    Pode ser GET (aparece na URL)
    Estrutura FIXA, valores podem mudar -->

        Email: <input type="email" name="email" required><br><br>
        <!-- input = campo de entrada
        type="email" = aceita apenas formato de email (pode mudar para text, password etc)
        name="email" = nome do campo (pode mudar, mas deve ser igual no PHP)
        required = obrigatório (não deixa enviar vazio)
        <br> = quebra de linha
        Estrutura FIXA, valores podem mudar -->

        <input type="checkbox" name="aceito" value="true" checked>
        <!-- checked = marcado
        type="checkbox" = caixa de seleção = caixinha de marcar
        name="aceito" = nome do campo (deve ser igual no PHP)
        value="sim" = valor enviado se estiver marcado (pode mudar)
        Se não marcar, NÃO envia nada
        Estrutura FIXA -->

        <label>Li e aceito os termos de uso.</label>
        <!-- label (rótulo) = texto explicativo do campo
        O texto pode mudar -->

        <br><br>
        <!-- br = quebra de linha
        FIXO -->

        <button type="submit">Cadastrar</button>
        <!-- button = botão
        type="submit" = envia o formulário
        Texto pode mudar -->

    </form>
    <!-- form = fecha, é FIXO -->

    <?php
    // Verifica se o formulário foi postado

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // $_SERVER = variável superglobal do PHP (FIXO)
        // ['REQUEST_METHOD'] = tipo de método usado (FIXO)
        // 'POST' = verifica se o formulário foi enviado via POST
        // == = comparação
        // Estrutura FIXA, mas pode comparar com GET também

        if (isset($_POST['aceito'])) {
            // if = se
            // isset = verifica se existe valor
            // $_POST = dados enviados pelo formulário (FIXO)
            // ['aceito'] = nome do checkbox (deve ser igual ao name)
            // Se o checkbox for marcado, ele existe
            // Estrutura FIXA, nome pode mudar

            $email = $_POST['email'];
            // $email = variável (pode mudar o nome)
            // $_POST['email'] = valor digitado no campo email
            // = atribuição (recebe valor)

            echo "<p style='color:green'>Sucesso! O email $email foi cadastrado.</p>";
            // echo = mostrar na tela
            // <p> = parágrafo
            // style='color:green' = muda a cor para verde (pode mudar)
            // $email = mostra o email digitado
            // Texto pode mudar

        } else {
            // else = senão
            // Executa se o checkbox NÃO foi marcado
            // Estrutura FIXA

            echo "<p style='color:red'>Erro: Você PRECISA aceitar os termos para continuar.</p>";
            // echo = mostrar na tela
            // style='color:red' = muda a cor para vermelho (pode mudar)
            // Texto pode mudar
        }
    }
    ?>
    <!-- fecha PHP -->

</body>
<!-- body = fecha, é FIXO -->

</html>
<!-- html = fecha, é FIXO -->