<?php
require_once("conexao.php");

// Verifica se o parâmetro id_eleicao está presente na URL
if (isset($_GET['id_eleicao'])) {
    // Recupera o ID da eleição da URL
    $idEleicao = $_GET['id_eleicao'];
    // Faça o que precisar com o ID da eleição
} else {
    // Redireciona para uma página de erro ou realiza outra ação caso o ID da eleição não esteja presente
}

// Função para obter todos os candidatos do banco de dados
function getCandidatos() {
    global $conn;
    
    try {
        $query = "SELECT * FROM candidatos";
        $stmt = $conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return array();
    }
}

$candidatos = getCandidatos();

// Processa o formulário quando for submetido
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Verifica se os candidatos foram selecionados
    if (isset($_POST['candidatos']) && isset($_POST['id_eleicao'])) {
        // Recupera os IDs dos candidatos selecionados e o ID da eleição
        $candidatosSelecionados = $_POST['candidatos'];
        $idEleicao = $_POST['id_eleicao'];

        // Limpa os dados existentes na tabela para a eleição atual
        try {
            $queryLimpar = "DELETE FROM Eleicao_Candidato WHERE id_eleicao = :id_eleicao";
            $stmtLimpar = $conn->prepare($queryLimpar);
            $stmtLimpar->bindParam(":id_eleicao", $idEleicao);
            $stmtLimpar->execute();
        } catch (PDOException $e) {
            // Trate o erro de acordo com sua lógica
        }

        // Itera sobre os IDs dos candidatos selecionados e insere na tabela Eleicao_Candidato
        foreach ($candidatosSelecionados as $idCandidato) {
            try {
                $queryInserir = "INSERT INTO Eleicao_Candidato (id_eleicao, cod_candidato) VALUES (:id_eleicao, :cod_candidato)";
                $stmtInserir = $conn->prepare($queryInserir);
                $stmtInserir->bindParam(":id_eleicao", $idEleicao);
                $stmtInserir->bindParam(":cod_candidato", $idCandidato);
                $stmtInserir->execute();
            } catch (PDOException $e) {
                // Trate o erro de acordo com sua lógica
            }
        }

        // Redireciona de volta para a página de seleção de candidatos ou para onde for apropriado após o processamento
        header("Location: visualizar_eleicoes.php");
        exit();
    } else {
        // Caso nenhum candidato tenha sido selecionado
        $errorMessage = "Nenhum candidato selecionado ou ID da eleição não fornecido.";
    }
}
?>


<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seleção de Candidatos</title>
    <link rel="stylesheet" href="../front-end/remixicon/remixicon.css">
    <link rel="stylesheet" href="../front-end/style.css">
    <style>
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }

        .container h1 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        .candidatos-lista {
            margin-top: 20px;
        }

        .candidato {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .candidato input[type="checkbox"] {
            margin-right: 10px;
        }

        button[type="submit"] {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
        }

        .candidato label {
            font-size: 18px;
            color: #333;
        }

        .error-card {
            background-color: #f8d7da;
            color: #721c24;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .error-card:hover {
            background-color: #f1c3d1;
        }
    </style>
</head>
<body>

<header>
    <h1 class="logo">Sistema de Votos</h1>
    <nav class="navigation">
        <a href="../front-end/home_admin.html">Início</a>
        <a href="visualizar_eleicoes.php">Visualizar Eleições</a>
        <a href="../front-end/gerir_eleicoes.html">Gerir Eleições</a>
        <a href="../front-end/gerir_candidatos.html">Gerir Candidatos</a>
    </nav>
</header>

<main>
    <div class="container">
        <h1>Selecione os candidatos:</h1>
        <?php if (isset($errorMessage)): ?>
            <div class="error-card"><?php echo $errorMessage; ?></div>
        <?php endif; ?>
        <form action="" method="post">
            <input type="hidden" name="id_eleicao" value="<?php echo isset($_GET['id_eleicao']) ? $_GET['id_eleicao'] : ''; ?>">
            <div class="candidatos-lista">
                <?php foreach($candidatos as $candidato): ?>
                    <div class="candidato">
                        <input type="checkbox" name="candidatos[]" id="candidato_<?php echo $candidato['cod_candidato']; ?>" value="<?php echo $candidato['cod_candidato']; ?>">
                        <label for="candidato_<?php echo $candidato['cod_candidato']; ?>"><?php echo $candidato['nome']; ?></label>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="submit">Salvar Seleção</button>
        </form>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const errorCard = document.querySelector('.error-card');
        if (errorCard) {
            errorCard.addEventListener('click', function() {
                window.location.href = "selecionar_candidatos.php?id_eleicao=<?php echo isset($_GET['id_eleicao']) ? $_GET['id_eleicao'] : ''; ?>";
            });
        }
    });
</script>

</body>
</html>
