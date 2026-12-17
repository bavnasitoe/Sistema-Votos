<?php
require_once "conexao.php"; // Inclui o arquivo de conexão com o banco de dados

if (isset($_POST["id_eleicao"])) {
    $idEleicao = $_POST["id_eleicao"];

    // Prepare a query para excluir o candidato
    $sql_query = "DELETE FROM Eleicoes WHERE id_eleicao = :id_eleicao";
    $stmt = $conn->prepare($sql_query);
    $stmt->bindValue(":id_eleicao", $idEleicao);

    // Executa a query
    if ($stmt->execute()) {
        // Se a exclusão for bem-sucedida, envie uma resposta JSON de sucesso
        echo json_encode(["success" => true]);
    } else {
        // Se ocorrer um erro, envie uma resposta JSON com a mensagem de erro
        echo json_encode(["success" => false, "message" => "Erro ao excluir a eleicao"]);
    }
} else {
    // Se os dados não forem recebidos corretamente, envie uma resposta JSON com uma mensagem de erro
    echo json_encode(["success" => false, "message" => "Dados incompletos"]);
}
?>
