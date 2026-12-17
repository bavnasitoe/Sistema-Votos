<?php
// Inclua o arquivo de conexão com o banco de dados
require_once "conexao.php";

// Consulta SQL para obter os resultados das eleições
$sql_query = "SELECT e.descricao AS eleicao, c.nome AS candidato, COUNT(v.cod_voto) AS total_votos 
              FROM Eleicoes e 
              INNER JOIN Eleicao_Candidato ec ON e.id_eleicao = ec.id_eleicao
              INNER JOIN Candidatos c ON ec.cod_candidato = c.cod_candidato
              LEFT JOIN Votos v ON ec.id_eleicao = v.id_eleicao AND ec.cod_candidato = v.cod_candidato
              GROUP BY e.descricao, c.nome";

$stmt = $conn->prepare($sql_query);
$stmt->execute();
$resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Eleições</title>
    <link rel="stylesheet" href="../front-end/style.css">
    <style>

        .container-r {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #007bff;
            color: #fff;
        }

        tr:hover {
            background-color: #66b3ff;
        }
    </style>
</head>
<body>

<header>
    <h1 class="logo">Sistema de Votos</h1>
    <nav class="navigation">
        <a href="../front-end/home_admin.html">Início</a>
        <a href="../back-end/visualizar_eleicoes.php">Visualizar Eleições</a>
        <a href="../front-end/gerir_eleicoes.html">Gerir Eleições</a>
        <a href="../front-end/gerir_candidatos.html">Gerir Candidatos</a>
        <a href="relatorio.php">Relatórios</a>
    </nav>
</header>

<div class="container-r">

    <table>
        <thead>
            <tr>
                <th>Eleição</th>
                <th>Candidato</th>
                <th>Total de Votos</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resultados as $resultado): ?>
                <tr>
                    <td><?php echo $resultado['eleicao']; ?></td>
                    <td><?php echo $resultado['candidato']; ?></td>
                    <td><?php echo $resultado['total_votos']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
