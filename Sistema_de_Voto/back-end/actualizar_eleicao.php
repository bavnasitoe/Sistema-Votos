<?php
require_once "conexao.php";

if (isset($_POST["id_eleicao"]) && isset($_POST["data_inicio"]) && isset($_POST["data_fim"]) && isset($_POST["descricao"]) && isset($_POST["status"])) {
    $idEleicao = $_POST["id_eleicao"];
    $dataInicio = $_POST["data_inicio"];
    $dataFim = $_POST["data_fim"];
    $descricao = $_POST["descricao"];
    $status = $_POST["status"];

    $sql_query = "UPDATE Eleicoes SET data_inicio = :data_inicio, data_fim = :data_fim, descricao = :descricao, status = :status WHERE id_eleicao = :id_eleicao";
    $stmt = $conn->prepare($sql_query);
    $stmt->bindValue(":data_inicio", $dataInicio);
    $stmt->bindValue(":data_fim", $dataFim);
    $stmt->bindValue(":descricao", $descricao);
    $stmt->bindValue(":status", $status);
    $stmt->bindValue(":id_eleicao", $idEleicao);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Erro ao atualizar a eleição"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Dados incompletos"]);
}
?>
