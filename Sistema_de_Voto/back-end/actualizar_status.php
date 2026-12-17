<?php
require_once "conexao.php"; // Inclui o arquivo de conexão com o banco de dados

function verificarStatusEleicoes() {
    global $conn;

// Consulta para recuperar todas as eleições
$sql_query = "SELECT * FROM Eleicoes";
$stmt = $conn->prepare($sql_query);
$stmt->execute();
$eleicoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Verificar e atualizar o status de cada eleição
foreach ($eleicoes as $eleicao) {
    $idEleicao = $eleicao['id'];
    $dataInicio = strtotime($eleicao['data_inicio']);
    $dataFim = strtotime($eleicao['data_fim']);
    $status = '';

    $agora = time();

    if ($agora < $dataInicio) {
        $status = 'Agendada';
    } elseif ($agora >= $dataInicio && $agora <= $dataFim) {
        $status = 'Em andamento';
    } elseif ($agora > $dataFim) {
        $status = 'Concluída';
    }

    // Atualizar o status no banco de dados
    $update_query = "UPDATE Eleicoes SET status = :status WHERE id = :idEleicao";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bindValue(":status", $status);
    $update_stmt->bindValue(":idEleicao", $idEleicao);
    $update_stmt->execute();
}

 
}

// Chamar a função para verificar o status das eleições
verificarStatusEleicoes();
?>


