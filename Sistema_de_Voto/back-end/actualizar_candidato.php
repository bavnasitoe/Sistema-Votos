<?php
require_once "conexao.php";

if (isset($_POST["codigo_candidato"]) && isset($_POST["nome_candidato"])) {
    $codigoCandidato = $_POST["codigo_candidato"];
    $nomeCandidato = $_POST["nome_candidato"];

    $sql_query = "UPDATE Candidatos SET nome = :nome WHERE cod_candidato = :codigo_candidato";
    $stmt = $conn->prepare($sql_query);
    $stmt->bindValue(":nome", $nomeCandidato);
    $stmt->bindValue(":codigo_candidato", $codigoCandidato);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Erro ao atualizar o candidato"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Dados incompletos"]);
}
