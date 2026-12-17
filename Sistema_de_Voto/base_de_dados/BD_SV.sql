CREATE DATABASE sistemaVoto;
USE sistemaVoto;

-- Cria��o da tabela Estudantes
CREATE TABLE Estudantes (
    cod_estudante INT PRIMARY KEY,
    nome VARCHAR(45) NOT NULL,
    senha VARCHAR(7) NOT NULL,
    cod_acesso CHAR(8) NULL
);

-- Cria��o da tabela Candidatos
CREATE TABLE Candidatos (
    cod_candidato INT PRIMARY KEY,
    nome VARCHAR(45) NOT NULL,
    num_votos INT DEFAULT 0
);

-- Cria��o da tabela Votos
CREATE TABLE Votos (
    cod_voto INT PRIMARY KEY IDENTITY(1,1),
    cod_estudante INT,
    cod_candidato INT,
    dataEmissao DATETIME,
    FOREIGN KEY (cod_estudante) REFERENCES Estudantes(cod_estudante),
    FOREIGN KEY (cod_candidato) REFERENCES Candidatos(cod_candidato)
);

-- Cria��o da tabela Eleicoes
CREATE TABLE Eleicoes (
    id INT PRIMARY KEY IDENTITY(1,1),
    data_inicio DATETIME,
    data_fim DATETIME,
    descricao VARCHAR(255),
    status VARCHAR(20)
);


-- Cria��o da tabela Administradores
CREATE TABLE Administradores (
    cod_administrador INT PRIMARY KEY,
    nome VARCHAR(45) NOT NULL,
    senha VARCHAR(7) NOT NULL
);

-- Criação da tabela que faz a associação dos candidatos com as eleições
CREATE TABLE Eleicao_Candidato (
    id_eleicao INT,
    cod_candidato INT,
    PRIMARY KEY (id_eleicao, cod_candidato),
    FOREIGN KEY (id_eleicao) REFERENCES Eleicoes(id_eleicao),
    FOREIGN KEY (cod_candidato) REFERENCES Candidatos(cod_candidato)
);

-- Trigger para garantir que cada estudante vote apenas uma vez
  CREATE TRIGGER validacaoVoto
ON Votos
INSTEAD OF INSERT
AS
BEGIN
    DECLARE @cod_estudante INT;
    SELECT @cod_estudante = cod_estudante FROM inserted;
    
    IF EXISTS (SELECT 1 FROM Votos WHERE cod_estudante = @cod_estudante)
    BEGIN
        RAISERROR ('Estudante j� votou e n�o pode votar novamente!', 16, 1);
        ROLLBACK TRANSACTION;
    END
    ELSE
    BEGIN
        INSERT INTO Votos (cod_voto, cod_estudante, cod_candidato, data)
        SELECT cod_voto, cod_estudante, cod_candidato, data FROM inserted;
    END
END;

-- Procedimento que gera c�digo de acesso
CREATE PROCEDURE GerarCodAcesso
    @codigo CHAR(8) OUTPUT
AS
BEGIN
    DECLARE @codigo_int INT;
    SET @codigo_int = CAST(RAND() * 100000000 AS INT);
    SET @codigo = RIGHT('00000000' + CAST(@codigo_int AS VARCHAR(8)), 8);
END;

-- Trigger que atribui o c�digo de acesso ao estudante
CREATE TRIGGER AtribuirCodAcesso
ON Estudantes
AFTER INSERT
AS
BEGIN
    DECLARE @cod_acesso char(8);
    EXEC GerarCodAcesso @cod_acesso OUTPUT;

    UPDATE Estudantes
    SET cod_acesso = @cod_acesso
    FROM inserted
    WHERE Estudantes.cod_estudante = inserted.cod_estudante;
END;


-- Trigger que faz registo da data em que o voto foi emitido
CREATE TRIGGER DataVoto
ON votos
AFTER INSERT
AS
BEGIN
    UPDATE Votos
    SET dataEmissao = GETDATE()
    FROM inserted
    WHERE Votos.cod_voto = inserted.cod_voto;
END;

-- Trigger que faz a contagem dos votos
CREATE TRIGGER ContagemVoto
ON Votos
AFTER INSERT
AS
BEGIN
    DECLARE @cod_candidato INT;
    DECLARE @num_votos_antigo INT;
    DECLARE @num_votos_novo INT;

    SELECT @cod_candidato = cod_candidato FROM inserted;
    SELECT @num_votos_antigo = num_votos FROM Candidatos WHERE cod_candidato = @cod_candidato; 
    SET @num_votos_novo = @num_votos_antigo + 1;

    UPDATE Candidatos SET num_votos = @num_votos_novo WHERE cod_candidato = @cod_candidato;
END;

-- Trigger que determina o status da eleição ao ser criada ou actualizada
CREATE TRIGGER AtualizarStatusEleicao
ON Eleicoes
AFTER INSERT, UPDATE
AS
BEGIN
    DECLARE @dataAtual DATETIME;
    SET @dataAtual = GETDATE();

    UPDATE Eleicoes
    SET status = 
        CASE
            WHEN data_inicio > @dataAtual THEN 'Agendada'
            WHEN data_fim < @dataAtual THEN 'Concluída'
            ELSE 'Em Andamento'
        END
    WHERE id_eleicao IN (SELECT id_eleicao FROM inserted);
END;