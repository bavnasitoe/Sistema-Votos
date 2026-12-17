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

// Verifica se o código de acesso foi submetido
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['cod_acesso'])) {
    $cod_acesso = $_POST['cod_acesso'];
    
    // Verifica se o código de acesso existe na tabela de estudantes
    try {
        $query = "SELECT cod_estudante FROM Estudantes WHERE cod_acesso = :cod_acesso";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":cod_acesso", $cod_acesso);
        $stmt->execute();
        $estudante = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($estudante) {
            // O código de acesso é válido, agora você pode buscar os candidatos da eleição específica
            try {
                $queryCandidatos = "SELECT c.* 
                                    FROM Candidatos c
                                    INNER JOIN Eleicao_Candidato ec ON c.cod_candidato = ec.cod_candidato
                                    WHERE ec.id_eleicao = :id_eleicao";
                $stmtCandidatos = $conn->prepare($queryCandidatos);
                $stmtCandidatos->bindParam(":id_eleicao", $idEleicao);
                $stmtCandidatos->execute();
                $candidatos = $stmtCandidatos->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                echo "Erro ao buscar os candidatos: " . $e->getMessage();
                exit(); // Importante para interromper a execução após o erro
            }
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Candidatos</title>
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

        .container h2 {
            font-size: 24px;
            margin-bottom: 20px;
            color: #007bff;
        }

        form {
            max-width: 500px;
            margin: 0 auto;
        }

        label {
            display: block;
            margin-bottom: 10px;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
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

        .candidatos-lista {
            margin-top: 20px;
        }

        .candidato {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .candidato input[type="radio"] {
            margin-right: 10px;
        }

        .candidato label {
            font-size: 18px;
            color: #333;
        }

        .error-card {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
            padding: 20px;
            margin-top: 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .error-card p {
            margin: 0;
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
        <h2>Candidatos:</h2>
        <form action="processar_voto.php" method="post">
            <input type="hidden" name="id_eleicao" value="<?php echo $idEleicao; ?>">
            <input type="hidden" name="cod_estudante" value="<?php echo $estudante['cod_estudante']; ?>">
            <div class="candidatos-lista">
                <?php foreach ($candidatos as $candidato): ?>
                    <div class="candidato">
                        <input type="radio" name="cod_candidato" id="candidato_<?php echo $candidato['cod_candidato']; ?>" value="<?php echo $candidato['cod_candidato']; ?>" required>
                        <label for="candidato_<?php echo $candidato['cod_candidato']; ?>"><?php echo $candidato['nome']; ?></label>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="submit">Votar</button>
        </form>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const errorCard = document.querySelector('.error-card');
        if (errorCard) {
            errorCard.addEventListener('click', function() {
                location.reload();
            });
        }
    });
</script>

</body>
</html>
<?php
        } else {
            // Código de acesso inválido, exibe mensagem de erro em um card
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erro de Verificação de Código de Acesso</title>
    <link rel="stylesheet" href="../front-end/remixicon/remixicon.css">
    <link rel="stylesheet" href="../front-end/style.css">
    <style>
        .error-card {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
            padding: 20px;
            margin-top: 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .error-card p {
            margin: 0;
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
        <div class="error-card">
            <p>Código de acesso inválido. Por favor, tente novamente.</p>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const errorCard = document.querySelector('.error-card');
        if (errorCard) {
            errorCard.addEventListener('click', function() {
                window.location.href = "votacao.php";
            });
        }
    });
</script>


</body>
</html>
<?php
        }
    } catch (PDOException $e) {
        // Trate o erro de acordo com sua lógica em um card
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erro ao Verificar Código de Acesso</title>
    <link rel="stylesheet" href="../front-end/remixicon/remixicon.css">
    <link rel="stylesheet" href="../front-end/style.css">
    <style>
        .error-card {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
            padding: 20px;
            margin-top: 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .error-card p {
            margin: 0;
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
        <div class="error-card">
            <p>Erro ao verificar o código de acesso: <?php echo $e->getMessage(); ?></p>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const errorCard = document.querySelector('.error-card');
        if (errorCard) {
            errorCard.addEventListener('click', function() {
                window.location.href = "votacao.php";
            });
        }
    });
</script>


</body>
</html>
<?php
    }
    exit(); // Importante para interromper a execução após a verificação do código de acesso
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificação de Código de Acesso</title>
    <link rel="stylesheet" href="../front-end/remixicon/remixicon.css">
    <link rel="stylesheet" href="../front-end/style.css">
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
        <h1>Verificação de Código de Acesso</h1>
        <form action="" method="post">
            <label for="cod_acesso">Digite seu código de acesso:</label>
            <input type="text" id="cod_acesso" name="cod_acesso" required>
            <button type="submit">Verificar</button>
        </form>
    </div>
</main>

</body>
</html>
