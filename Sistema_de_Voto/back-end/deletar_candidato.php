<?php
require_once "conexao.php"; // Inclui o arquivo de conexão com o banco de dados

if (isset($_POST["codigo_candidato"])) {
    $codigoCandidato = $_POST["codigo_candidato"];

    // Prepare a query para excluir o candidato
    $sql_query = "DELETE FROM Candidatos WHERE cod_candidato = :codigo_candidato";
    $stmt = $conn->prepare($sql_query);
    $stmt->bindValue(":codigo_candidato", $codigoCandidato);

    // Executa a query
    if ($stmt->execute()) {
        // Se a exclusão for bem-sucedida, envie uma resposta JSON de sucesso
        echo json_encode(["success" => true]);
    } else {
        // Se ocorrer um erro, envie uma resposta JSON com a mensagem de erro
        echo json_encode(["success" => false, "message" => "Erro ao excluir o candidato"]);
    }
} else {
    // Se os dados não forem recebidos corretamente, envie uma resposta JSON com uma mensagem de erro
    echo json_encode(["success" => false, "message" => "Dados incompletos"]);
}
