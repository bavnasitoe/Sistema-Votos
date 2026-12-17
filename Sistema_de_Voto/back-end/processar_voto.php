<?php
require_once("conexao.php");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['cod_candidato']) && isset($_POST['cod_estudante']) && isset($_POST['id_eleicao'])) {
    $codCandidato = $_POST['cod_candidato'];
    $codEstudante = $_POST['cod_estudante'];
    $idEleicao = $_POST['id_eleicao'];
    
    try {
        // Verifica se o estudante já votou nesta eleição
        $queryVerificarVoto = "SELECT cod_voto FROM Votos WHERE cod_estudante = :cod_estudante AND id_eleicao = :id_eleicao";
        $stmtVerificarVoto = $conn->prepare($queryVerificarVoto);
        $stmtVerificarVoto->bindParam(":cod_estudante", $codEstudante);
        $stmtVerificarVoto->bindParam(":id_eleicao", $idEleicao);
        $stmtVerificarVoto->execute();
        $votoExistente = $stmtVerificarVoto->fetch(PDO::FETCH_ASSOC);
        
        if ($votoExistente) {
            echo "<div class='error-card' onclick='redirectElections()'>Você já votou nesta eleição.</div>";
            exit();
        }
        
        // Insere o voto na tabela Votos
        $queryInserirVoto = "INSERT INTO Votos (cod_estudante, cod_candidato, id_eleicao) VALUES (:cod_estudante, :cod_candidato, :id_eleicao)";
        $stmtInserirVoto = $conn->prepare($queryInserirVoto);
        $stmtInserirVoto->bindValue(":cod_estudante", $codEstudante);
        $stmtInserirVoto->bindValue(":cod_candidato", $codCandidato);
        $stmtInserirVoto->bindValue(":id_eleicao", $idEleicao);
        $stmtInserirVoto->execute();

        echo "<div class='success-card'><span>Voto registrado com sucesso!</span><button onclick='redirectHome()'>Okay</button></div>";
    } catch (PDOException $e) {
        echo "<div class='error-card'>" . "Erro ao registrar o voto: " . $e->getMessage() . "</div>";
    }
} else {
    echo "<div class='error-card' onclick='redirectCandidates()'>Erro: dados do voto não fornecidos.</div>";
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Voto</title>
    <link rel="stylesheet" href="../front-end/remixicon/remixicon.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .error-card, .success-card {
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            max-width: 400px;
            width: 100%;
        }

        .error-card {
            border: 1px solid #ff6347;
            color: #ff6347;
        }

        .success-card {
            border: 1px solid #3cb371;
            color: #3cb371;
        }

        .error-card:hover, .success-card:hover {
            cursor: pointer;
        }

        button {
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            margin-top: 10px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<script>
    function redirectCandidates() {
        window.location.href = "votacao.php?id_eleicao=<?php echo isset($_POST['id_eleicao']) ? $_POST['id_eleicao'] : ''; ?>";
    }

    function redirectElections() {
        window.location.href = "selecionar_eleicao.php?id_eleicao=<?php echo isset($_POST['id_eleicao']) ? $_POST['id_eleicao'] : ''; ?>";
    }

    function redirectHome() {
        window.location.href = "visualizar_votos.php";
    }
</script>

</body>
</html>
