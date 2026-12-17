<?php
// Incluir o arquivo de conexão com o banco de dados
require_once("conexao.php");

// Consulta SQL para obter as eleições ativas
$queryEleicoes = "SELECT id_eleicao, descricao FROM Eleicoes WHERE status = 'Em Andamento'";
$stmt = $conn->query($queryEleicoes);
$eleicoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escolha uma Eleição para Votar</title>
    <link rel="stylesheet" href="../front-end/style.css">

    <style>
         .container_e {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }

        .container_e h1 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        li {
            margin-bottom: 20px;
        }

        .eleicao-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .eleicao-card:hover {
            transform: translateY(-5px);
        }

        .eleicao-card a {
            display: block;
            padding: 20px;
            text-decoration: none;
            color: #333;
        }

        .eleicao-card a:hover {
            background-color: #f2f2f2;
        }

        .eleicao-nome {
            color: #66b3ff; /* Cor azul para os nomes das eleições */
            font-weight: bold; /* Negrito */
        }
    </style>
</head>
<body>

<header>
    <h1 class="logo">Sistema de Votos</h1>
    <nav class="navigation">
        <a href="../front-end/home_estudante.html">Início</a>
        <a href="visualizar_votos.php">Visualizar Eleições</a>
        <a href="selecionar_eleicao.php">Votação</a>
        <a href="../front-end/info.html">Saiba Mais</a>
    </nav>
</header>


<main>
    <div class="container">
        <h1>Escolha uma Eleição para Votar</h1>
        <ul>
            <?php foreach ($eleicoes as $eleicao): ?>
                <li class="eleicao-card">
                    <a href="votacao.php?id_eleicao=<?php echo $eleicao['id_eleicao']; ?>">
                        <span class="eleicao-nome"><?php echo $eleicao['descricao']; ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</main>

</body>
</html>
