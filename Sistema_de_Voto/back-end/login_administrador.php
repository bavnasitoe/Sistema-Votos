<?php
require_once "conexao.php"; // Inclui o arquivo de conexão com o banco de dados

if(isset($_POST["login"])){
    $cod_administrador = $_POST["cod_administrador"];
    $senha = $_POST["senha"];


    // Consulta SQL para verificar se o estudante existe e a senha está correta
    $sql_query = "SELECT * FROM Administradores WHERE cod_administrador = :cod_administrador";
    $stmt = $conn->prepare($sql_query);
    $stmt->bindValue(":cod_administrador", $cod_administrador);
    $stmt->execute();
    $administrador = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($administrador && password_verify($senha, $administrador['senha'])){
        // Login bem-sucedido, redirecionar para a página de votação ou outra página
        header("Location: ../front-end/home_admin.html");
        exit();
    } else {
        // Credenciais inválidas, exibir mensagem de erro
        echo "<span>Código de administrador ou Senha inválidos.</span>";
    }
}
?>