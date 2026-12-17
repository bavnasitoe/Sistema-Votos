<?php
require_once "conexao.php"; // Inclui o arquivo de conexão com o banco de dados

if(isset($_POST["login"])){
    $cod_estudante = $_POST["cod_estudante"];
    $senha = $_POST["senha"];


    // Consulta SQL para verificar se o estudante existe e a senha está correta
    $sql_query = "SELECT * FROM Estudantes WHERE cod_estudante = :cod_estudante";
    $stmt = $conn->prepare($sql_query);
    $stmt->bindValue(":cod_estudante", $cod_estudante);
    $stmt->execute();
    $estudante = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($estudante && password_verify($senha, $estudante['senha'])){
        // Login bem-sucedido, redirecionar para a página de votação ou outra página
        header("Location: ../front-end/votacao.html");
        exit();
    } else {
        // Credenciais inválidas, exibir mensagem de erro
        echo "<span>Código de Estudante ou Senha inválidos.</span>";
    }
}
?>