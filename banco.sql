-- banco.sql
-- LOCAL (XAMPP): no phpMyAdmin, crie um banco chamado  sistema_login
--                (agrupamento utf8mb4_general_ci), selecione-o e importe este arquivo.
-- HOSTINGER:     crie o banco pelo hPanel, abra o phpMyAdmin dele e importe este arquivo.

CREATE TABLE IF NOT EXISTS usuarios (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    nome    VARCHAR(100) NOT NULL,
    usuario VARCHAR(50)  NOT NULL UNIQUE,
    senha   VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Usuário de teste
-- usuário: aluno
-- senha:   Recupera@2026
-- >>> TROQUE "SEU NOME COMPLETO" PELO SEU NOME ANTES DE EXECUTAR <<<
INSERT INTO usuarios (nome, usuario, senha) VALUES
('SEU NOME COMPLETO', 'aluno', '$2y$10$/qJ8xrlZZxOUtAn.bI47s.YbRrBCnbZKGB9GLNk8sdqKU0M9kpbGW');
