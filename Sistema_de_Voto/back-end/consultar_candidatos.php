<?php
require_once 'conexao.php';

$sql_query = "SELECT * FROM Candidatos";
$stmt = $conn->prepare($sql_query);
$stmt->execute();
$candidatos = $stmt->fetchAll(PDO::FETCH_ASSOC);


echo json_encode($candidatos);
