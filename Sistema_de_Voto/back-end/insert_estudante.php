<?php
require_once "conexao.php"; // Inclui o arquivo de conexão com o banco de dados

if (isset($_POST["registar"])) {
    $cod_estudante = $_POST["cod_estudante"];
    $nome = $_POST["nome"];
    $senha = $_POST["senha"];

    // Criptografa a senha
    $senha_criptografada = password_hash($senha, PASSWORD_DEFAULT);

    // Prepara a consulta SQL para inserir dados na tabela de Estudantes
    $sql_query = "INSERT INTO Estudantes (cod_estudante, nome, senha) VALUES (:cod_estudante, :nome, :senha)";
    $stmt = $conn->prepare($sql_query);
    $stmt->bindValue(":cod_estudante", $cod_estudante);
    $stmt->bindValue(":nome", $nome);
    $stmt->bindValue(":senha", $senha_criptografada); // Usando a senha criptografada
    $stmt->execute();

    // Executa o procedimento para gerar o código de acesso
    $stmt = $conn->prepare("DECLARE @codigo CHAR(8); EXEC GerarCodAcesso @codigo OUTPUT; SELECT @codigo;");
    $stmt->execute();

    // Consulta para obter o código de acesso do estudante recém-registrado
    $sql_query = "SELECT cod_acesso FROM Estudantes WHERE cod_estudante = :cod_estudante";
    $stmt = $conn->prepare($sql_query);
    $stmt->bindValue(":cod_estudante", $cod_estudante);
    $stmt->execute();
    $codigo_acesso = $stmt->fetchColumn();

    // Exibe uma mensagem de confirmação e o código de acesso para o estudante
    echo "<span>Cadastro realizado com sucesso!</span>";
    echo "<span style='font-family: Arial; font-size: 16px; color: blue;'>Olá, " . $nome . "! Seu código de acesso é: " . $codigo_acesso . "</span>";
}
