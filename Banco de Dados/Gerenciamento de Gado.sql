CREATE DATABASE gerenciamento_gado;
USE gerenciamento_gado;

-- Tabela de Animais
CREATE TABLE animais (
    brinco INT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    data_nascimento DATE NOT NULL,
    sexo ENUM('M', 'F') NOT NULL,
    raca VARCHAR(50) NOT NULL,
    brinco_mae INT DEFAULT NULL,
    brinco_pai INT DEFAULT NULL,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de Produção de Leite
CREATE TABLE producao_leite (
    id_producao INT AUTO_INCREMENT PRIMARY KEY,
    brinco_animal INT NOT NULL,
    data_producao DATE NOT NULL,
    quantidade_manha DECIMAL(10,2) NOT NULL,
    quantidade_tarde DECIMAL(10,2) NOT NULL,
    observacoes TEXT,
    FOREIGN KEY (brinco_animal) REFERENCES animais(brinco) ON DELETE CASCADE,
    CONSTRAINT chk_quantidade CHECK (quantidade_manha >= 0 AND quantidade_tarde >= 0)
);
