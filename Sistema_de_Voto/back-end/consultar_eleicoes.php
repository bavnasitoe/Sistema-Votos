<?php
require_once 'conexao.php';

$sql_query = "SELECT * FROM Eleicoes";
$stmt = $conn->prepare($sql_query);
$stmt->execute();
$eleicoes = $stmt->fetchAll(PDO::FETCH_ASSOC);


echo json_encode($eleicoes);