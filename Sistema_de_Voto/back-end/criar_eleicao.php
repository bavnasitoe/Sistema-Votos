<?php
require_once "conexao.php"; // Inclui o arquivo de conexão com o banco de dados

if (isset($_POST["salvar"])) {
    $data_inicio = $_POST["data_inicio"];
    $data_fim = $_POST["data_fim"];
    $descricao = $_POST["descricao"];

    // Prepara a consulta SQL para inserir dados na tabela de Estudantes
    $sql_query = "INSERT INTO Eleicoes (data_inicio, data_fim, descricao) VALUES (:data_inicio, :data_fim , :descricao)";
    $stmt = $conn->prepare($sql_query);
    $stmt->bindValue(":data_inicio", $data_inicio);
    $stmt->bindValue(":data_fim", $data_fim);
    $stmt->bindValue(":descricao", $descricao);
    $stmt->execute(); 
   
    if ($stmt->rowCount() > 0) { // Verifica se a consulta foi executada com sucesso
        echo "<span>Eleição criada com sucesso!";
        header("Location: ../front-end/gerir_eleicoes.html");
    } else {
        echo "<span>Erro ao criar eleição.</span>"; // Feche a tag corretamente
    }
}
