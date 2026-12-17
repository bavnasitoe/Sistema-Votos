<?php
require_once("conexao.php");

try {
    // Recupera todas as eleições
    $queryEleicoes = "SELECT * FROM Eleicoes";
    $stmtEleicoes = $conn->query($queryEleicoes);
    $eleicoes = $stmtEleicoes->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erro ao buscar as eleições: " . $e->getMessage();
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar Eleições</title>
    <link rel="stylesheet" href="../front-end/remixicon/remixicon.css">
    <link rel="stylesheet" href="../front-end/style.css">

</head>
<body>


<header>
    <h1 class="logo">Sistema de Votos</h1>
    <nav class="navigation">
            <a href="../front-end/home_admin.html">Início</a>
            <a href="visualizar_eleicoes.php">Visualizar Eleições</a></li>
            <a href="../front-end/gerir_eleicoes.html">Gerir Eleições</a>
            <a href="../front-end/gerir_candidatos.html">Gerir Candidatos</a>
        
    </nav>
</header>

<main>
    <div>
        <h1>Visualizar Eleições</h1>
        <?php if (isset($eleicoes) && !empty($eleicoes)): ?>
            <?php foreach ($eleicoes as $eleicao): ?>
                <div class="eleicao-info">
                    <h2><?php echo $eleicao['descricao']; ?></h2>
                    <?php
                    // Determina a classe de estilo com base no status
                    $statusClass = '';
                    switch ($eleicao['status']) {
                        case 'Em andamento':
                            $statusClass = 'status-em-andamento';
                            break;
                        case 'Concluída':
                            $statusClass = 'status-concluida';
                            break;
                        case 'Agendada':
                            $statusClass = 'status-agendada';
                            break;
                    }
                    ?>
                    <p>Status: <span class="status <?php echo $statusClass; ?>"><?php echo $eleicao['status']; ?></span></p>
                    <p>Data de Início: <?php echo $eleicao['data_inicio']; ?></p>
                    <p>Data de Fim: <?php echo $eleicao['data_fim']; ?></p>
                </div>
                <h3>Candidatos:</h3>
                <div class="candidato-card-container">
                    <?php
                    try {
                        // Recupera os candidatos da eleição atual
                        $queryCandidatos = "SELECT c.nome, c.num_votos, c.foto FROM Candidatos c 
                                            INNER JOIN Eleicao_Candidato ec ON c.cod_candidato = ec.cod_candidato
                                            WHERE ec.id_eleicao = :id_eleicao";
                        $stmtCandidatos = $conn->prepare($queryCandidatos);
                        $stmtCandidatos->bindParam(":id_eleicao", $eleicao['id_eleicao']);
                        $stmtCandidatos->execute();
                        $candidatos = $stmtCandidatos->fetchAll(PDO::FETCH_ASSOC);

                        // Encontra o vencedor
                        $maxVotos = 0;
                        $vencedor = null;

                        foreach ($candidatos as $candidato) {
                            if ($candidato['num_votos'] > $maxVotos) {
                                $maxVotos = $candidato['num_votos'];
                                $vencedor = $candidato;
                            }
                        }

                        foreach ($candidatos as $candidato) {
                            $isWinner = ($candidato === $vencedor) ? 'winner' : '';
                            echo "<div class='candidato-card $isWinner'>";
                            echo "<img src='" . $candidato['foto'] . "' alt='" . $candidato['nome'] . "'>";
                            echo "<p>Nome: " . $candidato['nome'] . "</p>";
                            echo "<p>Número de Votos: <span class='num-votos'>" . $candidato['num_votos'] . "</span></p>";
                            echo "</div>";
                        }
                    } catch (PDOException $e) {
                        echo "Erro ao buscar os candidatos: " . $e->getMessage();
                    }
                    ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Nenhuma eleição encontrada.</p>
        <?php endif; ?>
    </div>
</main>

</body>
</html>
