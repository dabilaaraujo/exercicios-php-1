<?php

// Definindo usuário e senha corretos
$usuario_correto = "admin";
$senha_correta = "1234";

// Exibindo um formulário para o usuário digitar os dados
echo "<form method='POST'>
        Usuário: <input type='text' name='usuario'><br><br>
        Senha: <input type='password' name='senha'><br><br>
        <button type='submit'>Entrar</button>
      </form>";

// Verifica se algo foi enviado pelo formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Pegando o que o usuário digitou
    $usuario_digitado = $_POST["usuario"];
    $senha_digitada = $_POST["senha"];

    // Validando usuário e senha
    if ($usuario_digitado == $usuario_correto && $senha_digitada == $senha_correta) {
        echo "<p style='color: green;'>Login realizado com sucesso!</p>";
    } else {
        echo "<p style='color: red;'>Usuário ou senha incorretos.</p>";
    }
}

?>