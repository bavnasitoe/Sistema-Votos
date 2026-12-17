<?php
require_once "conexao.php"; // Inclui o arquivo de conexão com o banco de dados

if (isset($_POST["cadastrar"])) {
    $cod_candidato = $_POST["cod_candidato"];
    $nome = $_POST["nome"];
    
    // Processa o arquivo de imagem
    $foto = $_FILES["foto"];
    $nome_arquivo = $foto["name"];
    $caminho_arquivo = "../back-end/img_candidatos/" . $nome_arquivo;
 // Defina o caminho onde deseja armazenar a imagem

    // Move o arquivo de imagem para o diretório de armazenamento
    if (move_uploaded_file($foto["tmp_name"], $caminho_arquivo)) {
        // Insere os dados no banco de dados, incluindo o caminho da imagem
        $sql_query = "INSERT INTO Candidatos (cod_candidato, nome, foto) VALUES (:cod_candidato, :nome, :foto)";
        $stmt = $conn->prepare($sql_query);
        $stmt->bindValue(":cod_candidato", $cod_candidato);
        $stmt->bindValue(":nome", $nome);
        $stmt->bindValue(":foto", $caminho_arquivo);
     
        if ($stmt->execute()) {
            echo "<span>Candidato cadastrado com sucesso!";
            header("Location: ../front-end/gerir_candidatos.html");
        } else {
            echo "<span>Erro ao cadastrar candidato.<\span>";
        }
    } else {
        echo "<span>Erro ao fazer upload da imagem.<\span>";
    }
}
?>
